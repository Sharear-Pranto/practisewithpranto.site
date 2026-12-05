<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CommentReply;
use App\Models\Question;
use App\Models\QuestionComment;
use App\Services\CommentService;
use App\Support\CommentNotify;
use App\Support\StudentScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function __construct(private CommentService $comments)
    {
    }

    // ------------------------------------------------------------ inbox

    private function inboxData($student): array
    {
        $threads = QuestionComment::with('replies')
            ->where('user_id', $student->id)
            ->where('status', '!=', 'hidden')
            ->orderByDesc('last_activity_at')
            ->orderByDesc('id')
            ->paginate(20);

        $questions = Question::whereIn('id', $threads->pluck('question_id')->all() ?: [0])
            ->get(['id', 'type', 'question_text', 'context', 'parent_id', 'chapter_id'])
            ->keyBy('id');

        return [
            'threads'   => $threads,
            'questions' => $questions,
            'links'     => $this->links($student, $questions),
        ];
    }

    // A short fingerprint of the inbox: it changes when a conversation is added, hidden, replied to,
    // changed, deleted or read. The page asks with the fingerprint it has and only gets the list when it differs.
    private function inboxRev($student, Request $request): string
    {
        $threads = QuestionComment::where('user_id', $student->id)
            ->where('status', '!=', 'hidden')
            ->selectRaw('COUNT(*) AS n, COALESCE(MAX(updated_at), 0) AS u, COALESCE(MAX(last_activity_at), 0) AS a, COALESCE(SUM(CASE WHEN staff_last_reply_at IS NOT NULL AND (student_seen_at IS NULL OR student_seen_at < staff_last_reply_at) THEN 1 ELSE 0 END), 0) AS unread')
            ->first();

        $replies = CommentReply::whereIn('comment_id', QuestionComment::where('user_id', $student->id)->select('id'))
            ->selectRaw('COUNT(*) AS n, COALESCE(MAX(id), 0) AS m, COALESCE(MAX(edited_at), 0) AS e')
            ->first();

        return md5(implode('|', [
            $threads->n, $threads->u, $threads->a, $threads->unread,
            $replies->n, $replies->m, $replies->e,
            (int) $request->query('page', 1),
        ]));
    }

    public function inbox(Request $request)
    {
        $student = $request->user();

        return view('student.inbox', $this->inboxData($student) + ['rev' => $this->inboxRev($student, $request)]);
    }

    // The list as HTML for the page to swap in, or "unchanged".
    public function inboxFeed(Request $request)
    {
        $student = $request->user();
        $rev = $this->inboxRev($student, $request);

        if ($request->query('rev') !== null && (string) $request->query('rev') === $rev) {
            return response()->json(['unchanged' => true, 'rev' => $rev]);
        }

        return response()->json([
            'rev'  => $rev,
            'html' => view('student._inbox-items', $this->inboxData($student))->render(),
        ]);
    }

    // question id => the address of that question in Q&A (null when its course is not open to the student)
    private function links($student, $questions): array
    {
        $openCourses = StudentScope::courses($student)->pluck('courses.id')->map(fn ($id) => (int) $id)->all();
        $chapters = $questions->pluck('chapter_id')->filter()->unique()->values()->all();

        $courseOf = DB::table('course_chapter')
            ->whereIn('chapter_id', $chapters ?: [0])
            ->whereIn('course_id', $openCourses ?: [0])
            ->get()
            ->groupBy('chapter_id')
            ->map(fn ($rows) => (int) $rows->first()->course_id);

        $links = [];

        foreach ($questions as $question) {
            $course = $courseOf->get($question->chapter_id);

            $links[$question->id] = $course
                ? route('student.questions', ['course_id' => $course, 'chapter' => 'c:' . $question->chapter_id]) . '#q-' . ($question->parent_id ?: $question->id)
                : null;
        }

        return $links;
    }

    // ------------------------------------------------------------ the window

    // The conversation. With ?rev=... the page says which version it has, and an unchanged conversation is
    // answered with "unchanged" (this is what the open window asks every few seconds).
    public function thread(Request $request)
    {
        $student = $request->user();
        $known = $request->query('rev');

        // an existing conversation (from the inbox or from a notification)
        if ($request->filled('id')) {
            $comment = QuestionComment::where('user_id', $student->id)
                ->where('status', '!=', 'hidden')
                ->find((int) $request->query('id'));

            abort_unless($comment, 404, 'That conversation could not be found.');

            $this->comments->markSeen($comment);

            $rev = $this->comments->rev($comment);

            if ($known !== null && (string) $known === $rev) {
                return response()->json(['unchanged' => true, 'rev' => $rev]);
            }

            $question = Question::find($comment->question_id);
            $canPost = $question && $this->comments->questionFor($student, $comment->question_id, $comment->source);

            return response()->json($this->comments->response(
                $student,
                $comment,
                $question,
                $comment->question_id,
                (bool) $canPost,
                $canPost ? null : ($question ? 'This course is no longer available to you, so you cannot add to this conversation.' : 'This question was removed.')
            ));
        }

        $data = $request->validate([
            'question' => ['required', 'integer'],
            'source'   => ['nullable', Rule::in(['qa', 'practice'])],
        ]);

        $source = $data['source'] ?? 'qa';
        $question = $this->comments->questionFor($student, (int) $data['question'], $source);

        abort_unless($question, 403, $source === 'practice'
            ? 'You can comment on a question after you have answered it in practice.'
            : 'You cannot comment on this question right now.');

        $comment = $this->comments->findThread($student, $question->id);

        if ($comment) {
            $this->comments->markSeen($comment);
        }

        $rev = $this->comments->rev($comment);

        if ($known !== null && (string) $known === $rev) {
            return response()->json(['unchanged' => true, 'rev' => $rev]);
        }

        return response()->json($this->comments->response($student, $comment, $question, $question->id));
    }

    public function store(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'question' => ['nullable', 'integer'],
            'thread'   => ['nullable', 'integer'],
            'source'   => ['nullable', Rule::in(['qa', 'practice'])],
            'body'     => ['required', 'string', 'max:' . CommentService::MAX],
        ], [
            'body.required' => 'Please write something first.',
            'body.max'      => 'Please keep it under ' . CommentService::MAX . ' characters.',
        ]);

        $questionId = (int) ($data['question'] ?? 0);
        $source = $data['source'] ?? 'qa';

        if (!empty($data['thread'])) {
            $existing = QuestionComment::where('user_id', $student->id)->where('status', '!=', 'hidden')->find((int) $data['thread']);

            abort_unless($existing, 404, 'That conversation could not be found.');

            $questionId = (int) $existing->question_id;
            $source = $existing->source;
        }

        abort_unless($questionId > 0, 422, 'Choose a question first.');

        $question = $this->comments->questionFor($student, $questionId, $source);

        abort_unless($question, 403, 'You cannot add comments to this question right now.');

        [$comment, $kind] = $this->comments->post($student, $question, $source, $data['body'], $request->header('X-Idempotency-Key'));

        if ($kind !== 'duplicate') {
            CommentNotify::posted($comment, $data['body'], $kind === 'reply');
        }

        return response()->json($this->comments->response($student, $comment, $question, $question->id));
    }

    public function edit(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'key'  => ['required', 'string', 'max:20'],
            'body' => ['required', 'string', 'max:' . CommentService::MAX],
        ], ['body.required' => 'The comment cannot be empty.']);

        $comment = $this->comments->edit($student, $data['key'], $data['body']);
        $question = Question::find($comment->question_id);

        return response()->json($this->comments->response($student, $comment, $question, $comment->question_id));
    }

    public function delete(Request $request)
    {
        $student = $request->user();
        $data = $request->validate(['key' => ['required', 'string', 'max:20']]);

        [$message] = $this->comments->locate($student, $data['key']);
        $questionId = $message ? (isset($message->question_id) ? (int) $message->question_id : (int) QuestionComment::whereKey($message->comment_id)->value('question_id')) : 0;

        $comment = $this->comments->delete($student, $data['key']);
        $question = Question::find($questionId);

        return response()->json($this->comments->response($student, $comment, $question, $questionId));
    }
}