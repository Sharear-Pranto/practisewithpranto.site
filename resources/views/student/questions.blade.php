@extends('layouts.student')
@section('title', 'Questions and answers')
@section('content')
    @include('student._katex')

    <div class="page-head">
        <div>
            <h1>Questions &amp; answers</h1>
            <div class="muted">All the questions of a course on one page, with their answers.</div>
        </div>
        <a class="btn btn-primary" href="{{ route('student.practice') }}"><svg class="ic"><use href="#i-zap"/></svg> Practice MCQs</a>
    </div>

    @if ($courses->isEmpty())
        <div class="card empty">You are not enrolled in any open course yet. Please ask your teacher or the administrator to give you access, and tell them your Student ID.</div>
    @else
        <form id="qa-filter" class="card qa-filter" method="GET" action="{{ route('student.questions') }}">
            <div class="field">
                <label for="qa-course">Course</label>
                <select id="qa-course" name="course_id">
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}" @selected($course && $course->id === $c->id)>{{ $c->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="qa-chapter">Chapter</label>
                <select id="qa-chapter" name="chapter">
                    <option value="">All chapters</option>
                    @foreach ($chapterOptions as $section)
                        <optgroup label="{{ $section['label'] }}">
                            @foreach ($section['options'] as $option)
                                <option value="{{ $option['value'] }}" @selected($token === $option['value'])>{{ $option['label'] }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Show</button>
        </form>

        <div class="qa-bar-main">
            <div class="qa-chips" role="group" aria-label="Question type">
                <button type="button" class="qa-chip" data-type="" aria-pressed="true">All</button>
                <button type="button" class="qa-chip" data-type="mcq" aria-pressed="false">MCQ</button>
                <button type="button" class="qa-chip" data-type="cq" aria-pressed="false">CQ</button>
                <button type="button" class="qa-chip" data-type="sq" aria-pressed="false">SQ</button>
            </div>
            <label class="qa-search">
                <span class="sx-sr">Search these questions</span>
                <input type="search" id="qa-search" placeholder="Search these questions" autocomplete="off">
            </label>
        </div>

        <div class="qa-extra">
            <select id="qa-jump" aria-label="Jump to a chapter">
                <option value="">Jump to a chapter...</option>
                @foreach ($jump as $target)
                    <option value="{{ $target['id'] }}">{{ $target['title'] }}</option>
                @endforeach
            </select>
            <label class="qa-switch">
                <input type="checkbox" id="qa-answers" checked>
                <span class="qa-switch-ui"></span>
                <span>Show answers</span>
            </label>
            <span class="qa-count muted small" id="qa-count">{{ $total }} {{ $total === 1 ? 'question' : 'questions' }}</span>
        </div>

        <div id="qa-list" class="qa-list">
            @foreach ($sections as $section)
                <section class="qa-section">
                    <h2 class="qa-section-title">{{ $section['label'] }}</h2>
                    @foreach ($section['groups'] as $group)
                        <div class="qa-group" id="{{ $group['id'] }}">
                            <h3 class="qa-group-title">{{ $group['title'] }}</h3>
                            @foreach ($group['questions'] as $q)
                                @include('student._qa-card', ['q' => $q, 'partLabels' => $partLabels])
                            @endforeach
                        </div>
                    @endforeach
                </section>
            @endforeach
        </div>

        <div class="card empty" id="qa-empty" @if ($total > 0) hidden @endif>
            @if ($total === 0)
                There are no questions in this selection yet. Try another chapter, or check again later.
            @else
                No question matches. Try another word, or choose All.
            @endif
        </div>

        <button type="button" class="qa-top" id="qa-top" aria-label="Back to the top"><svg class="ic"><use href="#i-chevron-up"/></svg></button>
    @endif

    @push('scripts')
        <script defer src="{{ asset('js/student-qa.js') }}?v={{ file_exists(public_path('js/student-qa.js')) ? filemtime(public_path('js/student-qa.js')) : 0 }}"></script>
    @endpush
@endsection