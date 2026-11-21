@extends('layouts.auth')
@section('title', 'Sign in')
@section('content')
    <div class="card">
        <h1>Sign in</h1>
        <p class="muted">Admin and moderator access.</p>
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}" inputmode="email" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Sign in</button>
        </form>
    </div>
@endsection