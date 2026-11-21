@extends('layouts.app')
@section('title', 'Results')
@section('content')
    @php $showRank = $examId && $status === 'submitted'; @endphp

    <div class="page-head">
        <div>
            <h1>Examination results</h1>
            <div class="muted">Marks, rankings and statistics. Choose one examination to see the ranking.</div>
            @if ($examId)<div style="margin-top: 8px;"><a class="btn btn-sm btn-primary" href="{{ route('admin.exams.analytics', $examId) }}">Exam analytics</a></div>@endif
        </div>
    </div>

    <form method="GET" action="{{ route('admin.results.index') }}" class="card filters" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));">
        <div class="field">
            <label for="course_id">Course</label>
            <select id="course_id" name="course_id">
                <option value="">All courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id">
                <option value="">All subjects</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((string) request('subject_id') === (string) $subject->id)>Class {{ $subject->class_level }} - {{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="exam_id">Examination</label>
            <select id="exam_id" name="exam_id">
                <option value="">All examinations</option>
                @foreach ($exams as $exam)
                    <option value="{{ $exam->id }}" @selected((string) request('exam_id') === (string) $exam->id)>{{ $exam->title }} ({{ $exam->course->title }})</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="submitted" @selected($status === 'submitted')>Submitted</option>
                <option value="in_progress" @selected($status === 'in_progress')>In progress</option>
                <option value="all" @selected($status === 'all')>All</option>
            </select>
        </div>
        <div class="field">
            <label for="q">Student</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Name, Student ID, phone or email">
        </div>
        <div class="row-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a class="btn" href="{{ route('admin.results.index') }}">Reset</a>
        </div>
    </form>

    @if ($stats && $stats->n > 0)
        <div class="stat-grid">
            <div class="card stat"><div class="stat-value">{{ $stats->n }}</div><div class="muted">Submitted attempts</div></div>
            <div class="card stat"><div class="stat-value">{{ round($stats->hip, 1) }}%</div><div class="muted">Highest ({{ (float) $stats->hi }} marks)</div></div>
            <div class="card stat"><div class="stat-value">{{ round($stats->lop, 1) }}%</div><div class="muted">Lowest ({{ (float) $stats->lo }} marks)</div></div>
            <div class="card stat"><div class="stat-value">{{ round($stats->avp, 1) }}%</div><div class="muted">Average ({{ round($stats->av, 2) }} marks)</div></div>
        </div>
        @unless ($examId)
            <p class="muted small">Marks from different examinations are not comparable, so the percentages are used. Choose one examination for the ranking.</p>
        @endunless
    @endif

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        @if ($showRank)<th>Rank</th>@endif
                        <th>Student ID</th><th>Name</th>
                        @unless ($examId)<th>Examination</th>@endunless
                        <th>Status</th><th>Marks</th><th>%</th><th>Correct / wrong / blank</th><th>Submitted</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attempts as $a)
                        @php $total = (float) $a->version->total_marks; @endphp
                        <tr>
                            @if ($showRank)<td><strong>{{ $ranks[$a->id] ?? '-' }}</strong></td>@endif
                            <td><strong>{{ $a->student->student_id ?? '-' }}</strong></td>
                            <td>{{ $a->student->name ?? '-' }}</td>
                            @unless ($examId)<td>{{ $a->exam->title }}<div class="muted small">{{ $a->exam->course->title }}</div></td>@endunless
                            <td><span class="badge {{ $a->status === 'submitted' ? 'badge-sq' : 'st-keep' }}">{{ $a->status === 'submitted' ? 'Submitted' : 'In progress' }}</span></td>
                            <td>
                                @if ($a->score !== null)
                                    <strong>{{ (float) $a->score }}</strong> / {{ $total }}
                                    @if ($a->adjusted)<span class="badge st-keep">Adjusted</span>@endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ ($a->score !== null && $total) ? round($a->score / $total * 100, 1) . '%' : '-' }}</td>
                            <td>{{ $a->status === 'submitted' ? $a->correct_count . ' / ' . $a->wrong_count . ' / ' . $a->unanswered_count : '-' }}</td>
                            <td>{{ $a->submitted_at ? \App\Support\DateFmt::stamp($a->submitted_at) : '-' }}</td>
                            <td><a class="btn btn-sm" href="{{ route('admin.results.show', $a) }}">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="muted">No results found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($attempts->hasPages())
        <div class="pager">
            @if ($attempts->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $attempts->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $attempts->currentPage() }} of {{ $attempts->lastPage() }}</span>
            @if ($attempts->hasMorePages())
                <a class="btn btn-sm" href="{{ $attempts->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif
@endsection