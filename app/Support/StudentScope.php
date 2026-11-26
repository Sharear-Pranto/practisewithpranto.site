<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

// What a student is allowed to see: the chapters of the active courses they are enrolled in.
class StudentScope
{
    public static function courses(User $student)
    {
        return $student->enrolledCourses()->where('courses.is_active', true)->openNow()->orderBy('courses.title');
    }

    // Chapter ids of all the student's courses, or of one of them.
    public static function chapterIds(User $student, ?int $courseId = null): array
    {
        $courseIds = self::courses($student)->pluck('courses.id')->map(fn ($id) => (int) $id)->all();

        if ($courseId !== null) {
            $courseIds = in_array($courseId, $courseIds, true) ? [$courseId] : [];
        }

        if (!$courseIds) {
            return [];
        }

        return DB::table('course_chapter')
            ->whereIn('course_id', $courseIds)
            ->pluck('chapter_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }
}