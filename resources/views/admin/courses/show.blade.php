@extends('layouts.app')
@section('title', $course->title)
@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $course->title }} <span class="badge {{ $course->is_active ? 'badge-sq' : '' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></h1>
            <div style="margin: 4px 0 6px;">@include('admin.courses._availability', ['course' => $course])</div>
            @if ($course->description)
                <div class="muted">{{ $course->description }}</div>
            @endif
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ route('admin.courses.index') }}">All courses</a>
            <a class="btn btn-primary" href="{{ route('admin.courses.edit', $course) }}">Edit course</a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="card stat"><div class="stat-value">{{ $students->count() }}</div><div class="muted">Students enrolled</div></div>
        <div class="card stat"><div class="stat-value">{{ $grouped->count() }}</div><div class="muted">Subjects</div></div>
        <div class="card stat"><div class="stat-value">{{ $grouped->flatten(1)->count() }}</div><div class="muted">Chapters</div></div>
        <div class="card stat"><div class="stat-value">{{ $stats->sum(fn ($s) => (int) $s->mcq + (int) $s->cq + (int) $s->sq) }}</div><div class="muted">Questions</div></div>
    </div>

    @forelse ($grouped as $chapters)
        <div class="card" style="padding: 0;">
            <div style="padding: 16px 18px 6px;"><h2>Class {{ $chapters->first()->subject->class_level }} - {{ $chapters->first()->subject->name }}</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Chapter</th><th>MCQ</th><th>CQ</th><th>SQ</th></tr></thead>
                    <tbody>
                        @foreach ($chapters as $chapter)
                            @php $s = $stats->get($chapter->id); @endphp
                            <tr>
                                <td>{{ $chapter->name }}</td>
                                <td>{{ (int) ($s->mcq ?? 0) }}</td>
                                <td>{{ (int) ($s->cq ?? 0) }}</td>
                                <td>{{ (int) ($s->sq ?? 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card empty">No chapters in this course yet. Use <a href="{{ route('admin.courses.edit', $course) }}">Edit course</a> to add some.</div>
    @endforelse

    <div class="card">
        <h2>Moderators</h2>
        <p class="muted small">{{ $moderators->isEmpty() ? 'None assigned.' : $moderators->pluck('name')->implode(', ') }}</p>
    </div>

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;"><h2>Enrolled students ({{ $students->count() }})</h2></div>
        <div style="padding: 0 18px 12px;">
            <form method="POST" action="{{ route('admin.courses.enroll', $course) }}" class="inline-form">
                @csrf
                <input type="text" name="student" value="{{ old('student') }}" placeholder="Student ID or phone number" required>
                <button type="submit" class="btn btn-primary btn-sm">Enrol student</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Student ID</th><th>Name</th><th>Phone</th><th>Account</th><th></th></tr></thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td><strong>{{ $student->student_id }}</strong></td><td>@can('students.manage')<a href="{{ route('admin.students.show', $student) }}">{{ $student->name }}</a>@else{{ $student->name }}@endcan</td>
                            <td>{{ \App\Support\Phone::display($student->phone) }}</td>
                            <td><span class="badge {{ $student->isActive() ? 'badge-sq' : '' }}">{{ ucfirst($student->status) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.courses.unenroll', [$course, $student]) }}" onsubmit="return confirm('Remove {{ addslashes($student->name) }} from this course? Their past exam records are kept.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Remove access</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No students enrolled yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection