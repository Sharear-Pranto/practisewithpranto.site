@extends('layouts.student')
@section('title', 'My progress')
@section('content')
    <div class="page-head">
        <div>
            <h1>My progress</h1>
            <div class="muted">How your MCQ practice is going.</div>
        </div>
        <a class="btn btn-primary" href="{{ route('student.practice') }}"><svg class="ic"><use href="#i-zap"/></svg> Practice now</a>
    </div>

    <div class="stat-grid">
        <div class="card stat"><div class="stat-value">{{ $stats['total'] }}</div><div class="muted">Questions answered</div></div>
        <div class="card stat"><div class="stat-value">{{ $stats['unique'] }}</div><div class="muted">Different questions</div></div>
        <div class="card stat"><div class="stat-value">{{ $stats['correct'] }}</div><div class="muted">Correct</div></div>
        <div class="card stat"><div class="stat-value">{{ $stats['wrong'] }}</div><div class="muted">Incorrect</div></div>
        <div class="card stat"><div class="stat-value">{{ $stats['accuracy'] }}%</div><div class="muted">Accuracy</div></div>
    </div>

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;"><h2>Chapter by chapter</h2><div class="muted small">The chapters that need the most practice are listed first.</div></div>
        <div class="table-wrap">
            <table class="table stack">
                <thead><tr><th>Chapter</th><th>Subject</th><th>Answered</th><th>Correct</th><th>Accuracy</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($stats['chapters'] as $row)
                        <tr>
                            <td data-label="Chapter">{{ $row['name'] }}</td>
                            <td data-label="Subject">{{ $row['subject'] }}</td>
                            <td data-label="Answered">{{ $row['attempts'] }}</td>
                            <td data-label="Correct">{{ $row['correct'] }}</td>
                            <td data-label="Accuracy">{{ $row['attempts'] ? $row['accuracy'] . '%' : '-' }}</td>
                            <td data-label="Status"><span class="badge st-{{ $row['status'] }}">{{ $row['label'] }}</span></td>
                            <td data-label="">
                                @if ($row['exists'])
                                    <a class="btn btn-sm" href="{{ route('student.practice', ['chapter_id' => $row['id']]) }}">Practice</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">No chapters yet. Chapters appear here once you are enrolled in a course.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($stats['recent']->isNotEmpty())
        <div class="card" style="padding: 0;">
            <div style="padding: 16px 18px 6px;"><h2>Recent answers</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>When</th><th>Result</th></tr></thead>
                    <tbody>
                        @foreach ($stats['recent'] as $answer)
                            <tr>
                                <td>{{ \App\Support\DateFmt::stamp($answer->created_at) }}</td>
                                <td><span class="badge {{ $answer->is_correct ? 'badge-sq' : 'diff-hard' }}">{{ $answer->is_correct ? 'Correct' : 'Incorrect' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection