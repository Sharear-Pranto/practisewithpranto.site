@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <div class="page-head">
        <div>
            <h1>Courses <span class="badge">{{ $courses->count() }}</span></h1>
            <div class="muted">A course is a set of chapters. Students only see the courses they are enrolled in.</div>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.courses.create') }}"><svg class="ic"><use href="#i-plus"/></svg> Add course</a>
    </div>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Course</th><th>Status</th><th>Chapters</th><th>Students</th><th>Moderators</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td><a href="{{ route('admin.courses.show', $course) }}">{{ $course->title }}</a></td>
                            <td><span class="badge {{ $course->is_active ? 'badge-sq' : '' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span> @include('admin.courses._availability', ['course' => $course])</td>
                            <td>{{ $course->chapters_count }}</td>
                            <td>{{ $course->students_count }}</td>
                            <td>{{ $course->moderators_count }}</td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-sm" href="{{ route('admin.courses.show', $course) }}">Open</a>
                                    <a class="btn btn-sm" href="{{ route('admin.courses.edit', $course) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete the course {{ addslashes($course->title) }}? Students are kept, but their enrolment in it is removed.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">No courses yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection