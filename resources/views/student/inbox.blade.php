@extends('layouts.student')
@section('title', 'Inbox')
@section('content')
    <div class="page-head">
        <div>
            <h1>Inbox</h1>
            <div class="muted">Your comments on questions, and the replies you received. New messages appear here by themselves.</div>
        </div>
        <a class="btn" href="{{ route('student.questions') }}">Questions &amp; answers</a>
    </div>

    <div class="inbox-list" id="inbox-list" data-feed="{{ route('student.inbox.feed') }}" data-rev="{{ $rev }}">
        @include('student._inbox-items')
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
@endsection