@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <div class="muted">Signed in as {{ $user->email }} ({{ ucfirst($user->role) }})</div>
        </div>
    </div>

    <div class="stat-grid">
        @foreach ($cards as $label => $value)
            <div class="card stat">
                <div class="stat-value">{{ $value }}</div>
                <div class="muted">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <h2>Quick links</h2>
        <div class="row-actions">
            @foreach ($links as $link)
                <a class="btn" href="{{ $link[1] }}">{{ $link[0] }}</a>
            @endforeach
        </div>
    </div>

    @if ($user->isModerator())
        <div class="card">
            <h2>Your access</h2>
            <p class="muted small">Courses: @if ($courses === null) all courses @elseif ($courses->isEmpty()) none assigned yet @else {{ $courses->pluck('title')->implode(', ') }} @endif</p>
        </div>
    @endif

    @if ($user->allows('logs.view'))
        <div class="card" style="padding: 0;">
            <div style="padding: 16px 18px 6px;"><h2>Recent activity</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Details</th></tr></thead>
                    <tbody>
                        @forelse ($recent as $log)
                            <tr>
                                <td>{{ \App\Support\DateFmt::stamp($log->created_at) }}</td>
                                <td>{{ $log->user_name ?: '-' }} <span class="muted small">{{ $log->role }}</span></td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->description }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="muted">No activity yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection