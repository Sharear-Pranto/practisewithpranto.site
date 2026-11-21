@extends('layouts.student')
@section('title', 'Submitted')
@section('content')
    <div class="card" style="max-width: 640px; margin: 0 auto 18px; text-align: center;">
        <h1>Your examination was submitted</h1>
        <p class="muted">{{ $version->title }}</p>
        <div class="id-value" style="font-size: 44px;">{{ (float) $attempt->score }} <span class="muted" style="font-size: 22px;">/ {{ (float) $version->total_marks }}</span></div>
        <div class="muted small">Marks obtained</div>

        <div class="stat-grid" style="margin: 18px 0 0;">
            <div><div class="stat-value">{{ $attempt->correct_count }}</div><div class="muted small">Correct</div></div>
            <div><div class="stat-value">{{ $attempt->wrong_count }}</div><div class="muted small">Wrong</div></div>
            <div><div class="stat-value">{{ $attempt->unanswered_count }}</div><div class="muted small">Not answered</div></div>
        </div>

        <p class="muted small" style="margin-top: 16px;">
            Started {{ \App\Support\DateFmt::stamp($attempt->started_at) }} &middot; Submitted {{ \App\Support\DateFmt::stamp($attempt->submitted_at) }}
            @if ($attempt->submit_reason === 'timeout') (the time ran out and it was submitted automatically) @endif
            @if ($attempt->submit_reason === 'cancelled') (the examination was cancelled) @endif
        </p>
        @if ($version->negative_marking)
            <p class="muted small">Negative marking applied: {{ (float) $version->negative_value }} mark(s) for each wrong answer.</p>
        @endif
        @if ($attempt->adjusted)
            <p class="muted small">Your marks were reviewed and adjusted by an administrator.</p>
        @endif
    </div>

    <p style="text-align: center;">
        @if (\App\Services\ExamAttempts::reviewOpen($version, $exam))
            <a class="btn btn-primary btn-lg" href="{{ route('student.exams.review', $exam) }}">Review my answers</a>
        @else
            <span class="muted" style="display: block; margin-bottom: 10px;">You can review the correct answers after the examination closes on {{ \App\Support\DateFmt::stamp($version->ends_at) }}.</span>
        @endif
        <a class="btn btn-lg" href="{{ route('student.exams') }}">Back to examinations</a>
    </p>
@endsection