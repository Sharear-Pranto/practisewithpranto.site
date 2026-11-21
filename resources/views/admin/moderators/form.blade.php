@extends('layouts.app')
@section('title', $moderator ? 'Edit moderator' : 'Add moderator')
@section('content')
    @php
        $ticked = (array) old('permissions', $selected);
        $chosenIds = array_map('intval', (array) old('course_ids', $chosen));
        $restrict = (bool) old('restrict_courses', $moderator ? $moderator->restrict_courses : false);
    @endphp

    <div class="page-head">
        <h1>{{ $moderator ? 'Edit moderator' : 'Add moderator' }}</h1>
        <a class="btn" href="{{ route('admin.moderators.index') }}">Back to moderators</a>
    </div>

    <form method="POST" action="{{ $moderator ? route('admin.moderators.update', $moderator) : route('admin.moderators.store') }}" class="card">
        @csrf
        @if ($moderator) @method('PUT') @endif

        <div class="grid-2">
            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $moderator->name ?? '') }}" maxlength="100" required>
            </div>
            <div class="field">
                <label for="email">Email (used to sign in)</label>
                <input type="text" id="email" name="email" value="{{ old('email', $moderator->email ?? '') }}" inputmode="email" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="field">
                <label for="password">{{ $moderator ? 'New password (leave empty to keep the current one)' : 'Password' }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password" @if (!$moderator) required @endif>
                <p class="hint">At least 8 characters, with letters and numbers.</p>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
        </div>

        <h2>Permissions</h2>
        <p class="muted small">Each permission is independent. Tick only what this moderator should be able to do.</p>
        @foreach ($groups as $group => $items)
            <fieldset class="perm-group">
                <legend>{{ $group }}</legend>
                @foreach ($items as $key => $meta)
                    <label class="perm">
                        <input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, $ticked, true))>
                        <span>{{ $meta['label'] }}</span>
                    </label>
                @endforeach
            </fieldset>
        @endforeach

        <h2>Courses</h2>
        <label class="perm">
            <input type="checkbox" name="restrict_courses" value="1" @checked($restrict)>
            <span>Limit this moderator to the courses selected below (otherwise all courses)</span>
        </label>
        @if ($courses->isEmpty())
            <p class="muted small">No courses exist yet. They are created in the next phase, and you can then assign them here.</p>
        @else
            <fieldset class="perm-group">
                <legend>Assigned courses</legend>
                @foreach ($courses as $course)
                    <label class="perm">
                        <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" @checked(in_array($course->id, $chosenIds, true))>
                        <span>{{ $course->title }}</span>
                    </label>
                @endforeach
            </fieldset>
        @endif

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">{{ $moderator ? 'Save changes' : 'Add moderator' }}</button>
            <a class="btn btn-lg" href="{{ route('admin.moderators.index') }}">Cancel</a>
        </div>
    </form>
@endsection