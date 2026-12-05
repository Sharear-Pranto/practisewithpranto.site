@extends('layouts.app')
@section('title', 'Student comments')
@section('content')
    @include('student._katex')

    <div class="page-head">
        <div>
            <h1>Student comments</h1>
            <div class="muted">What students wrote about questions, and your replies. New comments appear here by themselves.</div>
        </div>
    </div>

    <div class="row-actions" style="margin-bottom: 12px;">
        @foreach (['waiting' => 'Waiting for a reply', 'answered' => 'Answered', 'hidden' => 'Hidden'] as $value => $label)
            <a class="btn btn-sm {{ $status === $value ? 'btn-primary' : '' }}" data-count="{{ $value }}" data-label="{{ $label }}" href="{{ route('admin.comments.index', array_merge(request()->except('page', 'status'), ['status' => $value])) }}">{{ $label }} ({{ $counts[$value] }})</a>
        @endforeach
        <a class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : '' }}" href="{{ route('admin.comments.index', array_merge(request()->except('page', 'status'), ['status' => 'all'])) }}">All</a>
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
                <tbody id="cm-rows" data-feed="{{ route('admin.comments.feed') }}" data-rev="{{ $rev }}">
                    @include('admin.comments._rows')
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

    @push('scripts')
        <script defer src="{{ asset('js/comments-admin.js') }}?v={{ file_exists(public_path('js/comments-admin.js')) ? filemtime(public_path('js/comments-admin.js')) : 0 }}"></script>
    @endpush
@endsection