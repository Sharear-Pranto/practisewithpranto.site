@extends('layouts.auth')
@section('title', 'Welcome')
@section('content')
    <div class="card" style="text-align: center;">
        <h1>Welcome</h1>
        <p class="muted">Choose how you want to continue.</p>
        <p><a class="btn btn-primary btn-lg" style="width: 100%;" href="{{ route('student.login') }}">Student sign in</a></p>
        <p><a class="btn btn-lg" style="width: 100%;" href="{{ route('student.register') }}">New student? Register</a></p>
        <hr>
        <p class="small muted"><a href="{{ url('/admin') }}">Admin and moderator sign in</a></p>
    </div>
@endsection