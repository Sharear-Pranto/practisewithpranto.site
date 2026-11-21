<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\ExamVersion;
use App\Models\User;
use App\Support\Activity;
use App\Support\OptionOrder;
use Illuminate\Support\Facades\DB;

// Everything that decides when an attempt starts, ends and how it is marked. It runs on the server only.
class ExamAttempts
{
    // answers that reach the server up to this many seconds after the deadline still count (network delay)
    public const GRACE_SECONDS = 3;

    public static function remaining(ExamAttempt $attempt): int
    {
        return max(0, $attempt->deadline_at->getTimestamp() - now()->getTimestamp());
    }

    // Is a request that arrives now still allowed to change answers?
    public static function acceptsAnswers(ExamAttempt $attempt): bool
    {
        return $attempt->status === 'in_progress'
            && now()->getTimestamp() <= $attempt->deadline_at->getTimestamp() + self::GRACE_SECONDS;
    }

    // May the student see the correct answers now? Some exams keep them hidden until the examination closes.
    public static function reviewOpen(ExamVersion $version, ?Exam $exam = null): bool
    {
        if (!$version->review_after_close) {
            return true;
        }

        if ($exam && $exam->status === 'cancelled') {
            return true;
        }

        return $version->ends_at->lte(now());
    }

    // Creates the attempt: the question order and every option order are fixed here, once.
    public static function begin(Exam $exam, ExamVersion $version, User $student): ExamAttempt
    {
        $questions = ExamQuestion::where('exam_version_id', $version->id)->orderBy('position')->get(['id', 'group_key']);

        // contextual groups travel as one unit, so a context never loses its questions
        $units = [];

        foreach ($questions as $question) {
            $key = $question->group_key ? 'g' . $question->group_key : 'q' . $question->id;
            $units[$key][] = $question->id;
        }

        $units = array_values($units);

        if ($version->shuffle_questions) {
            shuffle($units);
        }

        $order = array_merge(...$units);

        $orders = [];

        foreach ($questions as $question) {
            $orders[$question->id] = $version->shuffle_options ? OptionOrder::permutation() : 'ABCD';
        }

        $now = now();
        $deadline = $now->copy()->addMinutes($version->duration_minutes);

        if ($deadline->gt($version->ends_at)) {
            $deadline = $version->ends_at->copy();
        }

        return ExamAttempt::create([
            'exam_id'         => $exam->id,
            'exam_version_id' => $version->id,
            'user_id'         => $student->id,
            'status'          => 'in_progress',
            'started_at'      => $now,
            'deadline_at'     => $deadline,
            'question_order'  => $order,
            'option_orders'   => $orders,
            'ip'              => request()->ip(),
            'user_agent'      => mb_substr((string) request()->userAgent(), 0, 255),
        ]);
    }

    // A letter as the student saw it (A to D by position) and the original letter of the published question.
    public static function displayLetter(string $order, string $original): ?string
    {
        $i = strpos($order, $original);

        return $i === false ? null : ['A', 'B', 'C', 'D'][$i];
    }

    public static function originalLetter(string $order, string $display): ?string
    {
        $i = array_search($display, ['A', 'B', 'C', 'D'], true);

        return ($i === false || !isset($order[$i])) ? null : $order[$i];
    }

    // Closes the attempt and calculates the marks. Safe to call twice: only the first call does anything.
    public static function finalize(ExamAttempt $attempt, string $reason): ExamAttempt
    {
        $done = DB::transaction(function () use ($attempt, $reason) {
            $locked = ExamAttempt::whereKey($attempt->id)->lockForUpdate()->first();

            if (!$locked || $locked->status === 'submitted') {
                return $locked ?? $attempt;
            }

            $version = ExamVersion::findOrFail($locked->exam_version_id);
            $questions = ExamQuestion::where('exam_version_id', $locked->exam_version_id)->get(['id', 'correct_option', 'marks'])->keyBy('id');
            $answers = ExamAnswer::where('attempt_id', $locked->id)->get();

            $correct = 0;
            $wrong = 0;
            $score = 0.0;

            foreach ($answers as $answer) {
                $question = $questions->get($answer->exam_question_id);

                if (!$question) {
                    continue;
                }

                $isCorrect = $answer->selected_option === $question->correct_option;

                if ($isCorrect) {
                    $correct++;
                    $score += (float) $question->marks;
                } else {
                    $wrong++;

                    if ($version->negative_marking) {
                        $score -= (float) $version->negative_value;
                    }
                }

                if ($answer->is_correct !== $isCorrect) {
                    $answer->forceFill(['is_correct' => $isCorrect])->save();
                }
            }

            // a timed-out attempt is stamped with its deadline, not with the moment somebody noticed
            $submittedAt = $reason === 'timeout' ? $locked->deadline_at->copy() : now();

            if ($submittedAt->gt(now())) {
                $submittedAt = now();
            }

            $locked->forceFill([
                'status'           => 'submitted',
                'submitted_at'     => $submittedAt,
                'submit_reason'    => $reason,
                'score'            => round($score, 2),
                'auto_score'       => round($score, 2),
                'correct_count'    => $correct,
                'wrong_count'      => $wrong,
                'unanswered_count' => max(0, $questions->count() - $correct - $wrong),
            ])->save();

            return $locked;
        });

        if ($done->status === 'submitted' && $done->wasChanged('status')) {
            $student = User::withTrashed()->find($done->user_id);
            $exam = Exam::find($done->exam_id);
            \App\Support\Notify::resultReady($done, $exam);

            Activity::log(
                'exam.submitted',
                'Submitted "' . ($exam->title ?? 'examination') . '" (' . $reason . ').',
                $exam,
                ['reason' => $reason, 'score' => $done->score],
                $student
            );
        }

        return $done;
    }

    public static function finalizeIfDue(ExamAttempt $attempt): ExamAttempt
    {
        if ($attempt->status === 'in_progress' && now()->getTimestamp() >= $attempt->deadline_at->getTimestamp()) {
            return self::finalize($attempt, 'timeout');
        }

        return $attempt;
    }

    // Closes every attempt whose time is over, or whose exam was cancelled.
    public static function finalizeOverdue(?int $userId = null): int
    {
        $count = 0;

        $due = ExamAttempt::where('status', 'in_progress')
            ->where('deadline_at', '<=', now())
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->get();

        foreach ($due as $attempt) {
            self::finalize($attempt, 'timeout');
            $count++;
        }

        $cancelled = ExamAttempt::where('status', 'in_progress')
            ->whereHas('exam', fn ($q) => $q->where('status', 'cancelled'))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->get();

        foreach ($cancelled as $attempt) {
            self::finalize($attempt, 'cancelled');
            $count++;
        }

        return $count;
    }
}