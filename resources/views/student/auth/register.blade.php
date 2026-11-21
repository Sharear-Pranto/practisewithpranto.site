@extends('layouts.auth')
@section('title', 'Student registration')
@section('content')
    <div class="card">
        <h1>Create your student account</h1>
        <p class="muted">Register with your mobile number. You will get a Student ID to sign in with.</p>
        <form method="POST" action="{{ route('student.register.store') }}">
            @csrf
            <div class="field">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus>
            </div>
            <div class="field">
                <label for="phone">Mobile number</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" autocomplete="tel" placeholder="01712345678" required>
                <p class="hint">A Bangladesh number, such as 01712345678 or +8801712345678.</p>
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
            <button type="submit" class="btn btn-primary btn-lg">Register</button>
        </form>
        <p class="small muted" style="margin-top: 14px;">Already registered? <a href="{{ route('student.login') }}">Sign in</a></p>
    </div>
@endsection