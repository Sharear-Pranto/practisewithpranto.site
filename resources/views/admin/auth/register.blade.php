@extends('layouts.auth')
@section('title', 'Create the Admin account')
@section('content')
    <div class="card">
        <h1>Create the Admin account</h1>
        <p class="muted">No Admin exists yet. Create it now with an email and a password. This page closes permanently after the first registration.</p>
        <form method="POST" action="{{ route('admin.register.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}" inputmode="email" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
                <p class="hint">At least 8 characters, with letters and numbers.</p>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Create Admin account</button>
        </form>
    </div>
@endsection