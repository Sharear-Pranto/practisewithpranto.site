@extends('layouts.app')
@section('title', 'Student comments')
@section('content')
    <div class="page-head">
        <div>
            <h1>Student comments</h1>
            <div class="muted">What students wrote about questions, and your replies.</div>
        </div>
    </div>

    <div class="row-actions" style="margin-bottom: 12px;">
        @foreach (['waiting' => 'Waiting for a reply (' . $counts['waiting'] . ')', 'answered' => 'Answered (' . $counts['answered'] . ')', 'hidden' => 'Hidden (' . $counts['hidden'] . ')', 'all' => 'All'] as $value => $label)
            <a class="btn btn-sm {{ $status === $value ? 'btn-primary' : '' }}" href="{{ route('admin.comments.index', array_merge(request()->except('page', 'status'), ['status' => $value])) }}">{{ $label }}</a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.comments.index') }}" class="card filters" style="grid-template-columns: 2fr 1fr 1fr auto;">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="field">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Student name, Student ID, Question ID or text">
        </div>
        <div class="field">
            <label for="from">From</label>
            <input type="date" id="from" name="from" value="{{ request('from') }}">
        </div>
        <div class="field">
            <label for="to">To</label>
            <input type="date" id="to" name="to" value="{{ request('to') }}">
        </div>
        <div class="row-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a class="btn" href="{{ route('admin.comments.index', ['status' => $status]) }}">Reset</a>
        </div>
    </form>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table stack">
                <thead><tr><th>Student ID</th><th>Student</th><th>Question ID</th><th>Commented</th><th>Comment</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($comments as $c)
                        <tr>
                            <td data-label="Student ID">
                                @can('students.manage')
                                    <a href="{{ route('admin.students.show', $c->user_id) }}"><strong>{{ $c->student->student_id ?? '-' }}</strong></a>
                                @else
                                    <strong>{{ $c->student->student_id ?? '-' }}</strong>
                                @endcan
                            </td>
                            <td data-label="Student">{{ $c->student->name ?? '-' }}</td>
                            <td data-label="Question ID">
                                @can('questions.manage')
                                    <a href="{{ url('/questions/' . $c->question_id . '/edit') }}">{{ $c->question_id }}</a>
                                @else
                                    {{ $c->question_id }}
                                @endcan
                            </td>
                            <td data-label="Commented">
                                {{ \App\Support\DateFmt::stamp($c->created_at) }}
                                @if ($c->replies_count)
                                    <div class="muted small">{{ $c->replies_count }} {{ $c->replies_count === 1 ? 'more message' : 'more messages' }}</div>
                                @endif
                            </td>
                            <td data-label="Comment" class="qctx">{{ \Illuminate\Support\Str::limit($c->body, 140) }}</td>
                            <td data-label="Status">
                                @if ($c->status === 'hidden')
                                    <span class="badge">Hidden</span>
                                @elseif ($c->status === 'answered')
                                    <span class="badge badge-sq">Answered</span>
                                @else
                                    <span class="badge st-keep">Waiting for a reply</span>
                                @endif
                            </td>
                            <td data-label=""><a class="btn btn-sm btn-primary" href="{{ route('admin.comments.show', $c->id) }}">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">No comments here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($comments->hasPages())
        <div class="pager">
            @if ($comments->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $comments->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $comments->currentPage() }} of {{ $comments->lastPage() }}</span>
            @if ($comments->hasMorePages())
                <a class="btn btn-sm" href="{{ $comments->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif

    @if (auth()->user()->isAdmin())
        <div class="card" style="margin-top: 18px;">
            <h2>Changing a comment</h2>
            <p class="muted small">How long (in minutes) a student may edit or delete their own message after sending it. Use 0 so that students cannot change a message.</p>
            <form method="POST" action="{{ route('admin.comments.settings') }}" class="inline-form">
                @csrf
                <input type="number" name="edit_minutes" min="0" max="1440" value="{{ old('edit_minutes', $editMinutes) }}" style="width: 120px;" required>
                <span class="muted">minutes</span>
                <button type="submit" class="btn btn-primary btn-sm">Save</button>
            </form>
        </div>
    @endif
@endsection