@extends('layouts.auth')
@section('title', 'Choose a new password')
@section('content')
    <div class="card">
        <h1>Choose a new password</h1>
        <form method="POST" action="{{ route('student.reset.update') }}">
            @csrf
            <div class="field">
                <label for="identifier">Student ID, phone number or recovery email</label>
                <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}" required>
            </div>
            <div class="field">
                <label for="code">6-digit code</label>
                <input type="text" id="code" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required autofocus>
            </div>
            <div class="field">
                <label for="password">New password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
                <p class="hint">At least 8 characters, with letters and numbers.</p>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm new password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Change password</button>
        </form>
        <p class="small" style="margin-top: 14px;"><a href="{{ route('student.forgot') }}">Send me a new code</a></p>
    </div>
@endsection