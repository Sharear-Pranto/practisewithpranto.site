<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommentReply;
use App\Models\Question;
use App\Models\QuestionComment;
use App\Models\User;
use App\Services\CommentService;
use App\Support\Activity;
use App\Support\AppSettings;
use App\Support\CommentNotify;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(private CommentService $comments)
    {
    }

    private function day(?string $value, bool $end): ?Carbon
    {
        if (!$value || strtotime($value) === false) {
            return null;
        }

        $date = Carbon::parse($value, config('display.timezone', 'Asia/Dhaka'));

        return ($end ? $date->endOfDay() : $date->startOfDay())->utc();
    }

    private function find(Request $request, int $id): QuestionComment
    {
        return QuestionComment::visibleTo($request->user())->with('student')->findOrFail($id);
    }

    // The list for the current filters: [comments, status, counts]. The page and the live update use the same one.
    private function listing(Request $request): array
    {
        $actor = $request->user();
        $status = in_array($request->query('status'), ['waiting', 'answered', 'hidden', 'all'], true) ? $request->query('status') : 'waiting';

        $query = QuestionComment::visibleTo($actor)->with('student')->withCount('replies');

        if ($status === 'waiting') {
            $query->where('status', 'open');
        } elseif ($status === 'answered') {
            $query->where('status', 'answered');
        } elseif ($status === 'hidden') {
            $query->where('status', 'hidden');
        } else {
            $query->where('status', '!=', 'hidden');
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $like = '%' . $term . '%';

            $query->where(function ($w) use ($term, $like) {
                $w->where('body', 'like', $like)
                    ->orWhereHas('replies', fn ($r) => $r->where('body', 'like', $like))
                    ->orWhereHas('student', fn ($s) => $s->where('name', 'like', $like)->orWhere('student_id', 'like', $like));

                if (ctype_digit($term)) {
                    $w->orWhere('question_id', (int) $term);
                }
            });
        }

        if ($from = $this->day($request->query('from'), false)) {
            $query->where('last_activity_at', '>=', $from);
        }

        if ($to = $this->day($request->query('to'), true)) {
            $query->where('last_activity_at', '<=', $to);
        }

        $counts = [
            'waiting'  => QuestionComment::visibleTo($actor)->where('status', 'open')->count(),
            'answered' => QuestionComment::visibleTo($actor)->where('status', 'answered')->count(),
            'hidden'   => QuestionComment::visibleTo($actor)->where('status', 'hidden')->count(),
        ];

        $comments = $query->orderByDesc('last_activity_at')->orderByDesc('id')->paginate(25)->withQueryString();

        return [$comments, $status, $counts];
    }

    private function listRev($comments, array $counts): string
    {
        $rows = $comments->getCollection()->map(fn ($c) => [
            $c->id,
            $c->status,
            $c->updated_at ? $c->updated_at->getTimestamp() : 0,
            $c->replies_count,
        ])->all();

        return md5(json_encode([$rows, $counts, $comments->currentPage()]));
    }

    public function index(Request $request)
    {
        [$comments, $status, $counts] = $this->listing($request);

        return view('admin.comments.index', [
            'comments'    => $comments,
            'status'      => $status,
            'counts'      => $counts,
            'editMinutes' => $this->comments->editMinutes(),
            'rev'         => $this->listRev($comments, $counts),
        ]);
    }

    // What the open list asks every few seconds: the rows as HTML, or "unchanged".
    public function feed(Request $request)
    {
        [$comments, , $counts] = $this->listing($request);
        $rev = $this->listRev($comments, $counts);

        if ($request->query('rev') !== null && (string) $request->query('rev') === $rev) {
            return response()->json(['unchanged' => true]);
        }

        return response()->json([
            'rev'    => $rev,
            'counts' => $counts,
            'rows'   => view('admin.comments._rows', ['comments' => $comments])->render(),
        ]);
    }

    private function threadData(Request $request, int $id): array
    {
        $comment = $this->find($request, $id);
        $replies = CommentReply::where('comment_id', $comment->id)->orderBy('id')->get();
        $staff = User::withTrashed()
            ->whereIn('id', $replies->where('author_role', 'staff')->pluck('user_id')->all() ?: [0])
            ->pluck('name', 'id');

        return compact('comment', 'replies', 'staff');
    }

    public function show(Request $request, int $comment)
    {
        $data = $this->threadData($request, $comment);

        return view('admin.comments.show', $data + [
            'question' => Question::with('parent')->find($data['comment']->question_id),
            'rev'      => $this->comments->rev($data['comment']),
        ]);
    }

    // What the open conversation asks every few seconds: the messages and the status as HTML, or "unchanged".
    public function threadFeed(Request $request, int $comment)
    {
        $data = $this->threadData($request, $comment);
        $rev = $this->comments->rev($data['comment']);

        if ($request->query('rev') !== null && (string) $request->query('rev') === $rev) {
            return response()->json(['unchanged' => true]);
        }

        return response()->json([
            'rev'    => $rev,
            'hidden' => $data['comment']->status === 'hidden',
            'status' => view('admin.comments._status', ['comment' => $data['comment']])->render(),
            'thread' => view('admin.comments._thread', $data)->render(),
        ]);
    }

    public function reply(Request $request, int $comment)
    {
        $comment = $this->find($request, $comment);

        abort_if($comment->status === 'hidden', 403, 'This conversation is hidden. Show it again before replying.');

        $data = $request->validate(
            ['body' => ['required', 'string', 'max:2000']],
            ['body.required' => 'Please write your reply first.']
        );

        $this->comments->staffReply($request->user(), $comment, $data['body']);
        CommentNotify::replied($comment, $data['body']);

        Activity::log('comment.replied', 'Replied to the comment of student ' . ($comment->student->student_id ?? '-') . ' on question ' . $comment->question_id . '.', null, ['comment' => $comment->id]);

        return redirect()->route('admin.comments.show', $comment->id)->with('success', 'Your reply was sent. The student was notified.');
    }

    public function hide(Request $request, int $comment)
    {
        $comment = $this->find($request, $comment);

        if ($comment->status === 'hidden') {
            $comment->forceFill(['status' => $comment->staff_last_reply_at ? 'answered' : 'open'])->save();
            $message = 'The conversation is visible to the student again.';
        } else {
            $comment->forceFill(['status' => 'hidden'])->save();
            $message = 'The conversation is hidden. The student no longer sees it.';
        }

        Activity::log('comment.visibility', $message . ' (comment ' . $comment->id . ')', null, ['comment' => $comment->id]);

        return back()->with('success', $message);
    }

    public function destroy(Request $request, int $comment)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only the Admin can delete a conversation.');

        $comment = $this->find($request, $comment);
        $id = $comment->id;

        $comment->delete();

        Activity::log('comment.deleted', 'Deleted the conversation ' . $id . '.', null, ['comment' => $id]);

        return redirect()->route('admin.comments.index')->with('success', 'The conversation was deleted.');
    }

    public function settings(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only the Admin can change this.');

        $data = $request->validate(
            ['edit_minutes' => ['required', 'integer', 'min:0', 'max:1440']],
            ['edit_minutes.required' => 'Enter the number of minutes (0 means students cannot change their comments).']
        );

        AppSettings::set('comment_edit_minutes', (string) $data['edit_minutes']);

        Activity::log('comment.settings', 'Students can change their comments for ' . $data['edit_minutes'] . ' minute(s).');

        return back()->with('success', 'Saved.');
    }
}