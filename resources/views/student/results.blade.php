@extends('layouts.student')
@section('title', 'My results')
@section('content')
    @php
        $percents = $attempts->map(fn ($a) => $a->version->total_marks > 0 ? $a->score / $a->version->total_marks * 100 : 0);
    @endphp

    <div class="page-head">
        <div>
            <h1>My results</h1>
            <div class="muted">Your completed examinations.</div>
        </div>
        <a class="btn" href="{{ route('student.exams') }}">Examinations</a>
    </div>

    @if ($attempts->isNotEmpty())
        <div class="stat-grid">
            <div class="card stat"><div class="stat-value">{{ $attempts->count() }}</div><div class="muted">Examinations completed</div></div>
            <div class="card stat"><div class="stat-value">{{ round($percents->avg(), 1) }}%</div><div class="muted">Average</div></div>
            <div class="card stat"><div class="stat-value">{{ round($percents->max(), 1) }}%</div><div class="muted">Best result</div></div>
        </div>
    @endif

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table stack">
                <thead><tr><th>Examination</th><th>Course</th><th>Submitted</th><th>Marks</th><th>Correct / wrong / blank</th><th></th></tr></thead>
                <tbody>
                    @forelse ($attempts as $attempt)
                        @php $total = (float) $attempt->version->total_marks; @endphp
                        <tr>
                            <td data-label="Examination">{{ $attempt->version->title }} @if ($attempt->adjusted)<span class="badge st-keep">Adjusted</span>@endif</td>
                            <td data-label="Course">{{ $attempt->exam->course->title }}</td>
                            <td data-label="Submitted">{{ \App\Support\DateFmt::stamp($attempt->submitted_at) }}</td>
                            <td data-label="Marks"><strong>{{ (float) $attempt->score }} / {{ $total }}</strong> <span class="muted small">({{ $total ? round($attempt->score / $total * 100, 1) : 0 }}%)</span></td>
                            <td data-label="Correct / wrong / blank">{{ $attempt->correct_count }} / {{ $attempt->wrong_count }} / {{ $attempt->unanswered_count }}</td>
                            <td>@if (\App\Services\ExamAttempts::reviewOpen($attempt->version, $attempt->exam))<a class="btn btn-sm" href="{{ route('student.exams.review', $attempt->exam) }}">Review answers</a>@else<span class="muted small">Review opens {{ \App\Support\DateFmt::stamp($attempt->version->ends_at) }}</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">You have not completed any examination yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection