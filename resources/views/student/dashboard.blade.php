@extends('layouts.student')
@section('title', 'Dashboard')
@section('content')
    @php
        $first = trim(explode(' ', trim((string) $student->name))[0] ?? '') ?: $student->name;
    @endphp

    <section class="dash-hero">
        <div>
            <p class="dash-hello">Hello, {{ $first }}</p>
            <h1 class="dash-title">Ready to practise?</h1>
        </div>

        <button type="button" class="id-chip" data-copy="{{ $student->student_id }}" data-copy-label="Student ID copied" title="Tap to copy your Student ID">
            <span class="id-chip-label">Student ID</span>
            <span class="id-chip-value">{{ $student->student_id }}</span>
            <span class="id-chip-hint"><svg class="ic"><use href="#i-check"/></svg> Tap to copy</span>
        </button>
    </section>

    @unless ($student->phone)
        <div class="alert alert-warn">
            <svg class="ic"><use href="#i-alert"/></svg>
            <div>Please <a href="{{ route('student.account') }}">add your phone number</a> so your account can be recovered if you forget your password.</div>
        </div>
    @endunless

    <nav class="quick-grid" aria-label="Quick links">
        <a class="quick-tile" href="{{ route('student.practice') }}">
            <span class="quick-ic"><svg class="ic"><use href="#i-zap"/></svg></span>
            <span class="quick-name">MCQ practice</span>
            <span class="quick-sub">One question at a time</span>
        </a>
        <a class="quick-tile" href="{{ route('student.questions') }}">
            <span class="quick-ic"><svg class="ic"><use href="#i-book"/></svg></span>
            <span class="quick-name">Q&amp;A</span>
            <span class="quick-sub">Questions with answers</span>
        </a>
        <a class="quick-tile" href="{{ route('student.exams') }}">
            <span class="quick-ic"><svg class="ic"><use href="#i-clock"/></svg></span>
            <span class="quick-name">Exams</span>
            <span class="quick-sub">Upcoming and ongoing</span>
        </a>
        <a class="quick-tile" href="{{ route('student.results') }}">
            <span class="quick-ic"><svg class="ic"><use href="#i-check"/></svg></span>
            <span class="quick-name">Results</span>
            <span class="quick-sub">Marks and review</span>
        </a>
    </nav>

    <h2 class="section-title">My courses</h2>

    @forelse ($courses as $course)
        <article class="course-card">
            <div class="course-card-main">
                <h3>{{ $course->title }}</h3>
                @if ($course->description)
                    <p class="course-desc">{{ $course->description }}</p>
                @endif
                @include('student._course-validity', ['course' => $course])
            </div>
            <div class="course-card-actions">
                <a class="btn btn-primary" href="{{ route('student.course', $course) }}">Open course</a>
                <a class="btn" href="{{ route('student.practice', ['course_id' => $course->id]) }}">Practice</a>
            </div>
        </article>
    @empty
        <div class="card empty">
            @if (($lockedCourses ?? collect())->isNotEmpty())
                None of your courses is open right now. See the list below.
            @else
                You are not enrolled in any course yet. Please ask your teacher or the administrator to give you access, and tell them your Student ID.
            @endif
        </div>
    @endforelse

    @include('student._locked-courses', ['locked' => $lockedCourses ?? collect()])

    <a class="progress-strip" href="{{ route('student.progress') }}">
        <span>
            <span class="muted small">Your practice</span><br>
            <strong>{{ $practice['total'] }}</strong> answered &middot; <strong>{{ $practice['accuracy'] }}%</strong> correct
        </span>
        <span class="btn btn-sm">See progress</span>
    </a>
@endsection