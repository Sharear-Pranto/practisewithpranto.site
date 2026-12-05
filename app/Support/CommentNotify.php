<?php

namespace App\Support;

use App\Models\QuestionComment;
use App\Models\User;
use Illuminate\Support\Str;

// Notifications about comments. A problem here never stops the comment itself.
class CommentNotify
{
    // The Admin and every active moderator who may manage comments (and, if limited to courses, may see this question).
    private static function staff(QuestionComment $comment): array
    {
        return User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_MODERATOR])
            ->where('status', 'active')
            ->get()
            ->filter(fn ($u) => $u->allows('comments.manage') && ($u->isAdmin() || CourseScope::canUseChapter($u, $comment->chapter_id)))
            ->pluck('id')
            ->all();
    }

    public static function posted(QuestionComment $comment, string $text, bool $isFollowUp): void
    {
        try {
            $comment->loadMissing('student');

            $name = ($comment->student->name ?? 'A student') . ' (ID ' . ($comment->student->student_id ?? '-') . ')';

            Notify::toMany(
                self::staff($comment),
                'comment',
                ($isFollowUp ? 'New message from ' : 'New comment from ') . $name,
                \App\Support\MathText::limit($text, 140),
                route('admin.comments.show', $comment->id, false)
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function replied(QuestionComment $comment, string $text): void
    {
        try {
            Notify::to($comment->user_id, 'comment', 'Reply to your comment', \App\Support\MathText::limit($text, 140), route('student.inbox', ['open' => $comment->id], false));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}