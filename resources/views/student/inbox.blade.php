@extends('layouts.student')
@section('title', 'Inbox')
@section('content')
    <div class="page-head">
        <div>
            <h1>Inbox</h1>
            <div class="muted">Your comments on questions, and the replies you received.</div>
        </div>
        <a class="btn" href="{{ route('student.questions') }}">Questions &amp; answers</a>
    </div>

    @if ($threads->isEmpty())
        <div class="card empty">You have not commented on any question yet. Use the <strong>Comment</strong> button on a question in Q&amp;A, or after you have answered a question in MCQ practice.</div>
    @else
        <div class="inbox-list" id="inbox-list">
            @foreach ($threads as $thread)
                @php
                    $q = $questions[$thread->question_id] ?? null;
                    $last = $thread->replies->last();
                    $unread = $thread->staff_last_reply_at && (!$thread->student_seen_at || $thread->student_seen_at->lt($thread->staff_last_reply_at));
                    $preview = $last ? (($last->author_role === 'staff' ? 'Teacher: ' : 'You: ') . $last->body) : ('You: ' . $thread->body);
                    $text = $q ? trim((string) ($q->question_text ?: $q->context)) : '';
                @endphp
                <div class="inbox-row">
                    <button type="button" class="inbox-item {{ $unread ? 'unread' : '' }}" data-thread="{{ $thread->id }}">
                        <div class="inbox-top">
                            @if ($q)<span class="badge badge-{{ $q->type }}">{{ strtoupper($q->type) }}</span>@endif
                            <span class="badge {{ $thread->status === 'answered' ? 'badge-sq' : 'st-keep' }}">{{ $thread->status === 'answered' ? 'Answered' : 'Waiting for a reply' }}</span>
                            <span class="muted small">Question ID {{ $thread->question_id }}</span>
                        </div>
                        <div class="inbox-q">{{ $q ? ($text !== '' ? $text : 'Question ' . $q->id) : 'This question was removed.' }}</div>
                        <div class="inbox-last">{{ $preview }}</div>
                        <div class="inbox-time">{{ $thread->last_activity_at ? $thread->last_activity_at->diffForHumans() : '' }}</div>
                    </button>
                    @if (!empty($links[$thread->question_id]))
                        <a class="inbox-link" href="{{ $links[$thread->question_id] }}">Open the question</a>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($threads->hasPages())
            <div class="pager">
                @if ($threads->onFirstPage())
                    <span class="btn btn-sm disabled">Previous</span>
                @else
                    <a class="btn btn-sm" href="{{ $threads->previousPageUrl() }}">Previous</a>
                @endif
                <span class="muted">Page {{ $threads->currentPage() }} of {{ $threads->lastPage() }}</span>
                @if ($threads->hasMorePages())
                    <a class="btn btn-sm" href="{{ $threads->nextPageUrl() }}">Next</a>
                @else
                    <span class="btn btn-sm disabled">Next</span>
                @endif
            </div>
        @endif
    @endif
@endsection