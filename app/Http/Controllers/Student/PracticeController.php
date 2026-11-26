<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PracticeSession;
use App\Models\PracticeSessionItem;
use App\Services\PracticeService;
use App\Support\Bangla;
use App\Support\ChapterGroups;
use App\Support\StudentScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PracticeController extends Controller
{
    public function __construct(private PracticeService $practice)
    {
    }

    // ------------------------------------------------------------ choosing

    public function index(Request $request)
    {
        $student = $request->user();
        $courses = StudentScope::courses($student)->with('chapters.subject')->get();

        $payload = [
            'courses'   => $courses->map(fn ($course) => [
                'id'       => $course->id,
                'title'    => $course->title,
                'sections' => $course->chapters->groupBy('subject_id')->map(function ($group) {
                    $subject = $group->first()->subject;

                    return [
                        'label'  => 'Class ' . $subject->class_level . ' - ' . $subject->name,
                        'sort'   => sprintf('%03d-%05d', $subject->class_level, $subject->id),
                        'groups' => array_map(fn ($g) => [
                            'key'   => $g['key'],
                            'title' => $g['title'],
                            'multi' => $g['multi'],
                            'parts' => array_map(fn ($p) => ['id' => $p['id'], 'label' => $p['label'], 'name' => $p['name']], $g['parts']),
                        ], ChapterGroups::build($group)),
                    ];
                })->sortBy('sort')->values()->all(),
            ])->values()->all(),
            'preselect' => $this->preselect($request, $courses),
            'old'       => [
                'course'   => old('course_id'),
                'chapters' => array_map('intval', (array) old('chapter_ids', [])),
                'main'     => (array) old('main', []),
            ],
        ];

        $active = $this->practice->activeFor($student);

        if ($active && !$this->practice->stillAllowed($student, $active)) {
            $this->practice->finish($active);
            $active = null;
        }

        $resume = null;

        if ($active) {
            $stats = PracticeSessionItem::where('session_id', $active->id)
                ->selectRaw('COUNT(answered_at) AS answered, COALESCE(SUM(is_correct), 0) AS correct')
                ->first();

            $resume = ['answered' => (int) $stats->answered, 'correct' => (int) $stats->correct, 'started' => $active->created_at];
        }

        return view('student.practice.setup', compact('payload', 'resume'));
    }

    // A link such as "Practice" on a chapter of the course page chooses the course and the chapter in advance.
    private function preselect(Request $request, $courses): array
    {
        $courseId = $request->filled('course_id') ? (int) $request->query('course_id') : null;
        $chapterId = $request->filled('chapter_id') ? (int) $request->query('chapter_id') : null;

        $course = $courseId ? $courses->firstWhere('id', $courseId) : null;

        if (!$course && $chapterId) {
            $course = $courses->first(fn ($c) => $c->chapters->contains('id', $chapterId));
        }

        if (!$course && $courses->count() === 1) {
            $course = $courses->first();
        }

        $chapters = ($course && $chapterId && $course->chapters->contains('id', $chapterId)) ? [$chapterId] : [];

        return ['course' => $course ? $course->id : null, 'chapters' => $chapters];
    }

    public function start(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'course_id'     => ['required', 'integer'],
            'chapter_ids'   => ['required', 'array', 'min:1'],
            'chapter_ids.*' => ['integer'],
            'main'          => ['nullable', 'array'],
            'main.*'        => ['string', 'max:60'],
            'difficulty'    => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
            'only_new'      => ['nullable', 'boolean'],
        ], [
            'chapter_ids.required' => 'Choose at least one chapter.',
            'chapter_ids.min'      => 'Choose at least one chapter.',
        ]);

        // the course must be open to this student right now
        $course = StudentScope::courses($student)->with('chapters.subject')->where('courses.id', (int) $data['course_id'])->first();

        if (!$course) {
            return back()->withInput()->withErrors(['course_id' => 'This course is not available to you.']);
        }

        $chosen = array_map('intval', $data['chapter_ids']);

        // a main chapter chosen without any of its parts includes all of its parts
        foreach ($course->chapters->groupBy('subject_id') as $subjectChapters) {
            foreach (ChapterGroups::build($subjectChapters) as $group) {
                if (in_array($group['key'], (array) ($data['main'] ?? []), true) && !array_intersect(ChapterGroups::ids($group), $chosen)) {
                    $chosen = array_merge($chosen, ChapterGroups::ids($group));
                }
            }
        }

        $inCourse = $course->chapters->pluck('id')->map(fn ($id) => (int) $id)->all();
        $chapterIds = array_values(array_unique(array_intersect($chosen, $inCourse)));

        if (!$chapterIds) {
            return back()->withInput()->withErrors(['chapter_ids' => 'Choose at least one chapter of this course.']);
        }

        $difficulty = $data['difficulty'] ?? null;
        $onlyNew = !empty($data['only_new']);

        $candidate = new PracticeSession(['chapter_ids' => $chapterIds, 'difficulty' => $difficulty ?: null, 'only_new' => $onlyNew]);

        if (!$this->practice->eligible($student, $candidate)->exists()) {
            return back()->withInput()->withErrors([
                'chapter_ids' => $onlyNew
                    ? 'You have already answered every matching question correctly. Choose other chapters or turn that option off.'
                    : 'No multiple-choice questions match your selection. Try other chapters or another difficulty.',
            ]);
        }

        $this->practice->start($student, $chapterIds, $course->id, $difficulty, $onlyNew);

        return redirect()->route('student.practice.run');
    }

    // ------------------------------------------------------------ practising

    public function run(Request $request)
    {
        $student = $request->user();
        $session = $this->practice->activeFor($student);

        if (!$session) {
            return redirect()->route('student.practice');
        }

        if (!$this->practice->stillAllowed($student, $session)) {
            $this->practice->finish($session);

            return redirect()->route('student.practice')->withErrors(['course' => 'This course is no longer available to you.']);
        }

        return view('student.practice.run', [
            'payload' => [
                'session' => $session->id,
                'state'   => $this->practice->state($student, $session),
                'labels'  => array_values(Bangla::OPTION_LABELS),
                'urls'    => [
                    'state'    => route('student.practice.state'),
                    'next'     => route('student.practice.next'),
                    'jump'     => route('student.practice.jump'),
                    'answer'   => route('student.practice.answer'),
                    'flag'     => route('student.practice.flag'),
                    'setup'    => route('student.practice'),
                    'progress' => route('student.progress'),
                ],
            ],
        ]);
    }

    // The practice of this student, or the JSON answer that tells the page what is wrong.
    private function guard(Request $request): PracticeSession|JsonResponse
    {
        $student = $request->user();
        $session = $this->practice->activeFor($student);

        if (!$session) {
            return response()->json(['message' => 'This practice has ended. Please start a new one.', 'redirect' => route('student.practice')], 409);
        }

        if (!$this->practice->stillAllowed($student, $session)) {
            $this->practice->finish($session);

            return response()->json(['message' => 'This course is no longer available to you.', 'redirect' => route('student.practice')], 403);
        }

        return $session;
    }

    public function state(Request $request)
    {
        $session = $this->guard($request);

        if ($session instanceof JsonResponse) {
            return $session;
        }

        return response()->json($this->practice->state($request->user(), $session));
    }

    public function next(Request $request)
    {
        $session = $this->guard($request);

        if ($session instanceof JsonResponse) {
            return $session;
        }

        $student = $request->user();
        $exhausted = !$this->practice->next($student, $session);

        return response()->json($this->practice->state($student, $session, $exhausted));
    }

    public function jump(Request $request)
    {
        $session = $this->guard($request);

        if ($session instanceof JsonResponse) {
            return $session;
        }

        $data = $request->validate(['position' => ['required', 'integer', 'min:1']]);

        if (!$this->practice->jump($session, (int) $data['position'])) {
            return response()->json(['message' => 'That question could not be found.'], 404);
        }

        return response()->json($this->practice->state($request->user(), $session));
    }

    public function answer(Request $request)
    {
        $session = $this->guard($request);

        if ($session instanceof JsonResponse) {
            return $session;
        }

        $data = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
            'option'   => ['required', Rule::in(['A', 'B', 'C', 'D'])],
        ]);

        $student = $request->user();
        $result = $this->practice->answer($student, $session, (int) $data['position'], $data['option']);

        if ($result === 'missing') {
            return response()->json(['message' => 'That question could not be found.'], 404);
        }

        if ($result === 'locked') {
            $this->practice->finish($session);

            return response()->json(['message' => 'This course is no longer available to you.', 'redirect' => route('student.practice')], 403);
        }

        return response()->json($this->practice->state($student, $session->fresh()));
    }

    public function flag(Request $request)
    {
        $session = $this->guard($request);

        if ($session instanceof JsonResponse) {
            return $session;
        }

        $data = $request->validate([
            'position' => ['required', 'integer', 'min:1'],
            'flagged'  => ['required', 'boolean'],
        ]);

        if (!$this->practice->flag($session, (int) $data['position'], (bool) $data['flagged'])) {
            return response()->json(['message' => 'That question could not be found.'], 404);
        }

        return response()->json(['ok' => true]);
    }

    public function finish(Request $request)
    {
        $session = $this->practice->activeFor($request->user());

        if ($session) {
            $this->practice->finish($session);
        }

        return redirect()->route('student.progress')->with('success', 'Practice finished. Your answers are saved in your progress.');
    }
}