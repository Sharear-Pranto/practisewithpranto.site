@extends('layouts.student')
@section('title', 'MCQ practice')
@section('content')
    <div class="page-head">
        <div>
            <h1>MCQ practice</h1>
            <div class="muted">Choose a course and chapters, then answer one question at a time.</div>
        </div>
        <a class="btn" href="{{ route('student.progress') }}">My progress</a>
    </div>

    @if ($resume)
        <div class="card resume-card">
            <div>
                <strong>Continue where you left off</strong>
                <div class="muted small">{{ $resume['answered'] }} answered &middot; {{ $resume['correct'] }} correct &middot; started {{ \App\Support\DateFmt::stamp($resume['started']) }}</div>
                <div class="muted small">Starting a new practice below closes this one. Your answers stay in your progress.</div>
            </div>
            <a class="btn btn-primary" href="{{ route('student.practice.run') }}">Continue</a>
        </div>
    @endif

    @if (empty($payload['courses']))
        <div class="card empty">You are not enrolled in any open course, so there is nothing to practise yet. Please ask your teacher or the administrator to give you access, and tell them your Student ID.</div>
    @else
        <form id="practice-setup" class="pr-setup" method="POST" action="{{ route('student.practice.start') }}">
            @csrf
            <input type="hidden" name="course_id" id="course-input" value="">
            <div id="hidden-inputs"></div>

            <section class="step">
                <h2><span class="step-no">1</span> Choose a course</h2>
                <div id="course-list" class="pick-cards"></div>
            </section>

            <section class="step" id="step-chapters" hidden>
                <h2><span class="step-no">2</span> Choose chapters</h2>
                <div class="pick-toolbar">
                    <button type="button" class="btn btn-sm" id="sel-all">Select all</button>
                    <button type="button" class="btn btn-sm" id="sel-none">Select none</button>
                    <span class="muted small" id="sel-count"></span>
                </div>
                <div id="chapter-list"></div>
            </section>

            <section class="step" id="step-options" hidden>
                <h2><span class="step-no">3</span> Options</h2>
                <div class="pr-options">
                    <label class="perm">
                        <input type="checkbox" name="only_new" value="1" @checked(old('only_new'))>
                        <span>Only questions I haven't answered correctly yet</span>
                    </label>
                    <div class="field">
                        <label>Difficulty</label>
                        <div class="segmented">
                            @foreach (['' => 'Any', 'easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $text)
                                <label class="seg"><input type="radio" name="difficulty" value="{{ $value }}" @checked((string) old('difficulty', '') === (string) $value)><span>{{ $text }}</span></label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <div class="pr-startbar">
                <button type="submit" class="btn btn-primary btn-lg" id="start-btn" disabled>Choose chapters to start</button>
            </div>
        </form>
    @endif

    <script type="application/json" id="practice-data">@json($payload)</script>

    @push('scripts')
        <script defer src="{{ asset('js/practice-setup.js') }}?v={{ file_exists(public_path('js/practice-setup.js')) ? filemtime(public_path('js/practice-setup.js')) : 0 }}"></script>
    @endpush
@endsection