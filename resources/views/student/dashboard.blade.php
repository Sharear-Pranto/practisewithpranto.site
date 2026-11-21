@extends('layouts.student')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <div>
            <h1>Hello, {{ $student->name }}</h1>
            <div class="muted">Your courses and learning tools.</div>
        </div>
    </div>

    <div class="card id-card">
        <div class="id-label">Your Student ID</div>
        <div class="id-value">{{ $student->student_id }}</div>
        <div class="muted small">Use it with your password to sign in. It is permanent and cannot be changed.</div>
    </div>

    @unless ($student->phone)
        <div class="alert alert-warn">
            <svg class="ic"><use href="#i-alert"/></svg>
            <div>Please <a href="{{ route('student.account') }}">add your phone number</a> so your account can be recovered if you forget your password.</div>
        </div>
    @endunless

    <div class="stat-grid">
        <div class="card stat"><div class="stat-value">{{ $practice['total'] }}</div><div class="muted">Questions practiced</div></div>
        <div class="card stat"><div class="stat-value">{{ $practice['accuracy'] }}%</div><div class="muted">Practice accuracy</div></div>
        <a class="card stat" href="{{ route('student.practice') }}" style="text-decoration: none;"><div class="stat-value" style="font-size: 20px;">MCQ practice</div><div class="muted small">Start now</div></a>
        <a class="card stat" href="{{ route('student.questions') }}" style="text-decoration: none;"><div class="stat-value" style="font-size: 20px;">Q&amp;A</div><div class="muted small">Questions with answers</div></a>
        <a class="card stat" href="{{ route('student.progress') }}" style="text-decoration: none;"><div class="stat-value" style="font-size: 20px;">Progress</div><div class="muted small">Chapter by chapter</div></a>
    </div>

    <h2>My courses</h2>
    @forelse ($courses as $course)
        <div class="card">
            <div class="page-head" style="margin: 0;">
                <div>
                    <h2 style="margin: 0;">{{ $course->title }}</h2>
                    @if ($course->description)
                        <div class="muted small">{{ $course->description }}</div>
                    @endif
                    <div class="muted small">{{ $course->chapters->pluck('subject_id')->unique()->count() }} subject(s) &middot; {{ $course->chapters->count() }} chapter(s)</div>
                </div>
                <div class="row-actions">
                    <a class="btn" href="{{ route('student.questions', ['course_id' => $course->id]) }}">Questions</a>
                    <a class="btn" href="{{ route('student.practice', ['course_id' => $course->id]) }}">Practice</a>
                    <a class="btn btn-primary" href="{{ route('student.course', $course) }}">Open course</a>
                </div>
            </div>
        </div>
    @empty
        <div class="card empty">You are not enrolled in any course yet. Please ask the administrator to give you access and tell them your Student ID.</div>
    @endforelse

    <div class="stat-grid">
        <a class="card stat" href="{{ route('student.exams') }}" style="text-decoration: none;"><div class="stat-value" style="font-size: 20px;">Examinations</div><div class="muted small">Upcoming, ongoing, completed</div></a>
        <a class="card stat" href="{{ route('student.results') }}" style="text-decoration: none;"><div class="stat-value" style="font-size: 20px;">Results</div><div class="muted small">Marks and answer review</div></a>
    </div>
@endsection