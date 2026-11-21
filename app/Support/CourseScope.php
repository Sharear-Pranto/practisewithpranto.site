<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

// Course limits for moderators. null = no limit (the Admin, or a moderator who is not limited to courses);
// otherwise the ids of the chapters that belong to the moderator's courses.
class CourseScope
{
    public static function chapterIds(?User $user): ?array
    {
        if (!$user || !$user->isStaff()) {
            return null;
        }

        $courseIds = $user->accessibleCourseIds();

        if ($courseIds === null) {
            return null;
        }

        return DB::table('course_chapter')
            ->whereIn('course_id', $courseIds)
            ->pluck('chapter_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public static function isLimited(?User $user): bool
    {
        return self::chapterIds($user) !== null;
    }

    public static function canUseChapter(?User $user, ?int $chapterId): bool
    {
        $ids = self::chapterIds($user);

        return $ids === null || ($chapterId !== null && in_array((int) $chapterId, $ids, true));
    }

    public static function limitChapters(?User $user, array $chapterIds): array
    {
        $ids = self::chapterIds($user);

        return $ids === null ? $chapterIds : array_values(array_intersect($chapterIds, $ids));
    }

    public static function filterQuestions(?User $user, Collection $questions): Collection
    {
        $ids = self::chapterIds($user);

        return $ids === null
            ? $questions
            : $questions->filter(fn ($q) => in_array((int) $q->chapter_id, $ids, true))->values();
    }
}