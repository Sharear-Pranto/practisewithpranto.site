@extends('layouts.app')
@section('title', 'Moderators')
@section('content')
    <div class="page-head">
        <div>
            <h1>Moderators <span class="badge">{{ $moderators->count() }}</span></h1>
            <div class="muted">Each moderator only sees and can do what you allow. Changes apply immediately.</div>
        </div>
        @can('moderators.add')
            <a class="btn btn-primary" href="{{ route('admin.moderators.create') }}"><svg class="ic"><use href="#i-plus"/></svg> Add moderator</a>
        @endcan
    </div>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Status</th><th>Access</th><th>Courses</th><th>Added by</th><th>Last sign-in</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($moderators as $m)
                        @php
                            $perms = (array) ($m->permissions ?? []);
                            $isFull = in_array('admin.full', $perms, true);
                            $mine = $actor->isAdmin() || (int) $m->created_by === (int) $actor->id;
                        @endphp
                        <tr>
                            <td>{{ $m->name }}</td>
                            <td>{{ $m->email }}</td>
                            <td><span class="badge {{ $m->isActive() ? 'badge-sq' : '' }}">{{ ucfirst($m->status) }}</span></td>
                            <td>{{ $isFull ? 'Full privileges' : count($perms) . ' of ' . $total . ' permissions' }}</td>
                            <td>{{ $m->restrict_courses ? $m->courses_count . ' course(s)' : 'All' }}</td>
                            <td>{{ $creators[$m->created_by] ?? 'Admin' }}</td>
                            <td>{{ $m->last_login_at ? \App\Support\DateFmt::stamp($m->last_login_at) : '-' }}</td>
                            <td>
                                <div class="row-actions">
                                    @can('admin.full')
                                        <a class="btn btn-sm" href="{{ route('admin.moderators.edit', $m) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.moderators.status', $m) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm">{{ $m->isActive() ? 'Deactivate' : 'Activate' }}</button>
                                        </form>
                                    @endcan
                                    @can('moderators.remove')
                                        @if ($mine)
                                            <form method="POST" action="{{ route('admin.moderators.destroy', $m) }}" onsubmit="return confirm('Remove {{ $m->email }}? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="muted">No moderators yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection