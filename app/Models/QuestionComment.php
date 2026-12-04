<?php

namespace App\Models;

use App\Support\CourseScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// A student's conversation about one question: the first message here, the following ones in comment_replies.
class QuestionComment extends Model
{
    protected $fillable = [
        'user_id', 'question_id', 'chapter_id', 'source', 'body', 'client_key', 'status',
        'edited_at', 'last_activity_at', 'staff_last_reply_at', 'student_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'edited_at'           => 'datetime',
            'last_activity_at'    => 'datetime',
            'staff_last_reply_at' => 'datetime',
            'student_seen_at'     => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function replies(): HasMany
    {
        return $this->hasMany(CommentReply::class, 'comment_id')->orderBy('id');
    }

    // Only the conversations about questions this person may work with (moderators limited to courses).
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        $ids = CourseScope::chapterIds($user);

        return $ids === null ? $query : $query->whereIn('chapter_id', $ids ?: [0]);
    }
}