@extends('layouts.auth')
@section('title', 'Student sign in')
@section('content')
    <div class="card">
        <h1>Student sign in</h1>
        <form method="POST" action="{{ route('student.login.store') }}">
            @csrf
            <div class="field">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}" inputmode="numeric" autocomplete="username" required autofocus>
                <p class="hint">The 8-digit number you received when you registered.</p>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Sign in</button>
        </form>
        <p class="small" style="margin-top: 14px;"><a href="{{ route('student.forgot') }}">Forgot your password?</a></p>
        <p class="small muted">New here? <a href="{{ route('student.register') }}">Create an account</a></p>
    </div>
@endsection