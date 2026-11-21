<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamVersion;
use App\Models\MarkAdjustment;
use App\Models\Subject;
use App\Models\User;
use App\Services\ExamAttempts;
use App\Support\Activity;
use App\Support\ExamReview;
use App\Support\Phone;
use App\Support\StudentId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResultController extends Controller
{
    private function authorizeAttempt(User $actor, ExamAttempt $attempt): void
    {
        abort_unless($actor->canAccessCourse((int) $attempt->exam->course_id), 403, 'You do not have access to this course.');
    }

    // The attempts this person may see, narrowed by the filters.
    private function filtered(Request $request, User $actor)
    {
        $courseIds = $actor->accessibleCourseIds();

        $query = ExamAttempt::query()->whereHas('exam', function ($q) use ($request, $courseIds) {
            if ($courseIds !== null) {
                $q->whereIn('course_id', $courseIds ?: [0]);
            }

            if ($request->filled('course_id')) {
                $q->where('course_id', (int) $request->query('course_id'));
            }

            if ($request->filled('subject_id')) {
                $q->where('subject_id', (int) $request->query('subject_id'));
            }
        });

        $status = $request->query('status', 'submitted');

        if (in_array($status, ['submitted', 'in_progress'], true)) {
            $query->where('exam_attempts.status', $status);
        }

        if ($request->filled('exam_id')) {
            $query->where('exam_attempts.exam_id', (int) $request->query('exam_id'));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $like = '%' . $term . '%';
            $phone = Phone::normalize($term);
            $digits = ltrim(StudentId::clean($term), '0');

            $query->whereHas('student', function ($s) use ($like, $phone, $digits) {
                $s->where(function ($w) use ($like, $phone, $digits) {
                    $w->where('name', 'like', $like)
                        ->orWhere('student_id', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('recovery_email', 'like', $like);

                    if ($phone) {
                        $w->orWhere('phone', $phone);
                    } elseif (strlen($digits) >= 3) {
                        $w->orWhere('phone', 'like', '%' . $digits . '%');
                    }
                });
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $actor = $request->user();

        ExamAttempts::finalizeOverdue();

        $status = $request->query('status', 'submitted');
        $examId = $request->filled('exam_id') ? (int) $request->query('exam_id') : null;

        $stats = $this->filtered($request, $actor)
            ->where('exam_attempts.status', 'submitted')
            ->join('exam_versions', 'exam_versions.id', '=', 'exam_attempts.exam_version_id')
            ->selectRaw('COUNT(*) AS n, MAX(exam_attempts.score) AS hi, MIN(exam_attempts.score) AS lo, AVG(exam_attempts.score) AS av,
                MAX(exam_attempts.score / exam_versions.total_marks * 100) AS hip,
                MIN(exam_attempts.score / exam_versions.total_marks * 100) AS lop,
                AVG(exam_attempts.score / exam_versions.total_marks * 100) AS avp')
            ->first();

        // equal marks share a rank; people with the same marks are listed by earlier submission
        $ranks = [];

        if ($examId && $status === 'submitted') {
            $all = $this->filtered($request, $actor)
                ->orderByDesc('exam_attempts.score')->orderBy('exam_attempts.submitted_at')->orderBy('exam_attempts.id')
                ->get(['exam_attempts.id', 'exam_attempts.score']);

            $position = 0;
            $rank = 0;
            $previous = null;

            foreach ($all as $row) {
                $position++;

                if ($previous === null || (float) $row->score !== $previous) {
                    $rank = $position;
                    $previous = (float) $row->score;
                }

                $ranks[$row->id] = $rank;
            }
        }

        $query = $this->filtered($request, $actor)->with(['student', 'exam.course', 'exam.subject', 'version']);

        if ($examId) {
            $query->orderByDesc('exam_attempts.score')->orderBy('exam_attempts.submitted_at')->orderBy('exam_attempts.id');
        } else {
            $query->orderByDesc('exam_attempts.id');
        }

        $courseIds = $actor->accessibleCourseIds();

        return view('admin.results.index', [
            'attempts' => $query->paginate(25)->withQueryString(),
            'stats'    => $stats,
            'ranks'    => $ranks,
            'examId'   => $examId,
            'status'   => $status,
            'courses'  => Course::query()->when($courseIds !== null, fn ($q) => $q->whereIn('id', $courseIds ?: [0]))->orderBy('title')->get(),
            'subjects' => Subject::orderBy('class_level')->orderBy('id')->get(),
            'exams'    => Exam::with('course')->when($courseIds !== null, fn ($q) => $q->whereIn('course_id', $courseIds ?: [0]))->orderByDesc('id')->get(),
        ]);
    }

    public function show(Request $request, ExamAttempt $attempt)
    {
        $this->authorizeAttempt($request->user(), $attempt);

        $attempt = ExamAttempts::finalizeIfDue($attempt);
        $attempt->load(['student', 'exam.course', 'exam.subject', 'version']);

        return view('admin.results.show', [
            'attempt'     => $attempt,
            'version'     => $attempt->version,
            'items'       => $attempt->status === 'submitted' ? ExamReview::build($attempt) : [],
            'adjustments' => $attempt->adjustments()->get(),
        ]);
    }

    public function adjust(Request $request, ExamAttempt $attempt)
    {
        $actor = $request->user();
        $this->authorizeAttempt($actor, $attempt);

        abort_unless($attempt->status === 'submitted', 403, 'Only a submitted examination can be adjusted.');

        $version = ExamVersion::findOrFail($attempt->exam_version_id);
        $min = $version->negative_marking ? -round($version->question_count * $version->negative_value, 2) : 0;
        $max = (float) $version->total_marks;

        $data = $request->validate([
            'score'  => ['required', 'numeric', 'between:' . $min . ',' . $max],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'score.between'  => 'The marks must be between ' . $min . ' and ' . $max . '.',
            'reason.required' => 'Please write the reason for the change.',
            'reason.min'     => 'Please write the reason for the change (at least 5 characters).',
        ]);

        $new = round((float) $data['score'], 2);

        DB::transaction(function () use ($attempt, $actor, $new, $data) {
            $locked = ExamAttempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();
            $old = (float) $locked->score;

            if (abs($old - $new) < 0.005) {
                throw ValidationException::withMessages(['score' => 'The new marks are the same as the current marks.']);
            }

            $locked->forceFill(['score' => $new, 'adjusted' => true])->save();

            MarkAdjustment::create([
                'attempt_id'    => $locked->id,
                'adjusted_by'   => $actor->id,
                'adjuster_name' => $actor->name ?: $actor->email,
                'adjuster_role' => $actor->role,
                'old_score'     => $old,
                'new_score'     => $new,
                'reason'        => trim($data['reason']),
                'created_at'    => now(),
            ]);
        });

        Activity::log(
            'result.adjusted',
            'Changed the marks of student ' . ($attempt->student->student_id ?? '#' . $attempt->user_id) . ' in "' . $attempt->exam->title . '" to ' . $new . '.',
            $attempt->exam,
            ['attempt' => $attempt->id, 'new_score' => $new, 'reason' => trim($data['reason'])]
        );

        \App\Support\Notify::marksAdjusted($attempt, $new, $actor);

        return back()->with('success', 'The marks were changed and the change was recorded.');
    }
}