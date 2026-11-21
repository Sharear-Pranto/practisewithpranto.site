@extends('layouts.auth')
@section('title', 'Forgot password')
@section('content')
    <div class="card">
        <h1>Forgot your password?</h1>
        <p class="muted">Enter your Student ID, your phone number, or your verified recovery email. We send a 6-digit code to your verified recovery email, or to your registered phone number if you have no recovery email.</p>
        <form method="POST" action="{{ route('student.forgot.send') }}">
            @csrf
            <div class="field">
                <label for="identifier">Student ID, phone number or recovery email</label>
                <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Send code</button>
        </form>
        <p class="small" style="margin-top: 14px;"><a href="{{ route('student.reset') }}">I already have a code</a></p>
        <p class="small"><a href="{{ route('student.login') }}">Back to sign in</a></p>
    </div>
@endsection