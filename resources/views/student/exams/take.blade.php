@extends('layouts.exam')
@section('title', $version->title)
@section('content')
    @php
        $perQuestion = rtrim(rtrim(number_format($version->marks_per_question, 2), '0'), '.');
        $labels = \App\Support\Bangla::OPTION_LABELS;
    @endphp

    <div class="exam-bar" id="exam-bar">
        <div class="exam-title">{{ $version->title }}</div>
        <div id="save-status" class="small muted" aria-live="polite">All answers are saved</div>
        <div id="timer" class="exam-timer" aria-label="Time left">--:--</div>
        <button type="button" id="submit-btn" class="btn btn-primary"><span class="hide-sm">Submit examination</span><span class="show-sm">Submit</span></button>
    </div>

    <div id="stopped" class="exam-overlay" hidden>
        <div class="card" style="max-width: 460px; text-align: center;">
            <h2>This examination cannot continue here</h2>
            <p id="stopped-text">It is open in another browser or device.</p>
            <a class="btn btn-primary" href="{{ route('student.exams.show', $exam) }}">Back</a>
        </div>
    </div>

    <div class="ex-layout">
        <div class="ex-main">
            @foreach ($questions as $i => $q)
                <article class="mcq-card ex-q" id="q-{{ $q['id'] }}" data-id="{{ $q['id'] }}" data-index="{{ $i }}">
                    <div class="mcq-head">
                        <span class="mcq-no">Question {{ $q['number'] }} <span class="ex-of">of {{ $total }}</span></span>
                        <span class="ex-head-right">
                            <span class="badge">{{ $perQuestion }} mark(s)</span>
                            <button type="button" class="mcq-flag" data-flag="{{ $q['id'] }}" aria-pressed="false"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 22V4"/><path d="M4 4h13l-2 4 2 4H4"/></svg><span>Mark for review</span></button>
                        </span>
                    </div>

                    @if ($q['group_context'])
                        <p class="mcq-context">{{ $q['group_context'] }}</p>
                    @endif
                    @if ($q['group_image'])
                        <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($q['group_image']) }}" alt="">
                    @endif
                    @if ($q['context'])
                        <p class="mcq-context">{{ $q['context'] }}</p>
                    @endif
                    @if ($q['image'])
                        <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($q['image']) }}" alt="">
                    @endif

                    <p class="mcq-text">{{ $q['text'] }}</p>

                    <div class="mcq-options" role="radiogroup" aria-label="Answers for question {{ $q['number'] }}">
                        @foreach ($q['options'] as $display => $text)
                            <button type="button" class="mcq-opt {{ $q['selected'] === $display ? 'is-selected' : '' }}" role="radio" aria-checked="{{ $q['selected'] === $display ? 'true' : 'false' }}" data-q="{{ $q['id'] }}" data-letter="{{ $display }}">
                                <span class="mcq-letter">{{ $labels[$display] }}</span>
                                <span class="mcq-body">{{ $text }}</span>
                            </button>
                        @endforeach
                    </div>

                    <button type="button" class="ex-clear" data-clear="{{ $q['id'] }}" @if ($q['selected'] === null) hidden @endif>Clear answer</button>
                </article>
            @endforeach

            <div class="card ex-finish">
                <h2>Finished?</h2>
                <p id="finish-text" class="muted"></p>
                <button type="button" class="btn btn-primary btn-lg" id="submit-bottom">Submit examination</button>
            </div>
        </div>

        <aside class="ex-nav" id="ex-nav" aria-label="Questions">
            <div class="ex-nav-head">
                <strong>Questions</strong>
                <span class="ex-counts" id="ex-counts"></span>
                <button type="button" class="btn btn-sm ex-nav-toggle" id="ex-nav-toggle" aria-expanded="false" aria-controls="ex-chips">All</button>
            </div>
            <div class="ex-chips" id="ex-chips">
                @foreach ($questions as $i => $q)
                    <button type="button" class="ex-chip" data-goto="{{ $q['id'] }}" aria-label="Go to question {{ $q['number'] }}">{{ $q['number'] }}</button>
                @endforeach
            </div>
            <div class="ex-legend">
                <span><i class="l-answered"></i>Answered</span>
                <span><i></i>Not answered</span>
                <span><i class="l-flag"></i>Marked for review</span>
            </div>
            <div class="ex-nav-actions">
                <button type="button" class="btn btn-sm" id="next-unanswered">Next unanswered</button>
            </div>
        </aside>
    </div>

    <form id="submit-form" method="POST" action="{{ route('student.exams.submit', $exam) }}">
        @csrf
        <input type="hidden" name="answers" id="answers-json" value="">
        <input type="hidden" name="auto" id="auto-flag" value="0">
    </form>

    <script type="application/json" id="exam-data">@json($config)</script>

    @push('scripts')
        <script defer src="{{ asset('js/exam.js') }}?v={{ file_exists(public_path('js/exam.js')) ? filemtime(public_path('js/exam.js')) : 0 }}"></script>
    @endpush
@endsection