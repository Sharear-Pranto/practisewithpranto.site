<?php

namespace App\Support;

use App\Models\QuestionComment;
use App\Models\User;

// How many of a student's conversations have a teacher's reply they have not seen yet.
class Inbox
{
    private static array $cache = [];

    public static function unread(?User $user = null): int
    {
        $user ??= auth()->user();

        if (!$user || !$user->isStudent()) {
            return 0;
        }

        return self::$cache[$user->id] ??= QuestionComment::where('user_id', $user->id)
            ->where('status', '!=', 'hidden')
            ->whereNotNull('staff_last_reply_at')
            ->where(function ($q) {
                $q->whereNull('student_seen_at')->orWhereColumn('student_seen_at', '<', 'staff_last_reply_at');
            })
            ->count();
    }
}