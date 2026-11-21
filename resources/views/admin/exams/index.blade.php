@extends('layouts.app')
@section('title', 'Examinations')
@section('content')
    <div class="page-head">
        <div>
            <h1>Examinations <span class="badge">{{ $exams->total() }}</span></h1>
            <div class="muted">Create, publish and manage online examinations.</div>
        </div>
        @can('exams.create')
            <a class="btn btn-primary" href="{{ route('admin.exams.create') }}"><svg class="ic"><use href="#i-plus"/></svg> New examination</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('admin.exams.index') }}" class="card filters" style="grid-template-columns: 1fr 1fr auto;">
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                @foreach (['draft' => 'Draft', 'published' => 'Published', 'cancelled' => 'Cancelled'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="course_id">Course</label>
            <select id="course_id" name="course_id">
                <option value="">All courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="row-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a class="btn" href="{{ route('admin.exams.index') }}">Reset</a>
        </div>
    </form>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Title</th><th>Course</th><th>Status</th><th>Schedule</th><th>Duration</th><th>Questions</th><th></th></tr></thead>
                <tbody>
                    @forelse ($exams as $exam)
                        @php
                            $phase = $exam->phase();
                            $v = $exam->currentVersion;
                            $starts = $v ? $v->starts_at : $exam->starts_at;
                            $ends = $v ? $v->ends_at : $exam->ends_at;
                        @endphp
                        <tr>
                            <td><a href="{{ route('admin.exams.show', $exam) }}">{{ $exam->title }}</a></td>
                            <td>{{ $exam->course->title }}<div class="muted small">Class {{ $exam->subject->class_level }} - {{ $exam->subject->name }}</div></td>
                            <td>
                                <span class="badge st-{{ $phase }}">{{ ucfirst($phase) }}</span>
                                @if ($exam->unpublished_changes)<span class="badge st-keep">Unpublished changes</span>@endif
                            </td>
                            <td>
                                @if ($starts && $ends)
                                    {{ \App\Support\DateFmt::stamp($starts) }}<div class="muted small">to {{ \App\Support\DateFmt::stamp($ends) }}</div>
                                @else
                                    <span class="muted">Not set</span>
                                @endif
                            </td>
                            <td>{{ $v ? $v->duration_minutes : ($exam->duration_minutes ?: '-') }}{{ ($v || $exam->duration_minutes) ? ' min' : '' }}</td>
                            <td>{{ $v ? $v->question_count : $exam->draft_questions_count }}</td>
                            <td><a class="btn btn-sm" href="{{ route('admin.exams.show', $exam) }}">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">No examinations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($exams->hasPages())
        <div class="pager">
            @if ($exams->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $exams->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $exams->currentPage() }} of {{ $exams->lastPage() }}</span>
            @if ($exams->hasMorePages())
                <a class="btn btn-sm" href="{{ $exams->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif
@endsection