@extends('layouts.app')
@section('title', 'Activity log')
@section('content')
    <div class="page-head">
        <div>
            <h1>Activity log</h1>
            <div class="muted">Who did what and when. The log is read-only: nobody can edit or delete it from the application.</div>
        </div>
    </div>

    @if ($limited)
        <div class="alert alert-warn"><svg class="ic"><use href="#i-alert"/></svg><div>You are limited to selected courses, so this log only shows your own activity.</div></div>
    @endif

    <form method="GET" action="{{ route('admin.logs.index') }}" class="card filters" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));">
        <div class="field">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Details, Student ID, exam, address">
        </div>
        <div class="field">
            <label for="who">Person</label>
            <input type="text" id="who" name="who" value="{{ request('who') }}" placeholder="Name">
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <option value="">All</option>
                @foreach (['admin' => 'Admin', 'moderator' => 'Moderator', 'student' => 'Student'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ ucfirst($category) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="from">From</label>
            <input type="date" id="from" name="from" value="{{ request('from') }}">
        </div>
        <div class="field">
            <label for="to">To</label>
            <input type="date" id="to" name="to" value="{{ request('to') }}">
        </div>
        <div class="row-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a class="btn" href="{{ route('admin.logs.index') }}">Reset</a>
        </div>
    </form>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Details</th><th>Address</th></tr></thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ \App\Support\DateFmt::stamp($log->created_at) }}</td>
                            <td>{{ $log->user_name ?: '-' }} <span class="muted small">{{ $log->role }}</span></td>
                            <td><span class="badge">{{ $log->action }}</span></td>
                            <td class="qctx">
                                {{ $log->description }}
                                @if (!empty($log->properties))
                                    <details class="small"><summary class="muted">More</summary><pre class="log-data">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre></details>
                                @endif
                            </td>
                            <td class="small">{{ $log->ip }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No activity matches these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($logs->hasPages())
        <div class="pager">
            @if ($logs->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $logs->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}</span>
            @if ($logs->hasMorePages())
                <a class="btn btn-sm" href="{{ $logs->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif
@endsection