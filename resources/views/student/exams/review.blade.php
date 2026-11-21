@extends('layouts.student')
@section('title', 'Review')
@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $version->title }}</h1>
            <div class="muted">Your answers and the correct answers</div>
        </div>
        <a class="btn" href="{{ route('student.exams.submitted', $exam) }}">Back to my result</a>
    </div>

    <div class="card">
        <div class="stat-grid" style="margin: 0;">
            <div><div class="stat-value">{{ (float) $attempt->score }} / {{ (float) $version->total_marks }}</div><div class="muted small">Marks</div></div>
            <div><div class="stat-value">{{ $attempt->correct_count }}</div><div class="muted small">Correct</div></div>
            <div><div class="stat-value">{{ $attempt->wrong_count }}</div><div class="muted small">Incorrect</div></div>
            <div><div class="stat-value">{{ $attempt->unanswered_count }}</div><div class="muted small">Not answered</div></div>
        </div>
        <p class="muted small" style="margin: 12px 0 0;">Submitted {{ \App\Support\DateFmt::stamp($attempt->submitted_at) }}@if ($attempt->adjusted) &middot; the marks were reviewed and adjusted by an administrator @endif</p>
    </div>

    @include('shared.exam-chapters', ['items' => $items])
    @include('shared.exam-review', ['items' => $items, 'who' => 'Your'])
    @include('student._math')
@endsection