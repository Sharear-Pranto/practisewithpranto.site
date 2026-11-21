<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\GeneratedPaper;
use App\Models\Subject;
use App\Services\DocxMath;
use App\Services\PaperSelector;
use App\Support\Bangla;
use App\Support\CourseScope;
use App\Support\DateFmt;
use App\Support\MathHtml;
use App\Support\OptionOrder;
use App\Support\PaperFonts;
use App\Support\PaperLayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style\Tab;
use Spatie\Browsershot\Browsershot;

class PaperController extends Controller
{
    // Allowed number of questions for each paper type. Change the numbers here.
    private array $countOptions = [
        'mcq' => [10, 15, 20, 25, 30, 50],
        'cq'  => [1, 2, 4, 5, 7, 8, 10],
        'sq'  => [1, 2, 4, 5, 7, 8, 10, 15],
    ];

    // Default share of each MCQ type, in percent.
    private array $defaultPercent = [1 => 60, 2 => 20, 3 => 20];

    private function formData(): array
    {
        $subjects = Subject::forUser(auth()->user());

        $chaptersBySubject = $subjects->mapWithKeys(fn ($s) => [
            $s->id => $s->chapters->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values(),
        ]);

        return [
            'subjects'          => $subjects,
            'chaptersBySubject' => $chaptersBySubject,
            'countOptions'      => $this->countOptions,
        ];
    }

    private function typeOf(Request $request): string
    {
        return in_array($request->input('type'), ['mcq', 'cq', 'sq'], true) ? $request->input('type') : 'mcq';
    }

    private function percentFrom(Request $request): array
    {
        $p = (array) $request->input('pct', []);

        return [
            1 => (int) ($p[1] ?? $this->defaultPercent[1]),
            2 => (int) ($p[2] ?? $this->defaultPercent[2]),
            3 => (int) ($p[3] ?? $this->defaultPercent[3]),
        ];
    }

    private function settingsRules(string $type, Request $request): array
    {
        return [
            'type'            => 'required|in:mcq,cq,sq',
            'subject_id'      => 'required|exists:subjects,id',
            'chapter_ids'     => 'required|array|min:1',
            'chapter_ids.*'   => ['integer', Rule::exists('chapters', 'id')->where('subject_id', $request->input('subject_id'))],
            'count'           => ['required', 'integer', Rule::in($this->countOptions[$type])],
            'exam_title'      => 'nullable|string|max:200',
            'duration'        => 'nullable|string|max:50',
            'full_marks'      => 'nullable|string|max:20',
            'rules_text'      => 'nullable|string|max:1000',
            'rules_italic'    => 'nullable|boolean',
            'rules_position'  => 'nullable|in:before,after',
            'shuffle_options' => 'nullable|boolean',
        ];
    }

    // Orientation, answer visibility, fonts, sections and divider chosen on the paper page (never saved with the paper).
    private function viewOptions(Request $request): array
    {
        $orientation = $request->query('orientation') === 'landscape' ? 'landscape' : 'portrait';
        $answers = $request->boolean('answers');
        [$bn, $en] = PaperFonts::resolve($request->query('bn'), $request->query('en'));
        $cols = $request->query('cols') === '1' ? 1 : 2;
        $rule = $request->boolean('rule', true);

        return [$orientation, $answers, $bn, $en, $cols, $rule];
    }

    private function exportOptions(Request $request, GeneratedPaper $paper): array
    {
        [$orientation, $answers, $bn, $en, $cols, $rule] = $this->viewOptions($request);

        return [
            'orientation' => $orientation,
            'answers'     => $answers && in_array($paper->type, ['mcq', 'sq'], true),
            'bn'          => $bn,
            'en'          => $en,
            'cols'        => $cols,
            'rule'        => $rule,
        ];
    }

    // The settings form.
    public function index(Request $request)
    {
        $type = $this->typeOf($request);
        $subject = $request->filled('subject_id') ? Subject::find((int) $request->input('subject_id')) : null;
        $count = $request->filled('count') ? (int) $request->input('count') : null;
        $selectedChapterIds = array_values(array_map('intval', (array) $request->input('chapter_ids', [])));
        $pct = $this->percentFrom($request);
        $shuffle = $request->has('subject_id') ? $request->boolean('shuffle_options') : (session()->hasOldInput() ? (bool) old('shuffle_options') : true);

        return view('paper.index', array_merge($this->formData(), compact(
            'subject', 'count', 'type', 'selectedChapterIds', 'pct', 'shuffle'
        )));
    }

    // Picks the questions and shows them for review. Nothing is saved here.
    public function preview(Request $request)
    {
        $type = $this->typeOf($request);
        $rules = $this->settingsRules($type, $request);

        if ($type === 'mcq') {
            $rules['pct'] = 'required|array';

            foreach ([1, 2, 3] as $k) {
                $rules['pct.' . $k] = 'required|integer|min:0|max:100';
            }
        }

        $data = $request->validate($rules);
        $pct = $this->percentFrom($request);

        if ($type === 'mcq' && array_sum($pct) !== 100) {
            throw ValidationException::withMessages([
                'pct' => 'The three percentages must add up to exactly 100 (they add up to ' . array_sum($pct) . ').',
            ]);
        }

        $subject = Subject::find($data['subject_id']);
        $chapterIds = array_values(array_unique(array_map('intval', $data['chapter_ids'])));
        $chapterIds = CourseScope::limitChapters(auth()->user(), $chapterIds);
        abort_if(!$chapterIds, 403, 'You do not have access to the chosen chapters.');
        $count = (int) $data['count'];

        $selection = $type === 'mcq'
            ? PaperSelector::mcq($subject->id, $chapterIds, $count, $pct)
            : PaperSelector::simple($type, $subject->id, $chapterIds, $count);

        if ($selection['total'] === 0) {
            return redirect(url('/paper'))->withInput()->withErrors([
                'subject_id' => 'No questions found for this selection. Add questions for these chapters first, or choose other chapters.',
            ]);
        }

        // a random option order for every MCQ, kept with the review so the saved paper matches it
        $shuffle = $type === 'mcq' && $request->boolean('shuffle_options');
        $orders = [];

        if ($shuffle) {
            foreach ($selection['items'] as $item) {
                $list = $item['kind'] === 'group' ? $item['questions'] : [$item['question']];

                foreach ($list as $q) {
                    if ($q->type === 'mcq' && $q->option_a !== null) {
                        $perm = OptionOrder::permutation();
                        $q->setAttribute('option_order', $perm);
                        $orders[$q->id] = $perm;
                    }
                }
            }
        }

        MathHtml::prepare(PaperLayout::textsFromItems($selection['items']));

        return view('paper.preview', [
            'type'         => $type,
            'subject'      => $subject,
            'chapterIds'   => $chapterIds,
            'chapterNames' => Chapter::whereIn('id', $chapterIds)->orderBy('id')->pluck('name')->implode(', '),
            'count'        => $count,
            'header'       => [
                'exam_title' => $data['exam_title'] ?? null,
                'duration'   => $data['duration'] ?? null,
                'full_marks' => $data['full_marks'] ?? null,
                'rules_text' => $data['rules_text'] ?? null,
                'rules_italic' => $request->boolean('rules_italic'),
                'rules_position' => ($data['rules_position'] ?? 'after') === 'before' ? 'before' : 'after',
            ],
            'selection'    => $selection,
            'shuffle'      => $shuffle,
            'orders'       => $orders,
            'backUrl'      => url('/paper') . '?' . http_build_query($request->query()),
            'shuffleUrl'   => $request->fullUrl(),
        ]);
    }

    // Saves exactly the selection (and option order) that was reviewed.
    public function confirm(Request $request)
    {
        $type = $this->typeOf($request);

        $rules = $this->settingsRules($type, $request) + [
            'units'    => 'required|array|min:1',
            'units.*'  => ['string', 'regex:/^[qg]:\d+$/'],
            'orders'   => 'nullable|array',
            'orders.*' => ['string', 'regex:/^[ABCD]{4}$/'],
        ];

        $data = $request->validate($rules);

        $subject = Subject::find($data['subject_id']);
        $chapterIds = array_values(array_unique(array_map('intval', $data['chapter_ids'])));
        $chapterIds = CourseScope::limitChapters(auth()->user(), $chapterIds);
        abort_if(!$chapterIds, 403, 'You do not have access to the chosen chapters.');
        $count = (int) $data['count'];
        $questions = PaperSelector::expand($type, $subject->id, $data['units']);
        $questions = CourseScope::filterQuestions(auth()->user(), $questions);
        $orders = (array) ($data['orders'] ?? []);

        if ($questions->isEmpty()) {
            return redirect(url('/paper'))->withErrors([
                'subject_id' => 'The reviewed questions are no longer available. Please preview again.',
            ]);
        }

        $paper = DB::transaction(function () use ($subject, $type, $count, $chapterIds, $questions, $data, $orders) {
            $paper = GeneratedPaper::create([
                'title'           => 'Class ' . $subject->class_level . ' ' . $subject->name
                    . ' ' . strtoupper($type) . ' Paper - ' . DateFmt::stamp(now()),
                'subject_id'      => $subject->id,
                'type'            => $type,
                'requested_count' => $count,
                'exam_title'      => $data['exam_title'] ?? null,
                'duration'        => $data['duration'] ?? null,
                'full_marks'      => $data['full_marks'] ?? null,
                'rules_text'      => $data['rules_text'] ?? null,
                'rules_italic'    => !empty($data['rules_italic']),
                'rules_position'  => ($data['rules_position'] ?? 'after') === 'before' ? 'before' : 'after',
            ]);

            $paper->chapters()->attach($chapterIds);

            $positions = [];
            foreach ($questions->values() as $i => $question) {
                $perm = $orders[$question->id] ?? null;

                if ($question->type !== 'mcq' || !OptionOrder::valid($perm)) {
                    $perm = null;
                }

                $positions[$question->id] = ['position' => $i + 1, 'option_order' => $perm];
            }
            $paper->questions()->attach($positions);

            return $paper;
        });

        return redirect(url('/papers/' . $paper->id));
    }

    public function show(Request $request, GeneratedPaper $paper)
    {
        [$orientation, $answersOn, $bn, $en, $cols, $rule] = $this->viewOptions($request);

        $paper->load(['subject', 'chapters', 'questions.parts', 'questions.parent']);

        $items = PaperLayout::build($paper->questions);
        MathHtml::prepare(PaperLayout::textsFromItems($items));

        return view('papers.show', compact('paper', 'items', 'orientation', 'answersOn', 'bn', 'en', 'cols', 'rule'));
    }

    // PDF of a saved paper (same questions, same order). Built once per setting, then served from disk.
    public function paperPdf(Request $request, GeneratedPaper $paper)
    {
        $opt = $this->exportOptions($request, $paper);

        $paper->load(['subject', 'questions.parts', 'questions.parent']);

        $path = $this->cachedFile($paper, 'pdf', $opt, fn ($target) => $this->buildPdf($paper, $target, $opt));

        return response()->file($path, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="paper-' . $paper->id . '.pdf"',
        ]);
    }

    // DOCX of a saved paper (same questions, same order). Built once per setting, then served from disk.
    public function paperDocx(Request $request, GeneratedPaper $paper)
    {
        $opt = $this->exportOptions($request, $paper);

        $paper->load(['subject', 'questions.parts', 'questions.parent']);

        $path = $this->cachedFile($paper, 'docx', $opt, fn ($target) => $this->buildDocx($paper, $target, $opt));

        return response()->download($path, 'paper-' . $paper->id . '.docx');
    }

    // Files whose change must trigger a rebuild of saved PDF/DOCX files.
    private function codeStamp(): string
    {
        $files = [
            __FILE__,
            app_path('Services/DocxMath.php'),
            app_path('Support/OptionLayout.php'),
            app_path('Support/OptionOrder.php'),
            app_path('Support/PaperLayout.php'),
            app_path('Support/PaperFonts.php'),
            app_path('Support/MathHtml.php'),
            resource_path('views/papers/show.blade.php'),
            resource_path('views/papers/_question.blade.php'),
            resource_path('views/papers/_group.blade.php'),
            resource_path('views/papers/_header.blade.php'),
        ];

        return implode('-', array_map(fn ($f) => is_file($f) ? filemtime($f) : 0, $files));
    }

    // Returns the path of the export file. It is rebuilt only when the paper, its questions,
    // images, the chosen settings, the fonts or the code changed; otherwise the earlier file is reused.
    private function cachedFile(GeneratedPaper $paper, string $ext, array $opt, callable $build): string
    {
        $dir = storage_path('app/exports');

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $images = $paper->questions
            ->map(fn ($q) => $q->image_path && is_file(public_path($q->image_path)) ? filemtime(public_path($q->image_path)) : 0)
            ->all();

        $hash = md5(json_encode([
            $paper->only(['id', 'exam_title', 'duration', 'full_marks', 'rules_text', 'rules_italic', 'rules_position', 'type']),
            $paper->subject ? $paper->subject->only(['class_level', 'name']) : null,
            $paper->questions->toArray(),
            $images,
            $opt,
            PaperFonts::stamp(),
            $this->codeStamp(),
        ]));

        $prefix = 'paper-' . $paper->id . '-' . $opt['orientation'] . '-' . ($opt['answers'] ? 'a1' : 'a0')
            . '-' . $opt['bn'] . '-' . $opt['en'] . '-c' . $opt['cols'] . '-r' . ($opt['rule'] ? 1 : 0);
        $path = $dir . DIRECTORY_SEPARATOR . $prefix . '-' . $hash . '.' . $ext;

        if (!is_file($path)) {
            foreach (glob($dir . DIRECTORY_SEPARATOR . $prefix . '-*.' . $ext) ?: [] as $old) {
                @unlink($old);
            }

            $tmp = $path . '.tmp';
            $build($tmp);
            rename($tmp, $path);
        }

        return $path;
    }

    private function buildPdf(GeneratedPaper $paper, string $path, array $opt): void
    {
        $items = PaperLayout::build($paper->questions);
        MathHtml::prepare(PaperLayout::textsFromItems($items));

        $html = view('papers.show', [
            'paper'       => $paper,
            'items'       => $items,
            'embedImages' => true,
            'orientation' => $opt['orientation'],
            'answersOn'   => $opt['answers'],
            'bn'          => $opt['bn'],
            'en'          => $opt['en'],
            'cols'        => $opt['cols'],
            'rule'        => $opt['rule'],
        ])->render();

        $pdf = Browsershot::html($html)
            ->timeout(120)
            ->format('A4')
            ->landscape($opt['orientation'] === 'landscape')
            ->margins(10, 10, 10, 10)
            ->showBackground()
            ->pdf();

        file_put_contents($path, $pdf);
    }

    private function addDocxHeader(DocxMath $math, $section, Subject $subject, array $header, int $tabPosition): void
    {
        $hasMeta = !empty($header['duration']) || !empty($header['full_marks']);
        $rules = trim((string) ($header['rules_text'] ?? ''));
        $rulesBefore = $rules !== '' && ($header['rules_position'] ?? 'after') === 'before';
        $line = ['borderBottomSize' => 12, 'borderBottomColor' => '000000'];
        $center = ['alignment' => 'center', 'spaceAfter' => 40];

        if (!empty($header['exam_title'])) {
            $math->addText($section, $header['exam_title'], ['bold' => true, 'size' => 16], $center);
        }

        // the horizontal line sits under the last header paragraph (the rules text, when it goes before the line)
        $math->addText(
            $section,
            'Class ' . $subject->class_level . ' - ' . $subject->name,
            ['size' => 13],
            ($hasMeta || $rulesBefore) ? $center : $center + $line
        );

        if ($hasMeta) {
            $left = !empty($header['duration']) ? Bangla::LABEL_TIME . ': ' . $header['duration'] : '';
            $right = !empty($header['full_marks']) ? Bangla::LABEL_FULL_MARKS . ': ' . $header['full_marks'] : '';

            $math->addText(
                $section,
                $left . "\t" . $right,
                ['size' => 11],
                ['spaceAfter' => $rulesBefore ? 40 : 120, 'tabs' => [new Tab('right', $tabPosition)]] + ($rulesBefore ? [] : $line)
            );
        }

        if ($rules !== '') {
            $font = ['size' => 9];

            if (!empty($header['rules_italic'])) {
                $font['italic'] = true;
            }

            $style = ['alignment' => 'center', 'spaceAfter' => 120];

            $math->addText($section, $rules, $font, $rulesBefore ? $style + $line : $style + ['spaceBefore' => 40]);
        }
    }
    // A short question: the question, its image, then the answer (or the answer space to write it in).
    private function addDocxSq(DocxMath $math, $section, $question, string $n, bool $answersOn): void
    {
        $keep = ['keepNext' => true];
        $gap = ['spaceAfter' => 60, 'keepLines' => true];
        $lines = (int) ($question->answer_lines ?? 3);

        $math->addText($section, $n . '. ' . $question->question_text, null, $gap + $keep);
        $math->addImage($section, $question->image_path);

        if ($answersOn && !empty($question->answer_text)) {
            $math->addText($section, '[[HL]]' . $question->answer_text . '[[/HL]]', null, $gap + ['indentation' => ['left' => 360]]);
        } elseif (($question->answer_style ?? 'lines') === 'box') {
            $math->addAnswerBox($section, $lines);
        } else {
            $math->addAnswerLines($section, $lines);
        }

        $section->addTextBreak(1);
    }

    // One question; its lines are kept together and with their options on the same page.
    private function addDocxQuestion(DocxMath $math, $section, $question, int $number, bool $answersOn): void
    {
        $n = Bangla::digits($number);

        if ($question->type === 'sq') {
            $this->addDocxSq($math, $section, $question, $n, $answersOn);

            return;
        }

        $keep = ['keepNext' => true];
        $gap = ['spaceAfter' => 60, 'keepLines' => true];
        $indent = ['spaceAfter' => 60, 'indentation' => ['left' => 360], 'keepLines' => true];

        if ($question->type === 'mcq') {
            if ($question->context) {
                $math->addText($section, $n . '. ' . $question->context, null, $gap + $keep);
                $math->addImage($section, $question->image_path);
                $math->addText($section, $question->question_text, ['bold' => true], $gap + $keep);
            } else {
                $math->addText($section, $n . '. ' . $question->question_text, ['bold' => true], $gap + $keep);
                $math->addImage($section, $question->image_path);
            }

            $math->addOptions($section, $question, $indent, $answersOn);
        } else {
            $math->addText($section, $n . '. ' . $question->context, null, $gap + $keep);
            $math->addImage($section, $question->image_path);

            $parts = $question->parts->values();

            foreach ($parts as $i => $part) {
                $style = $i < $parts->count() - 1 ? $indent + $keep : $indent;
                $math->addText($section, '(' . $part->part_label . ') ' . $part->part_text, null, $style);
            }
        }

        $section->addTextBreak(1);
    }

    private function buildDocx(GeneratedPaper $paper, string $path, array $opt): void
    {
        set_time_limit(180);

        $orientation = $opt['orientation'];
        $answersOn = $opt['answers'];
        $cols = $opt['cols'];
        $landscape = $orientation === 'landscape';
        $subject = $paper->subject;
        $items = PaperLayout::build($paper->questions);
        $header = [
            'exam_title' => $paper->exam_title,
            'duration'   => $paper->duration,
            'full_marks' => $paper->full_marks,
            'rules_text' => $paper->rules_text,
            'rules_italic' => $paper->rules_italic,
            'rules_position' => $paper->rules_position,
        ];

        $latin = PaperFonts::family('english', $opt['en']);
        $complex = PaperFonts::family('bangla', $opt['bn']);

        $word = new PhpWord();
        $word->setDefaultFontName($latin);
        $word->setDefaultFontSize($landscape ? 11 : 10.5);

        $page = [
            'orientation'  => $orientation,
            'paperSize'    => 'A4',
            'marginTop'    => 567,
            'marginBottom' => 567,
            'marginLeft'   => 567,
            'marginRight'  => 567,
        ];

        // Part 1: one column across the full width, for the header
        $headerSection = $word->addSection($page + ['colsNum' => 1]);

        $math = new DocxMath($orientation, $cols);
        $math->setFonts($latin, $complex);
        $math->setColumnRule($opt['rule']);
        $math->prepareMath(array_merge(PaperLayout::textsFromItems($items), [(string) $paper->exam_title]));

        $this->addDocxHeader($math, $headerSection, $subject, $header, $landscape ? 15704 : 10772);

        // Part 2: the question area, in one or two sections (columns)
        $section = $word->addSection($page + [
            'colsNum'   => $cols,
            'colsSpace' => 567,
            'breakType' => 'continuous',
        ]);

        $contextStyle = ['spaceAfter' => 60, 'keepLines' => true, 'keepNext' => true];

        foreach ($items as $item) {
            if ($item['kind'] === 'group') {
                $context = $item['context'];

                if ($context->context) {
                    $math->addText($section, $context->context, null, $contextStyle);
                }

                $math->addImage($section, $context->image_path);

                foreach ($item['questions'] as $k => $child) {
                    $this->addDocxQuestion($math, $section, $child, $item['first'] + $k, $answersOn);
                }
            } else {
                $this->addDocxQuestion($math, $section, $item['question'], $item['number'], $answersOn);
            }
        }

        $math->save($word, $path);
    }
}