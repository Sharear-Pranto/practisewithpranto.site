<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\PracticeAnswer;
use App\Models\Question;
use App\Models\User;
use App\Support\PracticeStats;
use App\Support\StudentScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudyController extends Controller
{
    private const DIFFICULTIES = ['easy', 'medium', 'hard'];

    // Subjects with their chapters, for the filter lists (only chapters the student may see).
    private function subjectTree(array $allowed): array
    {
        $chapters = Chapter::with('subject')->whereIn('id', $allowed ?: [0])->get();

        return $chapters->groupBy('subject_id')->map(function ($group) {
            $subject = $group->first()->subject;

            return [
                'id'       => $subject->id,
                'class'    => $subject->class_level,
                'label'    => 'Class ' . $subject->class_level . ' - ' . $subject->name,
                'chapters' => $group->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values()->all(),
            ];
        })->sortBy(fn ($s) => sprintf('%03d-%05d', $s['class'], $s['id']))->values()->all();
    }

    // ------------------------------------------------- questions and answers

    public function questions(Request $request)
    {
        $student = $request->user();
        $courses = StudentScope::courses($student)->get();
        $courseId = $request->filled('course_id') ? (int) $request->query('course_id') : null;
        $allowed = StudentScope::chapterIds($student, $courseId);
        $none = $allowed ?: [0];

        $query = Question::with(['subject', 'chapter', 'parts', 'linked'])
            ->whereNull('parent_id')
            // a context without linked questions is not shown
            ->where(function ($w) {
                $w->where('type', '!=', 'mcq')->orWhere('mcq_kind', '!=', 3)->orWhereHas('linked');
            })
            ->where(function ($w) use ($none) {
                $w->whereIn('chapter_id', $none)
                    ->orWhereHas('linked', fn ($c) => $c->whereIn('chapter_id', $none));
            });

        if (in_array($request->query('type'), ['mcq', 'cq', 'sq'], true)) {
            $query->where('type', $request->query('type'));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', (int) $request->query('subject_id'));
        }

        if ($request->filled('chapter_id')) {
            $chapterId = (int) $request->query('chapter_id');

            if (in_array($chapterId, $allowed, true)) {
                $query->where(function ($w) use ($chapterId) {
                    $w->where('chapter_id', $chapterId)
                        ->orWhereHas('linked', fn ($c) => $c->where('chapter_id', $chapterId));
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        return view('student.questions', [
            'courses'   => $courses,
            'tree'      => $this->subjectTree($allowed),
            'questions' => $query->orderBy('chapter_id')->orderBy('id')->paginate(10)->withQueryString(),
        ]);
    }

    // ------------------------------------------------------------ MCQ practice

    public function practice(Request $request)
    {
        $student = $request->user();
        $courses = StudentScope::courses($student)->get();
        $courseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->all();

        $membership = DB::table('course_chapter')
            ->whereIn('course_id', $courseIds ?: [0])
            ->get()
            ->groupBy('chapter_id')
            ->map(fn ($rows) => $rows->pluck('course_id')->map(fn ($id) => (int) $id)->all());

        $chapters = Chapter::with('subject')
            ->whereIn('id', $membership->keys()->all() ?: [0])
            ->get()
            ->map(fn ($c) => [
                'id'         => $c->id,
                'name'       => $c->name,
                'subject_id' => $c->subject_id,
                'subject'    => 'Class ' . $c->subject->class_level . ' - ' . $c->subject->name,
                'class'      => $c->subject->class_level,
                'courses'    => $membership->get($c->id, []),
            ])
            ->sortBy(fn ($c) => sprintf('%03d-%05d-%05d', $c['class'], $c['subject_id'], $c['id']))
            ->values()
            ->all();

        $wanted = [
            'course'  => old('course_id', $request->query('course_id')),
            'subject' => old('subject_id', $request->query('subject_id')),
            'chapter' => old('chapter_id', $request->query('chapter_id')),
        ];

        // a link such as "Practice this chapter" only names the chapter; its subject follows from it
        if ($wanted['chapter'] && !$wanted['subject']) {
            foreach ($chapters as $c) {
                if ((string) $c['id'] === (string) $wanted['chapter']) {
                    $wanted['subject'] = $c['subject_id'];
                }
            }
        }

        return view('student.practice.setup', compact('courses', 'chapters', 'wanted'));
    }

    // The MCQs a student may practise: single questions (Type 1 and 2) of the chosen chapters.
    private function eligible(User $student, array $run)
    {
        $query = Question::query()
            ->where('type', 'mcq')
            ->whereIn('mcq_kind', [1, 2])
            ->whereNotNull('option_a')
            ->whereIn('chapter_id', array_values(array_intersect($run['chapters'], StudentScope::chapterIds($student))) ?: [0]);

        if ($run['difficulty']) {
            $query->where('difficulty', $run['difficulty']);
        }

        if ($run['only_new']) {
            $query->whereNotIn('id', PracticeAnswer::where('user_id', $student->id)->where('is_correct', true)->select('question_id'));
        }

        return $query;
    }

    public function start(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'course_id'  => ['nullable', 'integer'],
            'subject_id' => ['nullable', 'integer'],
            'chapter_id' => ['nullable', 'integer'],
            'difficulty' => ['nullable', Rule::in(self::DIFFICULTIES)],
            'only_new'   => ['nullable', 'boolean'],
        ]);

        $courseId = !empty($data['course_id']) ? (int) $data['course_id'] : null;
        $allowed = StudentScope::chapterIds($student, $courseId);

        $chapters = Chapter::whereIn('id', $allowed ?: [0])
            ->when(!empty($data['subject_id']), fn ($q) => $q->where('subject_id', (int) $data['subject_id']))
            ->when(!empty($data['chapter_id']), fn ($q) => $q->where('id', (int) $data['chapter_id']))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $run = [
            'chapters'   => $chapters,
            'difficulty' => $data['difficulty'] ?? null,
            'only_new'   => !empty($data['only_new']),
            'seen'       => [],
            'current'    => null,
            'answered'   => null,
        ];

        if (!$chapters || !$this->eligible($student, $run)->exists()) {
            return back()->withInput()->withErrors(['chapter_id' => 'No multiple-choice questions match your selection. Please try other options.']);
        }

        $request->session()->put('practice', $run);

        return redirect()->route('student.practice.show');
    }

    // Only what the student needs to answer. The correct option and the explanation are not included.
    private function questionData(Question $q, int $number): array
    {
        return [
            'number'  => $number,
            'context' => $q->parent ? $q->parent->context : null,
            'image0'  => $q->parent ? $q->parent->image_path : null,
            'context2' => $q->context,
            'image'   => $q->image_path,
            'text'    => $q->question_text,
            'options' => ['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d],
        ];
    }

    private function resultData(Question $q, array $answered, int $number): array
    {
        return $this->questionData($q, $number) + [
            'selected'    => $answered['selected'],
            'isCorrect'   => $answered['correct'],
            'correct'     => $q->correct_option,
            'explanation' => $q->explanation,
        ];
    }

    public function show(Request $request)
    {
        $student = $request->user();
        $run = $request->session()->get('practice');

        if (!$run) {
            return redirect()->route('student.practice');
        }

        if (!array_intersect($run['chapters'], StudentScope::chapterIds($student))) {
            $request->session()->forget('practice');

            return redirect()->route('student.practice')->withErrors(['course' => 'This course is no longer available to you.']);
        }
        $question = $run['current'] ? Question::with('parent')->find($run['current']) : null;

        if ($question && !in_array((int) $question->chapter_id, StudentScope::chapterIds($student), true)) {
            $request->session()->forget('practice');

            return redirect()->route('student.practice')->withErrors(['course' => 'This course is no longer available to you.']);
        }

        if ($question && $run['answered']) {
            return view('student.practice.result', $this->resultData($question, $run['answered'], count($run['seen'])));
        }

        if (!$question) {
            $seen = $run['seen'];

            $question = $this->eligible($student, $run)
                ->when($seen, fn ($q) => $q->whereNotIn('id', $seen))
                ->with('parent')
                ->inRandomOrder()
                ->first();

            $run['current'] = $question ? $question->id : null;
            $run['answered'] = null;
            $request->session()->put('practice', $run);

            if (!$question) {
                return view('student.practice.done', ['practiced' => count($seen)]);
            }
        }

        return view('student.practice.question', $this->questionData($question, count($run['seen']) + 1));
    }

    public function answer(Request $request)
    {
        $student = $request->user();
        $run = $request->session()->get('practice');

        if (!$run || !$run['current']) {
            return redirect()->route('student.practice');
        }

        $data = $request->validate(
            ['option' => ['required', Rule::in(['A', 'B', 'C', 'D'])]],
            ['option.required' => 'Please choose an answer.', 'option.in' => 'Please choose one of the options.']
        );

        // already answered (a refresh or a second click): nothing is counted twice
        if ($run['answered']) {
            return redirect()->route('student.practice.show');
        }

        $question = Question::find($run['current']);

        if ($question && !in_array((int) $question->chapter_id, StudentScope::chapterIds($student), true)) {
            $request->session()->forget('practice');

            return redirect()->route('student.practice')->withErrors(['course' => 'This course is no longer available to you.']);
        }

        if (!$question) {
            $run['current'] = null;
            $request->session()->put('practice', $run);

            return redirect()->route('student.practice.show');
        }

        $correct = $question->correct_option === $data['option'];

        PracticeAnswer::create([
            'user_id'         => $student->id,
            'question_id'     => $question->id,
            'chapter_id'      => $question->chapter_id,
            'selected_option' => $data['option'],
            'is_correct'      => $correct,
            'created_at'      => now(),
        ]);

        $run['answered'] = ['selected' => $data['option'], 'correct' => $correct];
        $run['seen'][] = $question->id;
        $request->session()->put('practice', $run);

        return redirect()->route('student.practice.show');
    }

    public function next(Request $request)
    {
        $run = $request->session()->get('practice');

        if ($run) {
            $run['current'] = null;
            $run['answered'] = null;
            $request->session()->put('practice', $run);
        }

        return redirect()->route('student.practice.show');
    }

    public function finish(Request $request)
    {
        $request->session()->forget('practice');

        return redirect()->route('student.progress');
    }

    // ----------------------------------------------------------------- progress

    public function progress(Request $request)
    {
        $student = $request->user();

        return view('student.progress', [
            'stats' => PracticeStats::forStudent($student->id, StudentScope::chapterIds($student)),
        ]);
    }
}