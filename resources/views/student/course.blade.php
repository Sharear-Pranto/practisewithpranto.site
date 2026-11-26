@extends('layouts.student')
@section('title', $course->title)
@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $course->title }}</h1>
            @if ($course->description)
                <div class="muted">{{ $course->description }}</div>
            @endif
            @include('student._course-validity', ['course' => $course])
        </div>
        <a class="btn" href="{{ route('student.dashboard') }}">Back to dashboard</a>
    </div>

    @forelse ($sections as $section)
        <section class="card chap-card">
            <h2>Class {{ $section['subject']->class_level }} - {{ $section['subject']->name }}</h2>

            @foreach ($section['groups'] as $group)
                @if ($group['multi'])
                    <details class="chap-group">
                        <summary>{{ $group['title'] }}</summary>
                        <div class="chap-parts">
                            @foreach ($group['parts'] as $part)
                                <div class="chap-part">
                                    <span class="chap-part-name"><span class="chap-part-label">{{ $part['label'] }}</span></span>
                                    <span class="chap-actions">
                                        <a class="btn btn-sm btn-primary" href="{{ route('student.practice', ['course_id' => $course->id, 'chapter_id' => $part['id']]) }}">Practice</a>
                                        <a class="btn btn-sm" href="{{ route('student.questions', ['course_id' => $course->id, 'chapter_id' => $part['id']]) }}">Q&amp;A</a>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </details>
                @else
                    @php $only = $group['parts'][0]; @endphp
                    <div class="chap-row">
                        <span>{{ $group['title'] }}</span>
                        <span class="chap-actions">
                            <a class="btn btn-sm btn-primary" href="{{ route('student.practice', ['course_id' => $course->id, 'chapter_id' => $only['id']]) }}">Practice</a>
                            <a class="btn btn-sm" href="{{ route('student.questions', ['course_id' => $course->id, 'chapter_id' => $only['id']]) }}">Q&amp;A</a>
                        </span>
                    </div>
                @endif
            @endforeach
        </section>
    @empty
        <div class="card empty">This course has no chapters yet. Please check again later.</div>
    @endforelse
@endsection