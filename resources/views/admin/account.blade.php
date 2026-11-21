@extends('layouts.app')
@section('title', 'My account')
@section('content')
    <div class="page-head">
        <div>
            <h1>My account</h1>
            <div class="muted">{{ ucfirst($user->role) }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.account.update') }}" class="card" style="max-width: 640px;">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required>
        </div>

        <div class="field">
            <label for="email">Email</label>
            @if ($user->isAdmin())
                <input type="text" id="email" name="email" value="{{ old('email', $user->email) }}" inputmode="email" autocomplete="username" required>
            @else
                <input type="text" id="email" value="{{ $user->email }}" disabled>
                <p class="hint">Only the Admin can change a sign-in email.</p>
            @endif
        </div>

        <div class="field">
            <label for="new_password">New password (leave empty to keep the current one)</label>
            <input type="password" id="new_password" name="new_password" autocomplete="new-password">
            <p class="hint">At least 8 characters, with letters and numbers. Changing it signs you out on other devices.</p>
        </div>

        <div class="field">
            <label for="new_password_confirmation">Confirm new password</label>
            <input type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password">
        </div>

        <hr>

        <div class="field">
            <label for="current_password">Current password (required to save any change)</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary">Save changes</button>
    </form>
@endsection