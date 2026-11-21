@extends('layouts.app')
@section('title', 'Result')
@section('content')
    @php
        $total = (float) $version->total_marks;
        $submitted = $attempt->status === 'submitted';
        $min = $version->negative_marking ? -round($version->question_count * $version->negative_value, 2) : 0;
    @endphp

    <div class="page-head">
        <div>
            <h1>{{ $attempt->student->name ?? 'Student' }} <span class="badge">ID {{ $attempt->student->student_id ?? '-' }}</span></h1>
            <div class="muted">{{ $attempt->exam->title }} &middot; {{ $attempt->exam->course->title }} &middot; version {{ $version->version }}</div>
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ route('admin.results.index', ['exam_id' => $attempt->exam_id]) }}">Results of this examination</a>
            @can('students.manage')
                @if ($attempt->student && !$attempt->student->trashed())
                    <a class="btn" href="{{ route('admin.students.show', $attempt->student) }}">Student profile</a>
                @endif
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="stat-grid" style="margin: 0;">
            <div><div class="stat-value">{{ $attempt->score !== null ? (float) $attempt->score : '-' }} / {{ $total }}</div><div class="muted small">Marks @if ($attempt->adjusted) (adjusted) @endif</div></div>
            <div><div class="stat-value">{{ $submitted ? ($total ? round($attempt->score / $total * 100, 1) : 0) . '%' : '-' }}</div><div class="muted small">Percentage</div></div>
            <div><div class="stat-value">{{ $attempt->correct_count ?? '-' }} / {{ $attempt->wrong_count ?? '-' }} / {{ $attempt->unanswered_count ?? '-' }}</div><div class="muted small">Correct / wrong / not answered</div></div>
            <div><div class="stat-value" style="font-size: 20px;">{{ $attempt->auto_score !== null ? (float) $attempt->auto_score : '-' }}</div><div class="muted small">Automatic marks</div></div>
        </div>
        <p class="muted small" style="margin: 12px 0 0;">
            Started {{ \App\Support\DateFmt::stamp($attempt->started_at) }} &middot;
            @if ($submitted) Submitted {{ \App\Support\DateFmt::stamp($attempt->submitted_at) }} ({{ $attempt->submit_reason }}) @else Still in progress, deadline {{ \App\Support\DateFmt::stamp($attempt->deadline_at) }} @endif
            @if ($version->negative_marking) &middot; Negative marking: {{ (float) $version->negative_value }} per wrong answer @endif
        </p>
    </div>

    @can('results.adjust')
        @if ($submitted)
            <div class="card">
                <h2>Adjust the marks</h2>
                <p class="muted small">Allowed range: {{ (float) $min }} to {{ $total }}. Every change is recorded with your name, the time and the reason, and the original automatic marks are kept.</p>
                <form method="POST" action="{{ route('admin.results.adjust', $attempt) }}" style="max-width: 560px;">
                    @csrf
                    <div class="field" style="max-width: 220px;">
                        <label for="score">New marks</label>
                        <input type="number" id="score" name="score" step="0.01" min="{{ (float) $min }}" max="{{ $total }}" value="{{ old('score', (float) $attempt->score) }}" required>
                    </div>
                    <div class="field">
                        <label for="reason">Reason (required)</label>
                        <textarea id="reason" name="reason" rows="3" maxlength="1000" required>{{ old('reason') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Change the marks of this result? The change will be recorded.');">Save the new marks</button>
                </form>
            </div>
        @endif
    @endcan

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;"><h2>Mark changes ({{ $adjustments->count() }})</h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>When</th><th>Changed by</th><th>From</th><th>To</th><th>Reason</th></tr></thead>
                <tbody>
                    @forelse ($adjustments as $row)
                        <tr>
                            <td>{{ \App\Support\DateFmt::stamp($row->created_at) }}</td>
                            <td>{{ $row->adjuster_name ?: '-' }} <span class="muted small">{{ $row->adjuster_role }}</span></td>
                            <td>{{ (float) $row->old_score }}</td>
                            <td><strong>{{ (float) $row->new_score }}</strong></td>
                            <td class="qctx">{{ $row->reason }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">The marks were never changed manually.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <h2>Answer review</h2>
    @if ($submitted)
        @include('shared.exam-chapters', ['items' => $items])
        @include('shared.exam-review', ['items' => $items, 'who' => "Student's"])
    @else
        <div class="card empty">The student has not submitted yet, so there is no review.</div>
    @endif

    @include('student._math')
@endsection