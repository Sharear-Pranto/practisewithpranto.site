<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamEvent;
use App\Models\ExamQuestion;
use App\Models\ExamVersion;
use App\Models\User;
use App\Services\ExamAttempts;
use App\Support\Activity;
use App\Support\ExamReview;
use App\Support\StudentScope;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    private const EVENT_TYPES = ['tab_hidden', 'window_blur', 'copy', 'cut', 'paste', 'context_menu', 'print', 'fullscreen_exit'];

    // a second device may only take over when the first one has been silent this long
    private const TAKEOVER_SECONDS = 90;

    // ------------------------------------------------------------- helpers

    private function enrolledCourseIds(User $student): array
    {
        return StudentScope::courses($student)->pluck('courses.id')->map(fn ($id) => (int) $id)->all();
    }

    private function attemptOf(User $student, Exam $exam): ?ExamAttempt
    {
        return ExamAttempt::where('exam_id', $exam->id)->where('user_id', $student->id)->first();
    }

    // A student may open an exam when it is published for a course they are enrolled in, or when they already have an attempt.
    private function guard(User $student, Exam $exam): ?ExamAttempt
    {
        $attempt = $this->attemptOf($student, $exam);

        if ($attempt) {
            return $attempt;
        }

        $allowed = $exam->status === 'published'
            && $exam->published_version_id
            && in_array((int) $exam->course_id, $this->enrolledCourseIds($student), true);

        abort_unless($allowed, 404);

        return null;
    }

    private function record(ExamAttempt $attempt, ExamVersion $version, string $type, ?string $detail, Request $request): void
    {
        if (!$version->log_activity) {
            return;
        }

        if (ExamEvent::where('attempt_id', $attempt->id)->count() >= 500) {
            return;
        }

        ExamEvent::create([
            'attempt_id' => $attempt->id,
            'type'       => $type,
            'detail'     => $detail ? mb_substr($detail, 0, 255) : null,
            'ip'         => $request->ip(),
            'created_at' => now(),
        ]);
    }

    // With "one device at a time" the attempt belongs to one browser session.
    private function claimSession(Request $request, ExamAttempt $attempt, ExamVersion $version): bool
    {
        $sid = $request->session()->getId();

        if (!$version->single_session) {
            $attempt->forceFill(['last_seen_at' => now()])->save();

            return true;
        }

        $other = $attempt->session_id && $attempt->session_id !== $sid;
        $recent = $attempt->last_seen_at && $attempt->last_seen_at->gt(now()->subSeconds(self::TAKEOVER_SECONDS));

        if ($other && $recent) {
            $this->record($attempt, $version, 'session_conflict', 'Opened from another browser or device.', $request);

            return false;
        }

        if ($other) {
            $this->record($attempt, $version, 'session_takeover', 'Continued in a new browser or device.', $request);
        }

        $attempt->forceFill(['session_id' => $sid, 'last_seen_at' => now()])->save();

        return true;
    }

    private function ownsSession(Request $request, ExamAttempt $attempt, ExamVersion $version): bool
    {
        return !$version->single_session || $attempt->session_id === $request->session()->getId();
    }

    private function syncAnswers(ExamAttempt $attempt, array $map): void
    {
        $valid = array_map('intval', $attempt->question_order);

        foreach ($map as $questionId => $display) {
            $questionId = (int) $questionId;

            if (!in_array($questionId, $valid, true)) {
                continue;
            }

            if ($display === null || $display === '') {
                ExamAnswer::where('attempt_id', $attempt->id)->where('exam_question_id', $questionId)->delete();

                continue;
            }

            $original = ExamAttempts::originalLetter($attempt->option_orders[$questionId] ?? 'ABCD', (string) $display);

            if ($original === null) {
                continue;
            }

            ExamAnswer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'exam_question_id' => $questionId],
                ['selected_option' => $original, 'is_correct' => null, 'answered_at' => now()]
            );
        }
    }

    // ---------------------------------------------------------------- lists

    public function index(Request $request)
    {
        $student = $request->user();

        ExamAttempts::finalizeOverdue($student->id);

        $courseIds = $this->enrolledCourseIds($student);
        $attempts = ExamAttempt::where('user_id', $student->id)->get()->keyBy('exam_id');

        $exams = Exam::with(['course', 'subject', 'currentVersion'])
            ->where(function ($q) use ($courseIds, $attempts) {
                $q->where(fn ($p) => $p->where('status', 'published')->whereIn('course_id', $courseIds ?: [0]))
                    ->orWhereIn('id', $attempts->keys()->all() ?: [0]);
            })
            ->get();

        $upcoming = [];
        $ongoing = [];
        $completed = [];

        foreach ($exams as $exam) {
            $attempt = $attempts->get($exam->id);
            $version = $attempt ? ExamVersion::find($attempt->exam_version_id) : $exam->currentVersion;

            if (!$version) {
                continue;
            }

            $row = ['exam' => $exam, 'version' => $version, 'attempt' => $attempt];

            if ($attempt && $attempt->status === 'submitted') {
                $completed[] = $row + ['state' => 'submitted', 'at' => $attempt->submitted_at];
            } elseif ($attempt) {
                $ongoing[] = $row + ['state' => 'in_progress', 'at' => $attempt->deadline_at];
            } elseif ($version->starts_at->gt(now())) {
                $upcoming[] = $row + ['state' => 'upcoming', 'at' => $version->starts_at];
            } elseif ($version->ends_at->gt(now())) {
                $ongoing[] = $row + ['state' => 'open', 'at' => $version->ends_at];
            } else {
                $completed[] = $row + ['state' => 'missed', 'at' => $version->ends_at];
            }
        }

        usort($upcoming, fn ($a, $b) => $a['at']->getTimestamp() <=> $b['at']->getTimestamp());
        usort($ongoing, fn ($a, $b) => $a['at']->getTimestamp() <=> $b['at']->getTimestamp());
        usort($completed, fn ($a, $b) => $b['at']->getTimestamp() <=> $a['at']->getTimestamp());

        return view('student.exams.index', compact('upcoming', 'ongoing', 'completed'));
    }

    public function show(Request $request, Exam $exam)
    {
        $attempt = $this->guard($request->user(), $exam);

        if ($attempt) {
            $attempt = ExamAttempts::finalizeIfDue($attempt);
        }

        $version = $attempt ? ExamVersion::findOrFail($attempt->exam_version_id) : $exam->currentVersion;

        abort_unless($version, 404);

        return view('student.exams.show', [
            'exam'    => $exam->loadMissing(['course', 'subject']),
            'version' => $version,
            'attempt' => $attempt,
        ]);
    }

    // ---------------------------------------------------------------- taking

    public function start(Request $request, Exam $exam)
    {
        $student = $request->user();
        $attempt = $this->guard($student, $exam);

        if ($attempt) {
            $attempt = ExamAttempts::finalizeIfDue($attempt);

            return redirect()->route($attempt->status === 'submitted' ? 'student.exams.submitted' : 'student.exams.take', $exam);
        }

        $version = $exam->currentVersion;

        if (!$version || $version->starts_at->gt(now())) {
            return back()->withErrors(['exam' => 'This examination has not started yet.']);
        }

        if ($version->ends_at->lte(now())) {
            return back()->withErrors(['exam' => 'This examination has expired.']);
        }

        $created = true;

        try {
            $attempt = ExamAttempts::begin($exam, $version, $student);
        } catch (QueryException $e) {
            // started in another tab at the same moment: carry on with that attempt
            $attempt = $this->attemptOf($student, $exam);
            $created = false;

            if (!$attempt) {
                throw $e;
            }
        }

        if ($created) {
            Activity::log('exam.started', 'Started "' . $exam->title . '".', $exam, ['version' => $version->version], $student);
        }

        return redirect()->route('student.exams.take', $exam);
    }

    public function take(Request $request, Exam $exam)
    {
        $student = $request->user();
        $attempt = $this->guard($student, $exam);

        if (!$attempt) {
            return redirect()->route('student.exams.show', $exam);
        }

        $attempt = ExamAttempts::finalizeIfDue($attempt);

        if ($attempt->status === 'in_progress' && $exam->status === 'cancelled') {
            $attempt = ExamAttempts::finalize($attempt, 'cancelled');
        }

        if ($attempt->status === 'submitted') {
            return redirect()->route('student.exams.submitted', $exam);
        }

        $version = ExamVersion::findOrFail($attempt->exam_version_id);

        if (!$this->claimSession($request, $attempt, $version)) {
            return redirect()->route('student.exams.show', $exam)->withErrors([
                'exam' => 'This examination is open in another browser or device. Close it there first. If that device is switched off, wait about 90 seconds and try again.',
            ]);
        }

        $rows = ExamQuestion::where('exam_version_id', $version->id)->get()->keyBy('id');
        $answers = ExamAnswer::where('attempt_id', $attempt->id)->pluck('selected_option', 'exam_question_id');

        // only what the student needs: the correct answers and explanations are never sent to the browser
        $questions = [];

        foreach ($attempt->question_order as $i => $questionId) {
            $row = $rows->get($questionId);

            if (!$row) {
                continue;
            }

            $order = $attempt->option_orders[$questionId] ?? 'ABCD';
            $options = [];

            foreach (['A', 'B', 'C', 'D'] as $position => $display) {
                $options[$display] = $row->{'option_' . strtolower($order[$position])};
            }

            $questions[] = [
                'id'            => $row->id,
                'number'        => $i + 1,
                'group_context' => $row->group_context,
                'group_image'   => $row->group_image,
                'context'       => $row->context,
                'image'         => $row->image,
                'text'          => $row->question_text,
                'options'       => $options,
                'selected'      => isset($answers[$questionId]) ? ExamAttempts::displayLetter($order, $answers[$questionId]) : null,
            ];
        }

        return view('student.exams.take', [
            'exam'      => $exam,
            'version'   => $version,
            'attempt'   => $attempt,
            'questions' => $questions,
            'total'     => count($questions),
            'config'    => [
                'attempt'      => $attempt->id,
                'remaining'    => ExamAttempts::remaining($attempt),
                'answerUrl'    => route('student.exams.answer', $exam),
                'heartbeatUrl' => route('student.exams.heartbeat', $exam),
                'eventUrl'     => route('student.exams.event', $exam),
                'submittedUrl' => route('student.exams.submitted', $exam),
                'logActivity'  => (bool) $version->log_activity,
                'csrf'         => csrf_token(),
            ],
        ]);
    }

    // Saves one answer the moment the student picks it.
    public function answer(Request $request, Exam $exam)
    {
        $attempt = $this->attemptOf($request->user(), $exam);

        if (!$attempt) {
            return response()->json(['error' => 'no_attempt'], 404);
        }

        $version = ExamVersion::findOrFail($attempt->exam_version_id);

        if ($attempt->status === 'submitted') {
            return response()->json(['submitted' => true], 409);
        }

        if (!$this->ownsSession($request, $attempt, $version)) {
            return response()->json(['conflict' => true], 409);
        }

        if (!ExamAttempts::acceptsAnswers($attempt)) {
            ExamAttempts::finalize($attempt, 'timeout');

            return response()->json(['submitted' => true], 409);
        }

        $data = $request->validate([
            'question' => ['required', 'integer'],
            'option'   => ['nullable', Rule::in(['A', 'B', 'C', 'D'])],
        ]);

        if (!in_array((int) $data['question'], array_map('intval', $attempt->question_order), true)) {
            return response()->json(['error' => 'invalid_question'], 422);
        }

        $this->syncAnswers($attempt, [$data['question'] => $data['option'] ?? null]);

        $attempt->forceFill(['last_seen_at' => now()])->save();

        return response()->json([
            'saved'     => true,
            'answered'  => ExamAnswer::where('attempt_id', $attempt->id)->count(),
            'remaining' => ExamAttempts::remaining($attempt),
        ]);
    }

    // Keeps the session alive and tells the page how much time is really left.
    public function heartbeat(Request $request, Exam $exam)
    {
        $attempt = $this->attemptOf($request->user(), $exam);

        if (!$attempt) {
            return response()->json(['error' => 'no_attempt'], 404);
        }

        $version = ExamVersion::findOrFail($attempt->exam_version_id);
        $attempt = ExamAttempts::finalizeIfDue($attempt);

        if ($attempt->status === 'submitted') {
            return response()->json(['submitted' => true]);
        }

        if (!$this->ownsSession($request, $attempt, $version)) {
            return response()->json(['conflict' => true], 409);
        }

        $attempt->forceFill(['last_seen_at' => now()])->save();

        return response()->json(['remaining' => ExamAttempts::remaining($attempt)]);
    }

    public function event(Request $request, Exam $exam)
    {
        $attempt = $this->attemptOf($request->user(), $exam);

        if ($attempt && $attempt->status === 'in_progress') {
            $data = $request->validate(['type' => ['required', Rule::in(self::EVENT_TYPES)]]);

            $this->record($attempt, ExamVersion::findOrFail($attempt->exam_version_id), $data['type'], null, $request);
        }

        return response()->json(['ok' => true]);
    }

    public function submit(Request $request, Exam $exam)
    {
        $attempt = $this->attemptOf($request->user(), $exam);

        abort_unless($attempt, 404);

        if ($attempt->status === 'submitted') {
            return redirect()->route('student.exams.submitted', $exam);
        }

        $version = ExamVersion::findOrFail($attempt->exam_version_id);

        if (!$this->ownsSession($request, $attempt, $version)) {
            return redirect()->route('student.exams.show', $exam)->withErrors([
                'exam' => 'This examination is open in another browser or device, so it cannot be submitted from here.',
            ]);
        }

        // the last answers the browser still holds are accepted only before the deadline
        if (ExamAttempts::acceptsAnswers($attempt) && $request->filled('answers')) {
            $map = json_decode((string) $request->input('answers'), true);

            if (is_array($map)) {
                $this->syncAnswers($attempt, $map);
            }
        }

        $late = ExamAttempts::remaining($attempt) <= ExamAttempts::GRACE_SECONDS;
        $reason = ($late || $request->boolean('auto')) && $late ? 'timeout' : 'manual';

        ExamAttempts::finalize($attempt, $reason);

        return redirect()->route('student.exams.submitted', $exam);
    }

    // The whole paper after submitting: the student's answers, the correct answers, marks and explanations.
    public function review(Request $request, Exam $exam)
    {
        $attempt = $this->attemptOf($request->user(), $exam);

        abort_unless($attempt, 404);

        $attempt = ExamAttempts::finalizeIfDue($attempt);

        if ($attempt->status !== 'submitted') {
            return redirect()->route('student.exams.take', $exam);
        }

        $reviewVersion = ExamVersion::findOrFail($attempt->exam_version_id);

        if (!ExamAttempts::reviewOpen($reviewVersion, $exam)) {
            return redirect()->route('student.exams.submitted', $exam);
        }

        return view('student.exams.review', [
            'exam'    => $exam,
            'attempt' => $attempt,
            'version' => ExamVersion::findOrFail($attempt->exam_version_id),
            'items'   => ExamReview::build($attempt),
        ]);
    }

    public function results(Request $request)
    {
        $student = $request->user();

        ExamAttempts::finalizeOverdue($student->id);

        return view('student.results', [
            'attempts' => ExamAttempt::with(['exam.course', 'version'])
                ->where('user_id', $student->id)
                ->where('status', 'submitted')
                ->orderByDesc('submitted_at')
                ->get(),
        ]);
    }

    public function submitted(Request $request, Exam $exam)
    {
        $attempt = $this->attemptOf($request->user(), $exam);

        abort_unless($attempt, 404);

        $attempt = ExamAttempts::finalizeIfDue($attempt);

        if ($attempt->status !== 'submitted') {
            return redirect()->route('student.exams.take', $exam);
        }

        return view('student.exams.submitted', [
            'exam'    => $exam,
            'attempt' => $attempt,
            'version' => ExamVersion::findOrFail($attempt->exam_version_id),
        ]);
    }
}