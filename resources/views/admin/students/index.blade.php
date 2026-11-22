@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <div class="page-head">
        <h1>Students <span class="badge">{{ $students->total() }}</span></h1>
        <a class="btn" href="{{ route('admin.sessions.index') }}"><svg class="ic"><use href="#i-users"/></svg> Active sessions</a>
    </div>

    <form method="GET" action="{{ route('admin.students.index') }}" class="card filters" style="grid-template-columns: 2fr 1fr 1.5fr auto;">
        <div class="field">
            <label for="q">Search (name, Student ID, phone or email)</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended', 'deleted' => 'Deleted'] as $value => $label)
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
            <a class="btn" href="{{ route('admin.students.index') }}">Reset</a>
        </div>
    </form>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Student ID</th><th>Name</th><th>Phone</th><th>Status</th><th>Courses</th><th>Registered</th><th>Last sign-in</th><th></th></tr></thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td><strong>{{ $student->student_id ?: '-' }}</strong></td>
                            <td>@if (!$trashed)<a href="{{ route('admin.students.show', $student) }}">{{ $student->name }}</a>@else{{ $student->name }}@endif</td>
                            <td>{{ \App\Support\Phone::display($student->phone) }}</td>
                            <td>
                                @if ($trashed)
                                    <span class="badge">Deleted</span>
                                @else
                                    <span class="badge {{ $student->isActive() ? 'badge-sq' : '' }}">{{ ucfirst($student->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $student->enrolled_courses_count }}</td>
                            <td>{{ \App\Support\DateFmt::stamp($student->created_at) }}</td>
                            <td>{{ $student->last_login_at ? \App\Support\DateFmt::stamp($student->last_login_at) : '-' }}</td>
                            <td>
                                @if ($trashed)
                                    <form method="POST" action="{{ route('admin.students.restore', $student->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm">Restore</button>
                                    </form>
                                @else
                                    <a class="btn btn-sm" href="{{ route('admin.students.show', $student) }}">Open</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="muted">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($students->hasPages())
        <div class="pager">
            @if ($students->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $students->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $students->currentPage() }} of {{ $students->lastPage() }}</span>
            @if ($students->hasMorePages())
                <a class="btn btn-sm" href="{{ $students->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif
@endsection