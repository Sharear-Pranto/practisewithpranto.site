@extends('layouts.student')
@section('title', $course->title)
@section('content')
    @php
        $a = $course->availability();
        $left = $course->starts_at ? max(0, $course->starts_at->getTimestamp() - now()->getTimestamp()) : 0;
    @endphp

    <div class="card empty" style="max-width: 640px; margin: 0 auto;">
        <h1>{{ $course->title }}</h1>

        @if ($a['key'] === 'upcoming')
            <p>This course has not started yet. It opens on <strong>{{ \App\Support\DateFmt::stamp($course->starts_at) }}</strong>.</p>
            <p>Opens in <span class="countdown-pill" data-countdown data-remaining="{{ $left }}" data-reload="1">...</span></p>
        @else
            <p>This course ended on <strong>{{ \App\Support\DateFmt::stamp($course->ends_at) }}</strong>, so it is no longer available.</p>
        @endif

        <p class="muted small">Your results and past examination records are still available. Please contact your teacher or the administrator if you need access again.</p>

        <p>
            <a class="btn btn-primary" href="{{ route('student.dashboard') }}">Back to dashboard</a>
            <a class="btn" href="{{ route('student.results') }}">My results</a>
        </p>
    </div>
@endsection