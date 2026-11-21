<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Services\ExamAttempts;
use App\Models\ExamVersion;
use App\Models\Question;
use App\Models\User;
use App\Support\Activity;
use App\Support\ExamSnapshot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    // ------------------------------------------------------------- helpers

    private function visibleExams(User $actor)
    {
        $query = Exam::query();
        $ids = $actor->accessibleCourseIds();

        if ($ids !== null) {
            $query->whereIn('course_id', $ids ?: [0]);
        }

        return $query;
    }

    private function authorizeExam(User $actor, Exam $exam): void
    {
        abort_unless($actor->canAccessCourse($exam->course_id), 403, 'You do not have access to this course.');
    }

    private function ensureOpen(Exam $exam): void
    {
        abort_if($exam->status === 'cancelled', 403, 'A cancelled examination cannot be changed.');
    }

    private function parseTime(?string $value): ?Carbon
    {
        return $value ? Carbon::parse($value, config('display.timezone', 'Asia/Dhaka'))->utc() : null;
    }

    private function accessibleCourses(User $actor)
    {
        $ids = $actor->accessibleCourseIds();

        return Course::query()->when($ids !== null, fn ($q) => $q->whereIn('id', $ids ?: [0]))->orderBy('title');
    }

    // course id => subjects => chapters, for the form
    private function courseTree(User $actor): array
    {
        $tree = [];

        foreach ($this->accessibleCourses($actor)->with('chapters.subject')->get() as $course) {
            $tree[$course->id] = $course->chapters->groupBy('subject_id')->map(function ($group) {
                $subject = $group->first()->subject;

                return [
                    'id'       => $subject->id,
                    'class'    => $subject->class_level,
                    'label'    => 'Class ' . $subject->class_level . ' - ' . $subject->name,
                    'chapters' => $group->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values()->all(),
                ];
            })->sortBy(fn ($s) => sprintf('%03d-%05d', $s['class'], $s['id']))->values()->all();
        }

        return $tree;
    }

    private function formData(User $actor, ?Exam $exam): array
    {
        return [
            'exam'           => $exam,
            'courses'        => $this->accessibleCourses($actor)->get(),
            'tree'           => $this->courseTree($actor),
            'chosenChapters' => $exam ? $exam->chapters()->pluck('chapters.id')->all() : [],
            'locked'         => $exam ? $exam->versions()->exists() : false,
        ];
    }

    private function validated(Request $request, ?Exam $exam): array
    {
        $actor = $request->user();

        // once an exam has been published its course and subject stay as they are
        if ($exam && $exam->versions()->exists()) {
            $request->merge(['course_id' => $exam->course_id, 'subject_id' => $exam->subject_id]);
        }

        $data = $request->validate([
            'title'             => ['required', 'string', 'max:200'],
            'instructions'      => ['nullable', 'string', 'max:5000'],
            'course_id'         => ['required', 'integer', Rule::exists('courses', 'id')],
            'subject_id'        => ['required', 'integer', Rule::exists('subjects', 'id')],
            'chapter_ids'       => ['required', 'array', 'min:1'],
            'chapter_ids.*'     => ['integer'],
            'starts_at'         => ['nullable', 'date'],
            'ends_at'           => ['nullable', 'date'],
            'duration_minutes'  => ['nullable', 'integer', 'min:1', 'max:720'],
            'marks_mode'        => ['required', Rule::in(['per_question', 'total'])],
            'marks_value'       => ['required', 'numeric', 'gt:0', 'max:100000'],
            'negative_marking'  => ['nullable', 'boolean'],
            'negative_value'    => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options'   => ['nullable', 'boolean'],
            'single_session'    => ['nullable', 'boolean'],
            'log_activity'      => ['nullable', 'boolean'],
            'review_after_close' => ['nullable', 'boolean'],
        ]);

        abort_unless($actor->canAccessCourse((int) $data['course_id']), 403, 'You do not have access to this course.');

        $allowed = DB::table('course_chapter')
            ->join('chapters', 'chapters.id', '=', 'course_chapter.chapter_id')
            ->where('course_chapter.course_id', $data['course_id'])
            ->where('chapters.subject_id', $data['subject_id'])
            ->pluck('chapters.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $chapterIds = array_values(array_unique(array_map('intval', $data['chapter_ids'])));

        if (!$chapterIds || array_diff($chapterIds, $allowed)) {
            throw ValidationException::withMessages(['chapter_ids' => 'Choose chapters of the selected course and subject.']);
        }

        $starts = $this->parseTime($data['starts_at'] ?? null);
        $ends = $this->parseTime($data['ends_at'] ?? null);

        if ($starts && $ends && $ends->lte($starts)) {
            throw ValidationException::withMessages(['ends_at' => 'The expiry time must be after the start time.']);
        }

        if (!empty($data['negative_marking']) && (float) ($data['negative_value'] ?? 0) <= 0) {
            throw ValidationException::withMessages(['negative_value' => 'Enter how many marks are deducted for a wrong answer.']);
        }

        $data['chapter_ids'] = $chapterIds;
        $data['starts_at'] = $starts;
        $data['ends_at'] = $ends;

        return $data;
    }

    private function fields(array $data): array
    {
        return [
            'title'             => trim($data['title']),
            'instructions'      => $data['instructions'] ?? null,
            'starts_at'         => $data['starts_at'],
            'ends_at'           => $data['ends_at'],
            'duration_minutes'  => $data['duration_minutes'] ?? null,
            'marks_mode'        => $data['marks_mode'],
            'marks_value'       => $data['marks_value'],
            'negative_marking'  => !empty($data['negative_marking']),
            'negative_value'    => !empty($data['negative_marking']) ? (float) $data['negative_value'] : 0,
            'shuffle_questions' => !empty($data['shuffle_questions']),
            'shuffle_options'   => !empty($data['shuffle_options']),
            'single_session'    => !empty($data['single_session']),
            'log_activity'      => !empty($data['log_activity']),
            'review_after_close' => !empty($data['review_after_close']),
        ];
    }

    // The draft questions grouped into units: a single question, or a contextual group kept together.
    private function units(Collection $drafts): array
    {
        $units = [];
        $seen = [];

        foreach ($drafts as $question) {
            if ($question->parent_id) {
                if (isset($seen[$question->parent_id])) {
                    $units[$seen[$question->parent_id]]['questions'][] = $question;
                    continue;
                }

                $seen[$question->parent_id] = count($units);
                $units[] = ['token' => 'g:' . $question->parent_id, 'group' => $question->parent, 'questions' => [$question]];
            } else {
                $units[] = ['token' => 'q:' . $question->id, 'group' => null, 'questions' => [$question]];
            }
        }

        return $units;
    }

    // Turns "q:12" (a single question) and "g:5" (a contextual group) into question ids.
    private function expandUnits(Exam $exam, User $actor, array $tokens): array
    {
        $chapterIds = $exam->chapters()->pluck('chapters.id')->all();
        $base = fn () => Question::visibleTo($actor)
            ->where('type', 'mcq')
            ->where('subject_id', $exam->subject_id)
            ->whereIn('chapter_id', $chapterIds ?: [0]);

        $ids = [];

        foreach ($tokens as $token) {
            [$kind, $id] = array_pad(explode(':', (string) $token, 2), 2, null);
            $id = (int) $id;

            if ($kind === 'q') {
                $question = $base()->whereIn('mcq_kind', [1, 2])->whereNull('parent_id')->whereNotNull('correct_option')->find($id);

                if ($question) {
                    $ids[] = $question->id;
                }
            } elseif ($kind === 'g') {
                $group = $base()->where('mcq_kind', 3)->with('linked')->find($id);

                if ($group) {
                    foreach ($group->linked as $child) {
                        if ($child->correct_option) {
                            $ids[] = $child->id;
                        }
                    }
                }
            }
        }

        return array_values(array_unique($ids));
    }

    private function append(Exam $exam, array $questionIds): int
    {
        $existing = DB::table('exam_draft_questions')->where('exam_id', $exam->id)->pluck('question_id')->all();
        $new = array_values(array_diff($questionIds, $existing));
        $position = (int) DB::table('exam_draft_questions')->where('exam_id', $exam->id)->max('position');

        foreach ($new as $questionId) {
            DB::table('exam_draft_questions')->insert(['exam_id' => $exam->id, 'question_id' => $questionId, 'position' => ++$position]);
        }

        $this->touch($exam);

        return count($new);
    }

    // Changes after publishing do not reach students until the exam is republished.
    private function touch(Exam $exam): void
    {
        if ($exam->status === 'published' && !$exam->unpublished_changes) {
            $exam->forceFill(['unpublished_changes' => true])->save();
        }
    }

    // --------------------------------------------------------------- pages

    public function index(Request $request)
    {
        $actor = $request->user();

        $query = $this->visibleExams($actor)->with(['course', 'subject', 'currentVersion'])->withCount('draftQuestions');

        if ($request->filled('course_id')) {
            $query->where('course_id', (int) $request->query('course_id'));
        }

        if (in_array($request->query('status'), ['draft', 'published', 'cancelled'], true)) {
            $query->where('status', $request->query('status'));
        }

        return view('admin.exams.index', [
            'exams'   => $query->orderByDesc('id')->paginate(20)->withQueryString(),
            'courses' => $this->accessibleCourses($actor)->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.exams.form', $this->formData($request->user(), null));
    }

    public function store(Request $request)
    {
        $actor = $request->user();
        $data = $this->validated($request, null);

        $exam = DB::transaction(function () use ($data, $actor) {
            $exam = Exam::create($this->fields($data) + [
                'course_id'  => $data['course_id'],
                'subject_id' => $data['subject_id'],
                'status'     => 'draft',
                'created_by' => $actor->id,
            ]);

            $exam->chapters()->sync($data['chapter_ids']);

            return $exam;
        });

        Activity::log('exam.created', 'Created examination "' . $exam->title . '".', $exam);

        return redirect()->route('admin.exams.show', $exam)->with('success', 'The examination was created as a draft. Now add its questions.');
    }

    public function edit(Request $request, Exam $exam)
    {
        $this->authorizeExam($request->user(), $exam);
        $this->ensureOpen($exam);

        return view('admin.exams.form', $this->formData($request->user(), $exam));
    }

    public function update(Request $request, Exam $exam)
    {
        $actor = $request->user();
        $this->authorizeExam($actor, $exam);
        $this->ensureOpen($exam);

        $subjectBefore = $exam->subject_id;
        $data = $this->validated($request, $exam);
        $removed = 0;

        DB::transaction(function () use ($exam, $data, $subjectBefore, &$removed) {
            $exam->fill($this->fields($data));
            $exam->course_id = $data['course_id'];
            $exam->subject_id = $data['subject_id'];
            $exam->save();

            $exam->chapters()->sync($data['chapter_ids']);

            // questions outside the chosen subject or chapters no longer belong in the draft
            $drafts = $exam->draftQuestions()->with('parent')->get();
            $drop = $drafts->filter(function ($q) use ($data, $subjectBefore) {
                if ((int) $data['subject_id'] !== (int) $subjectBefore) {
                    return true;
                }

                $chapter = $q->parent ? $q->parent->chapter_id : $q->chapter_id;

                return !in_array((int) $chapter, $data['chapter_ids'], true);
            })->pluck('id')->all();

            if ($drop) {
                $exam->draftQuestions()->detach($drop);
            }

            $removed = count($drop);
        });

        $this->touch($exam);

        Activity::log('exam.updated', 'Updated examination "' . $exam->title . '".', $exam);

        $message = 'The examination settings were saved.' . ($removed ? ' ' . $removed . ' question(s) outside the chosen chapters were removed from the draft.' : '');

        if ($exam->status === 'published') {
            $message .= ' Students keep getting the published version until you republish.';
        }

        return redirect()->route('admin.exams.show', $exam)->with('success', $message);
    }

    public function show(Request $request, Exam $exam)
    {
        $actor = $request->user();
        $this->authorizeExam($actor, $exam);

        ExamAttempts::finalizeOverdue();

        $exam->load(['course', 'subject', 'chapters', 'currentVersion']);

        $drafts = $exam->draftQuestions()->with(['parent', 'chapter'])->orderBy('exam_draft_questions.position')->get();
        $chapterIds = $exam->chapters->pluck('id')->all();
        $selectedIds = $drafts->pluck('id')->all();

        $filterChapter = $request->filled('chapter_id') && in_array((int) $request->query('chapter_id'), $chapterIds, true)
            ? (int) $request->query('chapter_id')
            : null;
        $difficulty = in_array($request->query('difficulty'), ['easy', 'medium', 'hard'], true) ? $request->query('difficulty') : null;
        $search = trim((string) $request->query('q'));

        $single = Question::visibleTo($actor)->with('chapter')
            ->where('type', 'mcq')->whereIn('mcq_kind', [1, 2])->whereNull('parent_id')->whereNotNull('correct_option')
            ->where('subject_id', $exam->subject_id)->whereIn('chapter_id', $chapterIds ?: [0])
            ->when($selectedIds, fn ($q) => $q->whereNotIn('id', $selectedIds))
            ->when($filterChapter, fn ($q) => $q->where('chapter_id', $filterChapter))
            ->when($difficulty, fn ($q) => $q->where('difficulty', $difficulty))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where(fn ($w) => $w->where('question_text', 'like', $like)->orWhere('context', 'like', $like));
            })
            ->orderBy('chapter_id')->orderBy('id')
            ->paginate(15)->withQueryString();

        $groups = Question::visibleTo($actor)->with(['chapter', 'linked'])
            ->where('type', 'mcq')->where('mcq_kind', 3)
            ->whereHas('linked', fn ($q) => $q->whereNotNull('correct_option'))
            ->where('subject_id', $exam->subject_id)->whereIn('chapter_id', $chapterIds ?: [0])
            ->when($selectedIds, fn ($q) => $q->whereDoesntHave('linked', fn ($c) => $c->whereIn('id', $selectedIds)))
            ->when($filterChapter, fn ($q) => $q->where('chapter_id', $filterChapter))
            ->when($search !== '', fn ($q) => $q->where('context', 'like', '%' . $search . '%'))
            ->limit(30)->get();

        $count = $drafts->count();

        return view('admin.exams.show', [
            'exam'     => $exam,
            'units'    => $this->units($drafts),
            'count'    => $count,
            'perQ'     => $exam->marksPerQuestion($count),
            'total'    => $exam->totalMarks($count),
            'single'   => $single,
            'groups'   => $groups,
            'attempts' => $exam->attemptsCount(),
            'attemptRows' => $request->user()->allows('results.view')
                ? ExamAttempt::with(['student', 'version'])->withCount('events')->where('exam_id', $exam->id)->orderByDesc('id')->limit(200)->get()
                : collect(),
            'versions' => $exam->versions()->get(),
        ]);
    }

    public function attempt(Request $request, Exam $exam, ExamAttempt $attempt)
    {
        $this->authorizeExam($request->user(), $exam);
        abort_unless($attempt->exam_id === $exam->id, 404);

        $attempt->load(['student', 'version']);

        return view('admin.exams.attempt', [
            'exam'    => $exam,
            'attempt' => $attempt,
            'events'  => $attempt->events()->orderBy('id')->get(),
        ]);
    }

    public function preview(Request $request, Exam $exam)
    {
        $this->authorizeExam($request->user(), $exam);

        $drafts = $exam->draftQuestions()->with('parent')->orderBy('exam_draft_questions.position')->get();
        $perQ = $exam->marksPerQuestion($drafts->count());

        return view('admin.exams.preview', [
            'exam'      => $exam->load(['course', 'subject']),
            'title'     => $exam->title,
            'questions' => $drafts->map(fn ($q) => ExamSnapshot::fromQuestion($q, $perQ))->values()->all(),
            'info'      => [
                'questions'    => $drafts->count(),
                'perQuestion'  => $perQ,
                'total'        => $exam->totalMarks($drafts->count()),
                'negative'     => $exam->negative_marking ? $exam->negative_value : null,
                'duration'     => $exam->duration_minutes,
                'starts_at'    => $exam->starts_at,
                'ends_at'      => $exam->ends_at,
            ],
            'instructions' => $exam->instructions,
            'heading'      => 'Preview of the draft (not published yet)',
        ]);
    }

    public function version(Request $request, Exam $exam, ExamVersion $version)
    {
        $this->authorizeExam($request->user(), $exam);
        abort_unless($version->exam_id === $exam->id, 404);

        return view('admin.exams.preview', [
            'exam'      => $exam->load(['course', 'subject']),
            'title'     => $version->title,
            'questions' => $version->questions->map(fn ($q) => $q->toArray())->all(),
            'info'      => [
                'questions'    => $version->question_count,
                'perQuestion'  => $version->marks_per_question,
                'total'        => $version->total_marks,
                'negative'     => $version->negative_marking ? $version->negative_value : null,
                'duration'     => $version->duration_minutes,
                'starts_at'    => $version->starts_at,
                'ends_at'      => $version->ends_at,
            ],
            'instructions' => $version->instructions,
            'heading'      => 'Published version ' . $version->version . ' (a permanent copy, it never changes)',
        ]);
    }

    // ----------------------------------------------------------- questions

    public function addQuestions(Request $request, Exam $exam)
    {
        $actor = $request->user();
        $this->authorizeExam($actor, $exam);
        $this->ensureOpen($exam);

        $data = $request->validate([
            'units'   => ['required', 'array', 'min:1'],
            'units.*' => ['string', 'regex:/^[qg]:\d+$/'],
        ], ['units.required' => 'Tick at least one question to add.']);

        $added = $this->append($exam, $this->expandUnits($exam, $actor, $data['units']));

        Activity::log('exam.questions_added', $added . ' question(s) added to "' . $exam->title . '".', $exam);

        return back()->with('success', $added . ' question(s) added.');
    }

    public function randomPick(Request $request, Exam $exam)
    {
        $actor = $request->user();
        $this->authorizeExam($actor, $exam);
        $this->ensureOpen($exam);

        $data = $request->validate([
            'count'      => ['required', 'integer', 'min:1', 'max:200'],
            'difficulty' => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
        ]);

        $chapterIds = $exam->chapters()->pluck('chapters.id')->all();
        $selectedIds = DB::table('exam_draft_questions')->where('exam_id', $exam->id)->pluck('question_id')->all();
        $base = fn () => Question::visibleTo($actor)->where('type', 'mcq')
            ->where('subject_id', $exam->subject_id)->whereIn('chapter_id', $chapterIds ?: [0]);

        $units = [];

        $singles = $base()->whereIn('mcq_kind', [1, 2])->whereNull('parent_id')->whereNotNull('correct_option')
            ->when($selectedIds, fn ($q) => $q->whereNotIn('id', $selectedIds))
            ->when(!empty($data['difficulty']), fn ($q) => $q->where('difficulty', $data['difficulty']))
            ->pluck('id');

        foreach ($singles as $id) {
            $units[] = [$id];
        }

        if (empty($data['difficulty'])) {
            $groups = $base()->where('mcq_kind', 3)->with('linked')
                ->whereHas('linked', fn ($q) => $q->whereNotNull('correct_option'))
                ->when($selectedIds, fn ($q) => $q->whereDoesntHave('linked', fn ($c) => $c->whereIn('id', $selectedIds)))
                ->get();

            foreach ($groups as $group) {
                $children = $group->linked->filter(fn ($c) => $c->correct_option)->pluck('id')->all();

                if ($children) {
                    $units[] = $children;
                }
            }
        }

        shuffle($units);

        $picked = [];

        foreach ($units as $unit) {
            if (count($picked) + count($unit) <= $data['count']) {
                $picked = array_merge($picked, $unit);
            }

            if (count($picked) >= $data['count']) {
                break;
            }
        }

        $added = $this->append($exam, $picked);

        Activity::log('exam.questions_added', $added . ' random question(s) added to "' . $exam->title . '".', $exam);

        return back()->with($added ? 'success' : 'warning', $added
            ? $added . ' random question(s) added.'
            : 'No more matching questions are available.');
    }

    public function removeQuestions(Request $request, Exam $exam)
    {
        $this->authorizeExam($request->user(), $exam);
        $this->ensureOpen($exam);

        $data = $request->validate(['unit' => ['required', 'string', 'regex:/^[qg]:\d+$/']]);
        [$kind, $id] = explode(':', $data['unit']);

        $ids = $kind === 'q'
            ? [(int) $id]
            : Question::where('parent_id', (int) $id)->pluck('id')->all();

        DB::table('exam_draft_questions')->where('exam_id', $exam->id)->whereIn('question_id', $ids ?: [0])->delete();
        $this->touch($exam);

        return back()->with('success', 'Removed from the examination.');
    }

    // ---------------------------------------------------- publish and others

    private function publishProblems(Exam $exam, Collection $drafts): array
    {
        $problems = [];

        if ($exam->status === 'cancelled') {
            $problems[] = 'A cancelled examination cannot be published.';
        }

        if ($drafts->isEmpty()) {
            $problems[] = 'Add at least one question.';
        }

        foreach ($drafts as $question) {
            if (!$question->correct_option || !$question->question_text) {
                $problems[] = 'Question #' . $question->id . ' is incomplete (it has no question text or correct answer).';
            }
        }

        if (!$exam->starts_at) {
            $problems[] = 'Set the start date and time.';
        }

        if (!$exam->ends_at) {
            $problems[] = 'Set the expiry date and time.';
        }

        if (!$exam->duration_minutes) {
            $problems[] = 'Set the duration in minutes.';
        }

        if ($exam->ends_at && $exam->ends_at->lte(now())) {
            $problems[] = 'The expiry time is already in the past.';
        }

        return $problems;
    }

    public function publish(Request $request, Exam $exam)
    {
        $actor = $request->user();
        $this->authorizeExam($actor, $exam);

        $drafts = $exam->draftQuestions()->with('parent')->orderBy('exam_draft_questions.position')->get();
        $problems = $this->publishProblems($exam, $drafts);

        if ($problems) {
            return back()->withErrors(['publish' => $problems]);
        }

        $copied = [];

        try {
            $version = DB::transaction(function () use ($exam, $drafts, $actor, &$copied) {
                $count = $drafts->count();
                $perQuestion = $exam->marksPerQuestion($count);

                $version = ExamVersion::create([
                    'exam_id'            => $exam->id,
                    'version'            => (int) ExamVersion::where('exam_id', $exam->id)->max('version') + 1,
                    'title'              => $exam->title,
                    'instructions'       => $exam->instructions,
                    'starts_at'          => $exam->starts_at,
                    'ends_at'            => $exam->ends_at,
                    'duration_minutes'   => $exam->duration_minutes,
                    'total_marks'        => round($exam->totalMarks($count), 2),
                    'marks_per_question' => $perQuestion,
                    'question_count'     => $count,
                    'negative_marking'   => $exam->negative_marking,
                    'negative_value'     => $exam->negative_value,
                    'shuffle_questions'  => $exam->shuffle_questions,
                    'shuffle_options'    => $exam->shuffle_options,
                    'single_session'     => $exam->single_session,
                    'log_activity'       => $exam->log_activity,
                    'review_after_close' => $exam->review_after_close,
                    'published_by'       => $actor->id,
                    'published_at'       => now(),
                ]);

                $groupImages = [];

                foreach ($drafts->values() as $i => $question) {
                    $row = ExamSnapshot::fromQuestion($question, $perQuestion);
                    $row['image'] = ExamSnapshot::copyImage($row['image'], $version->id, $copied);

                    if ($row['group_image']) {
                        $key = $row['group_image'];
                        $groupImages[$key] ??= ExamSnapshot::copyImage($key, $version->id, $copied);
                        $row['group_image'] = $groupImages[$key];
                    }

                    $row['exam_version_id'] = $version->id;
                    $row['position'] = $i + 1;

                    ExamQuestion::create($row);
                }

                $exam->forceFill([
                    'status'               => 'published',
                    'published_version_id' => $version->id,
                    'unpublished_changes'  => false,
                ])->save();

                return $version;
            });
        } catch (\Throwable $e) {
            foreach ($copied as $file) {
                @unlink($file);
            }

            report($e);

            return back()->withErrors(['publish' => 'The examination could not be published. Nothing was changed.']);
        }

        Activity::log('exam.published', 'Published "' . $exam->title . '" as version ' . $version->version . '.', $exam, ['version' => $version->version]);

        \App\Support\Notify::examPublished($exam, $version, $actor);

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Published as version ' . $version->version . '. A permanent copy of the questions was saved.');
    }

    public function unpublish(Request $request, Exam $exam)
    {
        $this->authorizeExam($request->user(), $exam);

        if ($exam->status !== 'published') {
            return back()->withErrors(['publish' => 'This examination is not published.']);
        }

        if ($exam->attemptsCount() > 0) {
            return back()->withErrors(['publish' => 'Students have already started this examination, so it cannot be unpublished. Cancel it instead.']);
        }

        $exam->forceFill(['status' => 'draft', 'published_version_id' => null, 'unpublished_changes' => false])->save();

        Activity::log('exam.unpublished', 'Unpublished "' . $exam->title . '".', $exam);

        return back()->with('success', 'The examination is a draft again. The published versions stay in its history.');
    }

    public function cancel(Request $request, Exam $exam)
    {
        $this->authorizeExam($request->user(), $exam);

        if ($exam->status === 'cancelled') {
            return back();
        }

        $exam->forceFill(['status' => 'cancelled', 'unpublished_changes' => false])->save();

        Activity::log('exam.cancelled', 'Cancelled "' . $exam->title . '".', $exam);

        \App\Support\Notify::examCancelled($exam);

        return back()->with('success', 'The examination was cancelled. Students can no longer start it; any results are kept.');
    }

    public function destroy(Request $request, Exam $exam)
    {
        $this->authorizeExam($request->user(), $exam);

        if ($exam->attemptsCount() > 0) {
            return back()->withErrors(['publish' => 'Students have taken part in this examination, so it cannot be deleted. Its records are kept.']);
        }

        $title = $exam->title;
        $versionIds = $exam->versions()->pluck('id')->all();

        DB::transaction(fn () => $exam->delete());

        foreach ($versionIds as $versionId) {
            ExamSnapshot::deleteImages($versionId);
        }

        Activity::log('exam.deleted', 'Deleted examination "' . $title . '".');

        return redirect()->route('admin.exams.index')->with('success', 'The examination was deleted.');
    }
}