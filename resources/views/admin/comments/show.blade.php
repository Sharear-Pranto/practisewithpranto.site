@extends('layouts.app')
@section('title', 'Comment')
@section('content')
    @include('student._katex')

    @php
        $student = $comment->student;
        $hidden = $comment->status === 'hidden';
    @endphp

    <div class="page-head">
        <div>
            <h1>
                {{ $student->name ?? 'Student' }}
                <span class="badge">ID {{ $student->student_id ?? '-' }}</span>
                <span id="cm-status">@include('admin.comments._status')</span>
            </h1>
            <div class="muted">Question ID {{ $comment->question_id }} &middot; started {{ \App\Support\DateFmt::stamp($comment->created_at) }} &middot; from {{ $comment->source === 'practice' ? 'MCQ practice' : 'Q&A' }}</div>
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ route('admin.comments.index') }}">All comments</a>
            @can('students.manage')
                @if ($student && !$student->trashed())
                    <a class="btn" href="{{ route('admin.students.show', $student) }}">Student profile</a>
                @endif
            @endcan
            @if ($question)
                @can('questions.manage')
                    <a class="btn" href="{{ url('/questions/' . $question->id . '/edit') }}">Open the question</a>
                @endcan
            @endif
        </div>
    </div>

    <div class="card">
        <h2>The question</h2>
        @if (!$question)
            <p class="muted">This question was removed from the question bank.</p>
        @else
            <p class="qa-card-head" style="margin-bottom: 8px;">
                <span class="badge badge-{{ $question->type }}">{{ strtoupper($question->type) }}</span>
                <span class="badge diff-{{ $question->difficulty ?? 'medium' }}">{{ ucfirst($question->difficulty ?? 'medium') }}</span>
            </p>
            @if ($question->parent && $question->parent->context)
                <p class="mcq-context">{{ $question->parent->context }}</p>
            @endif
            @if ($question->context)
                <p class="mcq-context">{{ $question->context }}</p>
            @endif
            @if ($question->question_text)
                <p class="mcq-text">{{ $question->question_text }}</p>
            @endif
            @if ($question->type === 'mcq' && (int) $question->mcq_kind !== 3)
                @include('shared.mcq-options', ['options' => ['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d], 'correct' => $question->correct_option])
            @endif
        @endif
    </div>

    <div class="card">
        <h2>The conversation</h2>
        <div class="cm-thread" id="cm-thread" data-feed="{{ route('admin.comments.thread_feed', $comment->id) }}" data-rev="{{ $rev }}" data-hidden="{{ $hidden ? 1 : 0 }}">
            @include('admin.comments._thread')
        </div>

        @unless ($hidden)
            <form method="POST" action="{{ route('admin.comments.reply', $comment->id) }}" style="margin-top: 16px;">
                @csrf
                <div class="field">
                    <label for="body">Your reply (the student is notified at once)</label>
                    <textarea id="body" name="body" rows="4" maxlength="2000" required>{{ old('body') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send reply</button>
            </form>
        @else
            <p class="muted" style="margin-top: 16px;">This conversation is hidden from the student. Show it again to reply.</p>
        @endunless
    </div>

    <div class="card">
        <h2>Moderation</h2>
        <div class="row-actions">
            <form method="POST" action="{{ route('admin.comments.hide', $comment->id) }}">
                @csrf
                <button type="submit" class="btn">{{ $hidden ? 'Show to the student again' : 'Hide from the student' }}</button>
            </form>
            @if (auth()->user()->isAdmin())
                <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}" onsubmit="return confirm('Delete this conversation for good?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete the conversation</button>
                </form>
            @endif
        </div>
        <p class="muted small">Hiding removes the conversation from the student's inbox without deleting it. Only the Admin can delete.</p>
    </div>

    @push('scripts')
        <script defer src="{{ asset('js/comments-admin.js') }}?v={{ file_exists(public_path('js/comments-admin.js')) ? filemtime(public_path('js/comments-admin.js')) : 0 }}"></script>
    @endpush
@endsection