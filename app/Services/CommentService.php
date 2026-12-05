<?php

namespace App\Services;

use App\Models\CommentReply;
use App\Models\PracticeAnswer;
use App\Models\Question;
use App\Models\QuestionComment;
use App\Models\User;
use App\Support\AppSettings;
use App\Support\DateFmt;
use App\Support\StudentScope;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// The conversation of a student with the teachers about one question.
class CommentService
{
    public const MAX = 1000;

    // How long (minutes) a student may change or delete their own message. 0 = never.
    public function editMinutes(): int
    {
        $value = AppSettings::get('comment_edit_minutes');

        return ($value === null || $value === '') ? 15 : max(0, (int) $value);
    }

    // The question the student may comment on, or null. The course must be open to the student, and a
    // comment from practice needs an answered question.
    public function questionFor(User $student, int $questionId, string $source): ?Question
    {
        $question = Question::find($questionId);

        if (!$question) {
            return null;
        }

        $allowed = StudentScope::chapterIds($student);
        $inCourse = in_array((int) $question->chapter_id, $allowed, true);

        if (!$inCourse && $question->type === 'mcq' && (int) $question->mcq_kind === 3) {
            $inCourse = $question->linked()->whereIn('chapter_id', $allowed ?: [0])->exists();
        }

        if (!$inCourse) {
            return null;
        }

        if ($source === 'practice' && !PracticeAnswer::where('user_id', $student->id)->where('question_id', $question->id)->exists()) {
            return null;
        }

        return $question;
    }

    public function snippet(?Question $question): string
    {
        if (!$question) {
            return '';
        }

        return \App\Support\MathText::limit((string) ($question->question_text ?: $question->context), 200);
    }

    public function findThread(User $student, int $questionId): ?QuestionComment
    {
        return QuestionComment::where('user_id', $student->id)
            ->where('question_id', $questionId)
            ->where('status', '!=', 'hidden')
            ->first();
    }

    // ['thread', 'new' | 'reply' | 'duplicate']. A message sent twice with the same key is stored once.
    public function post(User $student, Question $question, string $source, string $body, ?string $key): array
    {
        $body = trim($body);
        $key = $key ? mb_substr($key, 0, 64) : null;

        try {
            return DB::transaction(function () use ($student, $question, $source, $body, $key) {
                if ($key) {
                    $same = QuestionComment::where('user_id', $student->id)->where('client_key', $key)->first();

                    if ($same) {
                        return [$same, 'duplicate'];
                    }

                    $sameReply = CommentReply::where('user_id', $student->id)->where('client_key', $key)->first();

                    if ($sameReply) {
                        return [QuestionComment::findOrFail($sameReply->comment_id), 'duplicate'];
                    }
                }

                $thread = QuestionComment::where('user_id', $student->id)
                    ->where('question_id', $question->id)
                    ->where('status', '!=', 'hidden')
                    ->lockForUpdate()
                    ->first();

                if ($thread) {
                    CommentReply::create([
                        'comment_id'  => $thread->id,
                        'user_id'     => $student->id,
                        'author_role' => 'student',
                        'body'        => $body,
                        'client_key'  => $key,
                        'created_at'  => now(),
                    ]);

                    // a follow-up waits for a teacher again
                    $thread->forceFill(['status' => 'open', 'last_activity_at' => now()])->save();

                    return [$thread, 'reply'];
                }

                $thread = QuestionComment::create([
                    'user_id'          => $student->id,
                    'question_id'      => $question->id,
                    'chapter_id'       => $question->chapter_id,
                    'source'           => in_array($source, ['qa', 'practice'], true) ? $source : 'qa',
                    'body'             => $body,
                    'client_key'       => $key,
                    'status'           => 'open',
                    'last_activity_at' => now(),
                ]);

                return [$thread, 'new'];
            });
        } catch (QueryException $e) {
            // the same key arrived twice at the same moment: the first one won
            $same = $key ? QuestionComment::where('user_id', $student->id)->where('client_key', $key)->first() : null;
            $sameReply = (!$same && $key) ? CommentReply::where('user_id', $student->id)->where('client_key', $key)->first() : null;

            if ($same) {
                return [$same, 'duplicate'];
            }

            if ($sameReply) {
                return [QuestionComment::findOrFail($sameReply->comment_id), 'duplicate'];
            }

            throw $e;
        }
    }

    public function staffReply(User $staff, QuestionComment $comment, string $body): CommentReply
    {
        return DB::transaction(function () use ($staff, $comment, $body) {
            $reply = CommentReply::create([
                'comment_id'  => $comment->id,
                'user_id'     => $staff->id,
                'author_role' => 'staff',
                'body'        => trim($body),
                'created_at'  => now(),
            ]);

            $comment->forceFill([
                'status'              => 'answered',
                'staff_last_reply_at' => now(),
                'last_activity_at'    => now(),
            ])->save();

            return $reply;
        });
    }

    private function seconds(?\Illuminate\Support\Carbon $created, string $who): int
    {
        $minutes = $this->editMinutes();

        if ($who !== 'student' || $minutes <= 0 || !$created) {
            return 0;
        }

        return max(0, $minutes * 60 - (now()->getTimestamp() - $created->getTimestamp()));
    }

    private function message(string $key, string $who, string $body, $created, $edited, bool $deletable): array
    {
        $left = $this->seconds($created, $who);

        return [
            'key'        => $key,
            'who'        => $who,
            'body'       => $body,
            'ago'        => $created ? $created->diffForHumans() : '',
            'time'       => $created ? DateFmt::stamp($created) : '',
            'edited'     => $edited !== null,
            'edit_left'  => $left,
            'can_delete' => $left > 0 && $deletable,
        ];
    }

    // A short fingerprint of a conversation: it changes when a message is added, changed or deleted, or when the
    // status changes. A page that already has this version is told "unchanged" instead of getting everything again.
    public function rev(?QuestionComment $comment): string
    {
        if (!$comment) {
            return '0';
        }

        $stats = CommentReply::where('comment_id', $comment->id)
            ->selectRaw('COUNT(*) AS n, COALESCE(MAX(id), 0) AS last_id, COALESCE(MAX(edited_at), 0) AS edited')
            ->first();

        return md5(implode('|', [
            $comment->id,
            $comment->status,
            $comment->updated_at ? $comment->updated_at->getTimestamp() : 0,
            $comment->last_activity_at ? $comment->last_activity_at->getTimestamp() : 0,
            $stats->n,
            $stats->last_id,
            $stats->edited,
        ]));
    }

    // The conversation as the student's window shows it.
    public function payload(?QuestionComment $comment): ?array
    {
        if (!$comment) {
            return null;
        }

        $replies = CommentReply::where('comment_id', $comment->id)->orderBy('id')->get();

        $messages = [$this->message('c' . $comment->id, 'student', $comment->body, $comment->created_at, $comment->edited_at, $replies->isEmpty())];

        foreach ($replies as $reply) {
            $messages[] = $this->message('r' . $reply->id, $reply->author_role === 'staff' ? 'staff' : 'student', $reply->body, $reply->created_at, $reply->edited_at, true);
        }

        return ['id' => $comment->id, 'status' => $comment->status, 'messages' => $messages];
    }

    public function response(User $student, ?QuestionComment $comment, ?Question $question, int $questionId, bool $canPost = true, ?string $reason = null): array
    {
        return [
            'thread'    => $this->payload($comment),
            'question'  => ['id' => $questionId, 'text' => $this->snippet($question)],
            'can_post'  => $canPost,
            'reason'    => $reason,
            'edit_min'  => $this->editMinutes(),
            'rev'       => $this->rev($comment),
        ];
    }

    // The student has now seen the teachers' replies.
    public function markSeen(QuestionComment $comment): void
    {
        if ($comment->staff_last_reply_at && (!$comment->student_seen_at || $comment->student_seen_at->lt($comment->staff_last_reply_at))) {
            $comment->forceFill(['student_seen_at' => now()])->save();
        }
    }

    // c12 = the first message of conversation 12, r5 = reply 5. Only the student's own messages.
    public function locate(User $student, string $key): array
    {
        if (preg_match('/^c(\d+)$/', $key, $m)) {
            return [QuestionComment::where('user_id', $student->id)->whereKey((int) $m[1])->first(), 'c'];
        }

        if (preg_match('/^r(\d+)$/', $key, $m)) {
            return [CommentReply::where('user_id', $student->id)->where('author_role', 'student')->whereKey((int) $m[1])->first(), 'r'];
        }

        return [null, ''];
    }

    public function withinWindow($created): bool
    {
        $minutes = $this->editMinutes();

        return $minutes > 0 && $created && (now()->getTimestamp() - $created->getTimestamp()) <= $minutes * 60;
    }

    public function edit(User $student, string $key, string $body): QuestionComment
    {
        [$message, $type] = $this->locate($student, $key);

        abort_unless($message, 404, 'That message could not be found.');

        if (!$this->withinWindow($message->created_at)) {
            throw ValidationException::withMessages(['body' => 'The time to change this message is over.']);
        }

        $message->forceFill(['body' => trim($body), 'edited_at' => now()])->save();

        $comment = $type === 'c' ? $message : QuestionComment::findOrFail($message->comment_id);
        $comment->forceFill(['last_activity_at' => now()])->save();

        return $comment;
    }

    // The conversation after the deletion, or null when it disappeared with its only message.
    public function delete(User $student, string $key): ?QuestionComment
    {
        [$message, $type] = $this->locate($student, $key);

        abort_unless($message, 404, 'That message could not be found.');

        if (!$this->withinWindow($message->created_at)) {
            throw ValidationException::withMessages(['body' => 'The time to change this message is over.']);
        }

        if ($type === 'r') {
            $comment = QuestionComment::findOrFail($message->comment_id);
            $message->delete();

            return $comment;
        }

        if (CommentReply::where('comment_id', $message->id)->exists()) {
            throw ValidationException::withMessages(['body' => 'This comment has replies, so it can only be edited.']);
        }

        $message->delete();

        return null;
    }
}