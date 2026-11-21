@extends('layouts.app')
@section('title', 'Attempt')
@section('content')
    <div class="page-head">
        <div>
            <h1>Attempt of {{ $attempt->student->name ?? 'student' }}</h1>
            <div class="muted">{{ $exam->title }} &middot; Student ID {{ $attempt->student->student_id ?? '-' }}</div>
        </div>
        <a class="btn" href="{{ route('admin.exams.show', $exam) }}">Back to the examination</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <tbody>
                    <tr><td style="width: 220px;"><strong>Status</strong></td><td>{{ $attempt->status === 'submitted' ? 'Submitted' : 'In progress' }}@if ($attempt->submit_reason) ({{ $attempt->submit_reason }})@endif</td></tr>
                    <tr><td><strong>Version</strong></td><td>{{ $attempt->version->version }}</td></tr>
                    <tr><td><strong>Started</strong></td><td>{{ \App\Support\DateFmt::stamp($attempt->started_at) }}</td></tr>
                    <tr><td><strong>Deadline of this attempt</strong></td><td>{{ \App\Support\DateFmt::stamp($attempt->deadline_at) }}</td></tr>
                    <tr><td><strong>Submitted</strong></td><td>{{ $attempt->submitted_at ? \App\Support\DateFmt::stamp($attempt->submitted_at) : '-' }}</td></tr>
                    <tr><td><strong>Marks</strong></td><td>{{ $attempt->score !== null ? (float) $attempt->score . ' / ' . (float) $attempt->version->total_marks : '-' }}</td></tr>
                    <tr><td><strong>Correct / wrong / not answered</strong></td><td>{{ $attempt->correct_count ?? '-' }} / {{ $attempt->wrong_count ?? '-' }} / {{ $attempt->unanswered_count ?? '-' }}</td></tr>
                    <tr><td><strong>Network address</strong></td><td>{{ $attempt->ip }}</td></tr>
                    <tr><td><strong>Browser</strong></td><td class="small">{{ $attempt->user_agent }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;"><h2>Recorded activity ({{ $events->count() }})</h2><div class="muted small">Events such as leaving the tab, copying or opening a second device. They are signals for you to review, not proof of cheating.</div></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>When</th><th>Event</th><th>Details</th><th>Network address</th></tr></thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>{{ \App\Support\DateFmt::stamp($event->created_at) }}</td>
                            <td>{{ str_replace('_', ' ', $event->type) }}</td>
                            <td>{{ $event->detail ?: '-' }}</td>
                            <td>{{ $event->ip }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Nothing was recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection