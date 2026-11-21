@extends('layouts.app')
@section('title', 'Backups')
@section('content')
    @php
        $fmt = fn ($b) => $b >= 1048576 ? round($b / 1048576, 1) . ' MB' : max(1, round($b / 1024)) . ' KB';
        $kinds = ['manual' => 'Manual', 'auto' => 'Automatic (daily)', 'prerestore' => 'Safety copy before a restore', 'uploaded' => 'Uploaded'];
    @endphp

    <div class="page-head">
        <div>
            <h1>Backups</h1>
            <div class="muted">A backup holds the whole database (students, courses, questions, exams, results, logs) and the uploaded images and fonts.</div>
        </div>
    </div>

    @unless ($zipOk)
        <div class="alert alert-warn"><svg class="ic"><use href="#i-alert"/></svg><div>The PHP zip extension is not enabled, so backups cannot be created. Enable <code>extension=zip</code> in php.ini and restart Apache.</div></div>
    @endunless

    <div class="card">
        <h2>Create a backup</h2>
        <p class="muted small">Backups are stored in <code>storage\app\backups</code>, which cannot be opened from the web. They contain personal data and password hashes: keep copies somewhere safe, and copy them to another drive or computer, because a backup on the same disk does not help if the disk fails. Free disk space: {{ $free ? $fmt($free) : 'unknown' }}. The <code>.env</code> file is not included: keep your own copy.</p>
        <form method="POST" action="{{ route('admin.backups.store') }}">
            @csrf
            <button type="submit" class="btn btn-primary" @disabled(!$zipOk)>Create a backup now</button>
        </form>
    </div>

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;"><h2>Backups ({{ count($backups) }})</h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Created</th><th>Kind</th><th>Contents</th><th>Size</th><th></th></tr></thead>
                <tbody>
                    @forelse ($backups as $b)
                        @php $m = $b['manifest']; $kind = $m['kind'] ?? 'uploaded'; @endphp
                        <tr>
                            <td>
                                {{ $m ? \App\Support\DateFmt::stamp(\Illuminate\Support\Carbon::parse($m['created_at'])) : \App\Support\DateFmt::stamp(\Illuminate\Support\Carbon::createFromTimestamp($b['time'])) }}
                                <div class="muted small">{{ $b['name'] }}</div>
                            </td>
                            <td>{{ $kinds[$kind] ?? $kind }}@if ($m)<div class="muted small">by {{ $m['created_by'] ?? '-' }}</div>@endif</td>
                            <td>@if ($m){{ count($m['tables']) }} tables, {{ $m['rows'] }} rows, {{ $m['files'] }} files @else <span class="badge diff-hard">Unreadable</span> @endif</td>
                            <td>{{ $fmt($b['size']) }}</td>
                            <td style="min-width: 240px;">
                                <div class="row-actions">
                                    <a class="btn btn-sm" href="{{ route('admin.backups.download', $b['name']) }}">Download</a>
                                    <form method="POST" action="{{ route('admin.backups.destroy', $b['name']) }}" onsubmit="return confirm('Delete this backup file for good?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                                @if ($m)
                                    <details style="margin-top: 8px;">
                                        <summary class="btn btn-sm">Restore...</summary>
                                        <form method="POST" action="{{ route('admin.backups.restore', $b['name']) }}" class="restore-box">
                                            @csrf
                                            <p class="small"><strong>This replaces ALL current data</strong> (students, exams, results, everything) with the data of this backup. Everything made after the backup is lost, unless you restore the safety copy that is made automatically first. Do it when nobody is taking an examination. You will be signed out afterwards.</p>
                                            <div class="field">
                                                <label>Your password</label>
                                                <input type="password" name="current_password" autocomplete="current-password" required>
                                            </div>
                                            <div class="field">
                                                <label>Type RESTORE to confirm</label>
                                                <input type="text" name="confirm" autocomplete="off" required>
                                            </div>
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Replace all current data with this backup?');">Restore this backup</button>
                                        </form>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No backups yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Add a backup file from another computer</h2>
        <p class="muted small">The file is checked and added to the list above. It is not restored until you choose <strong>Restore</strong>. Only backups made by this version of the application can be restored.</p>
        <form method="POST" action="{{ route('admin.backups.upload') }}" enctype="multipart/form-data" class="inline-form">
            @csrf
            <input type="file" name="file" accept=".zip" required>
            <button type="submit" class="btn btn-primary btn-sm">Upload</button>
        </form>
    </div>
@endsection