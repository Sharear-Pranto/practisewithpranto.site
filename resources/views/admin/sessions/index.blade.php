@extends('layouts.app')
@section('title', 'Active student sessions')
@section('content')
    <div class="page-head">
        <div>
            <h1>Active student sessions <span class="badge">{{ $students->total() }}</span></h1>
            <div class="muted">A student can be signed in on one device at a time. Signing a student out here ends the session at once.</div>
        </div>
        <a class="btn" href="{{ route('admin.students.index') }}">All students</a>
    </div>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table stack">
                <thead><tr><th>Student ID</th><th>Name</th><th>Device</th><th>Network address</th><th>Signed in</th><th>Last activity</th><th></th></tr></thead>
                <tbody>
                    @forelse ($students as $student)
                        @php
                            $last = $activity[$student->active_session_id] ?? null;
                            $lastAt = $last ? \Illuminate\Support\Carbon::createFromTimestamp($last) : null;
                        @endphp
                        <tr>
                            <td data-label="Student ID"><strong>{{ $student->student_id ?: '-' }}</strong></td>
                            <td data-label="Name"><a href="{{ route('admin.students.show', $student) }}">{{ $student->name }}</a></td>
                            <td data-label="Device">{{ \App\Support\StudentSession::device($student->session_agent) }}</td>
                            <td data-label="Network address">{{ $student->session_ip ?: '-' }}</td>
                            <td data-label="Signed in">{{ $student->session_started_at ? \App\Support\DateFmt::stamp($student->session_started_at) : '-' }}</td>
                            <td data-label="Last activity">
                                @if ($lastAt)
                                    {{ \App\Support\DateFmt::stamp($lastAt) }}
                                    @if ($lastAt->gt(now()->subMinutes(5)))<span class="badge badge-sq">Online now</span>@endif
                                @else
                                    <span class="muted">Unknown</span>
                                @endif
                            </td>
                            <td data-label="">
                                <form method="POST" action="{{ route('admin.sessions.end', $student->id) }}" onsubmit="return confirm('Sign {{ addslashes($student->name) }} out now?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Sign out</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">No student has an active session.</td></tr>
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