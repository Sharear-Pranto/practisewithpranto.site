@extends('layouts.app')
@section('title', 'Exam analytics')

@push('head')
    <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    <script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script>
    <script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script>
@endpush

@section('content')
    @php $labels = \App\Support\Bangla::OPTION_LABELS; @endphp

    <div class="page-head">
        <div>
            <h1>Analytics: {{ $exam->title }}</h1>
            <div class="muted">{{ $exam->course->title }} &middot; Class {{ $exam->subject->class_level }} - {{ $exam->subject->name }}</div>
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ route('admin.results.index', ['exam_id' => $exam->id]) }}">Results and ranking</a>
            @canany(['exams.create', 'exams.publish', 'exams.delete'])
                <a class="btn" href="{{ route('admin.exams.show', $exam) }}">The examination</a>
            @endcanany
        </div>
    </div>

    @if ($empty)
        <div class="card empty">This examination has not been published yet, so there is nothing to analyse.</div>
    @else
        @if ($versions->count() > 1)
            <form method="GET" action="{{ route('admin.exams.analytics', $exam) }}" class="card inline-form">
                <label for="version"><strong>Version</strong></label>
                <select id="version" name="version" onchange="this.form.submit()">
                    @foreach ($versions as $v)
                        <option value="{{ $v->id }}" @selected($v->id === $version->id)>Version {{ $v->version }} ({{ (int) ($counts[$v->id] ?? 0) }} submitted)</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn btn-sm">Show</button></noscript>
                <span class="muted small">Each version has its own questions, so the numbers are shown one version at a time.</span>
            </form>
        @endif

        <div class="stat-grid">
            <div class="card stat"><div class="stat-value">{{ $n }}</div><div class="muted">Submitted</div></div>
            <div class="card stat"><div class="stat-value">{{ $inProgress }}</div><div class="muted">In progress</div></div>
            <div class="card stat"><div class="stat-value">{{ max(0, $enrolled - $n - $inProgress) }}</div><div class="muted">Enrolled, not started</div></div>
            <div class="card stat"><div class="stat-value">{{ (float) $version->total_marks }}</div><div class="muted">Total marks (version {{ $version->version }})</div></div>
        </div>

        @if ($n === 0)
            <div class="card empty">No student has submitted this version yet.</div>
        @else
            <div class="stat-grid">
                <div class="card stat"><div class="stat-value">{{ $summary['avg'] }}</div><div class="muted">Average ({{ $summary['avgp'] }}%)</div></div>
                <div class="card stat"><div class="stat-value">{{ $summary['median'] }}</div><div class="muted">Median ({{ $summary['medp'] }}%)</div></div>
                <div class="card stat"><div class="stat-value">{{ $summary['hi'] }}</div><div class="muted">Highest ({{ $summary['hip'] }}%)</div></div>
                <div class="card stat"><div class="stat-value">{{ $summary['lo'] }}</div><div class="muted">Lowest ({{ $summary['lop'] }}%)</div></div>
            </div>

            <div class="card">
                <h2>Score distribution</h2>
                <div class="muted small" style="margin-bottom: 8px;">How many students scored in each band, as a share of the total marks.</div>
                @foreach ($bands as $band)
                    <div class="hist-row">
                        <div class="small">{{ $band['label'] }}</div>
                        <div class="bar"><span style="width: {{ round($band['count'] / $maxBand * 100) }}%"></span></div>
                        <div class="small"><strong>{{ $band['count'] }}</strong></div>
                    </div>
                @endforeach
            </div>

            <div class="card" style="padding: 0;">
                <div style="padding: 16px 18px 6px;"><h2>Top performers</h2><div class="muted small">Equal marks share a rank. The full ranking is on the results page.</div></div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Rank</th><th>Student ID</th><th>Name</th><th>Marks</th><th>%</th><th>Submitted</th></tr></thead>
                        <tbody>
                            @foreach ($top as $row)
                                @php $a = $row['attempt']; @endphp
                                <tr>
                                    <td><strong>{{ $row['rank'] }}</strong></td>
                                    <td>{{ $a->student->student_id ?? '-' }}</td>
                                    <td><a href="{{ route('admin.results.show', $a) }}">{{ $a->student->name ?? '-' }}</a></td>
                                    <td>{{ (float) $a->score }} / {{ (float) $version->total_marks }} @if ($a->adjusted)<span class="badge st-keep">Adjusted</span>@endif</td>
                                    <td>{{ $version->total_marks > 0 ? round($a->score / $version->total_marks * 100, 1) : 0 }}%</td>
                                    <td>{{ \App\Support\DateFmt::stamp($a->submitted_at) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card" style="padding: 0;">
                <div style="padding: 16px 18px 6px;"><h2>Chapter-wise performance</h2><div class="muted small">Over all answers of all students. The weakest chapters are listed first.</div></div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Chapter</th><th>Questions</th><th>Correct</th><th>Wrong</th><th>Not answered</th><th>Correct answers</th></tr></thead>
                        <tbody>
                            @foreach ($chapters as $row)
                                <tr>
                                    <td>{{ $row['name'] }}</td>
                                    <td>{{ $row['questions'] }}</td>
                                    <td>{{ $row['correct_pct'] }}%</td>
                                    <td>{{ $row['wrong_pct'] }}%</td>
                                    <td>{{ $row['blank_pct'] }}%</td>
                                    <td style="min-width: 160px;"><div class="bar {{ $row['correct_pct'] >= 70 ? 'good' : ($row['correct_pct'] < 40 ? 'bad' : '') }}"><span style="width: {{ $row['correct_pct'] }}%"></span></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card" style="padding: 0;">
                <div style="padding: 16px 18px 6px;">
                    <h2>Question-wise results</h2>
                    <div class="muted small">
                        The option letters follow the order of the published question (the order students saw can differ when options are shuffled). The correct option is marked with a tick.
                        @if ($hardest)
                            <a href="{{ route('admin.exams.analytics', ['exam' => $exam, 'version' => $version->id]) }}">Show in question order</a>
                        @else
                            <a href="{{ route('admin.exams.analytics', ['exam' => $exam, 'version' => $version->id, 'sort' => 'hardest']) }}">Show the hardest first</a>
                        @endif
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>#</th><th>Question</th><th>Chapter</th><th>Correct</th><th>Correct / wrong / blank</th><th>Choices</th><th>Level</th></tr></thead>
                        <tbody>
                            @foreach ($questions as $q)
                                @php $level = $q['pct'] >= 80 ? 'easy' : ($q['pct'] >= 40 ? 'medium' : 'hard'); @endphp
                                <tr>
                                    <td>{{ $q['number'] }}</td>
                                    <td class="qctx" style="min-width: 220px;">@if ($q['group'])<span class="badge">Group</span> @endif{{ \Illuminate\Support\Str::limit($q['text'], 140) }}</td>
                                    <td>{{ $q['chapter'] }}</td>
                                    <td style="min-width: 130px;"><div class="bar {{ $q['pct'] >= 70 ? 'good' : ($q['pct'] < 40 ? 'bad' : '') }}"><span style="width: {{ $q['pct'] }}%"></span></div><span class="small"><strong>{{ $q['pct'] }}%</strong></span></td>
                                    <td>{{ $q['correct'] }} / {{ $q['wrong'] }} / {{ $q['blank'] }}</td>
                                    <td>
                                        @foreach (['A', 'B', 'C', 'D'] as $letter)
                                            <span class="optcount {{ $letter === $q['right'] ? 'is-correct' : '' }}">({{ $labels[$letter] }}) {{ $q['choices'][$letter] }}@if ($letter === $q['right']) &#10003;@endif</span>
                                        @endforeach
                                    </td>
                                    <td><span class="badge diff-{{ $level }}">{{ ucfirst($level) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="muted small" style="padding: 0 18px 14px;">The level is taken from the results: 80% or more answered correctly is Easy, 40% to 79% is Medium, below 40% is Hard.</p>
            </div>
        @endif
    @endif

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof renderMathInElement === 'function') {
                renderMathInElement(document.body, {
                    delimiters: [
                        {left: '$$', right: '$$', display: true},
                        {left: '$', right: '$', display: false}
                    ]
                });
            }
        });
    </script>
    @endpush
@endsection