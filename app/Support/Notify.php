<?php

namespace App\Support;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamVersion;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;

// Creates the in-app notifications. A problem here never stops the action that caused it.
class Notify
{
    private static array $unread = [];

    public static function to($user, string $type, string $title, ?string $body = null, ?string $url = null): void
    {
        self::toMany([$user instanceof User ? $user->id : (int) $user], $type, $title, $body, $url);
    }

    public static function toMany(iterable $userIds, string $type, string $title, ?string $body = null, ?string $url = null): void
    {
        try {
            $now = now()->toDateTimeString();
            $rows = [];

            foreach ($userIds as $id) {
                if (!$id) {
                    continue;
                }

                $rows[] = [
                    'user_id'    => (int) $id,
                    'type'       => $type,
                    'title'      => mb_substr($title, 0, 200),
                    'body'       => $body,
                    'url'        => $url,
                    'read_at'    => null,
                    'created_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 500) as $chunk) {
                UserNotification::insert($chunk);
            }

            self::$unread = [];
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function unread(?User $user = null): int
    {
        $user ??= auth()->user();

        if (!$user) {
            return 0;
        }

        return self::$unread[$user->id] ??= UserNotification::where('user_id', $user->id)->whereNull('read_at')->count();
    }

    public static function forget(): void
    {
        self::$unread = [];
    }

    private static function num($value): string
    {
        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.') ?: '0';
    }

    private static function adminId(): ?int
    {
        return User::where('role', User::ROLE_ADMIN)->value('id');
    }

    // the active students enrolled in a course
    private static function studentIds(int $courseId): array
    {
        return DB::table('course_student')
            ->join('users', 'users.id', '=', 'course_student.user_id')
            ->where('course_student.course_id', $courseId)
            ->where('users.role', User::ROLE_STUDENT)
            ->where('users.status', 'active')
            ->whereNull('users.deleted_at')
            ->pluck('users.id')
            ->all();
    }

    public static function examPublished(Exam $exam, ExamVersion $version, ?User $actor): void
    {
        try {
            self::toMany(
                self::studentIds((int) $exam->course_id),
                'exam',
                ($version->version > 1 ? 'Examination updated: ' : 'New examination: ') . $version->title,
                'Opens ' . DateFmt::stamp($version->starts_at) . ' and closes ' . DateFmt::stamp($version->ends_at) . '. Duration: ' . $version->duration_minutes . ' minutes.',
                route('student.exams.show', $exam, false)
            );

            if ($actor && !$actor->isAdmin()) {
                self::to(self::adminId(), 'exam', 'Examination published by ' . ($actor->name ?: $actor->email), $version->title . ' (version ' . $version->version . ')', route('admin.exams.show', $exam, false));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function examCancelled(Exam $exam): void
    {
        try {
            if (!$exam->published_version_id) {
                return;
            }

            self::toMany(
                self::studentIds((int) $exam->course_id),
                'exam',
                'Examination cancelled: ' . $exam->title,
                'This examination was cancelled. If you had started it, your answers so far were submitted.',
                route('student.exams', [], false)
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function resultReady(ExamAttempt $attempt, ?Exam $exam): void
    {
        try {
            $version = ExamVersion::find($attempt->exam_version_id);
            $title = $version->title ?? ($exam->title ?? 'Examination');
            $total = $version ? self::num($version->total_marks) : '?';

            if ($attempt->submit_reason === 'cancelled') {
                self::to($attempt->user_id, 'result', 'Examination closed: ' . $title, 'The examination was cancelled. Your answers so far were submitted: ' . self::num($attempt->score) . ' / ' . $total . '.', $exam ? route('student.exams.review', $exam, false) : null);

                return;
            }

            $open = !$version || \App\Services\ExamAttempts::reviewOpen($version, $exam);

            self::to(
                $attempt->user_id,
                'result',
                'Result ready: ' . $title,
                'You scored ' . self::num($attempt->score) . ' / ' . $total . ($open ? '. You can review your answers.' : '. You can review your answers after the examination closes on ' . DateFmt::stamp($version->ends_at) . '.'),
                $exam ? route($open ? 'student.exams.review' : 'student.exams.submitted', $exam, false) : null
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function marksAdjusted(ExamAttempt $attempt, float $new, User $actor): void
    {
        try {
            $attempt->loadMissing(['exam', 'student', 'version']);

            $title = $attempt->version->title ?? $attempt->exam->title;
            $total = self::num($attempt->version->total_marks);

            self::to($attempt->user_id, 'result', 'Your marks were reviewed: ' . $title, 'An administrator changed your marks to ' . self::num($new) . ' / ' . $total . '.', route('student.exams.review', $attempt->exam, false));

            if (!$actor->isAdmin()) {
                self::to(
                    self::adminId(),
                    'result',
                    'Marks adjusted by ' . ($actor->name ?: $actor->email),
                    ($attempt->student->name ?? 'A student') . ' (ID ' . ($attempt->student->student_id ?? '-') . ') in "' . $title . '": new marks ' . self::num($new) . ' / ' . $total . '.',
                    route('admin.results.show', $attempt, false)
                );
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}