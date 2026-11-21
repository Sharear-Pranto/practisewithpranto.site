@extends('layouts.student')
@section('title', 'MCQ practice')
@section('content')
    <div class="card empty" style="max-width: 640px; margin: 0 auto;">
        <h1>That is all for now</h1>
        <p>You went through every question in this selection ({{ $practiced }} answered). Choose other options to keep practising, or look at how you are doing.</p>
        <p>
            <a class="btn btn-primary" href="{{ route('student.practice') }}">Choose other questions</a>
            <a class="btn" href="{{ route('student.progress') }}">My progress</a>
        </p>
    </div>
@endsection