@extends('layouts.student')
@section('title', 'MCQ practice')
@section('content')
    <div id="practice-run">
        <div class="pr-top">
            <div>
                <h1 class="pr-title">MCQ practice</h1>
                <div class="pr-totals" id="pr-totals" aria-live="polite"></div>
            </div>
            <div class="pr-top-actions">
                <button type="button" class="btn btn-sm pr-nav-toggle" id="pr-nav-toggle" aria-expanded="false" aria-controls="pr-nav">Questions</button>
                <form method="POST" action="{{ route('student.practice.finish') }}" onsubmit="return confirm('End this practice? Your answers are already saved.');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">End practice</button>
                </form>
            </div>
        </div>

        <div class="pr-grid">
            <div class="pr-main">
                <article class="mcq-card" id="pr-card" aria-live="polite">
                    <span class="sx-skel sx-skel-line short"></span>
                    <span class="sx-skel sx-skel-line"></span>
                    <span class="sx-skel sx-skel-line"></span>
                    <span class="sx-skel sx-skel-block"></span>
                    <span class="sx-skel sx-skel-block"></span>
                </article>
                <div class="pr-notice" id="pr-notice" hidden></div>
                <div class="pr-bar" id="pr-bar"></div>
            </div>

            <aside class="pr-nav" id="pr-nav" aria-label="Question list">
                <h3>Questions</h3>
                <div class="pr-chips" id="pr-chips"></div>
                <div class="pr-legend">
                    <span><i class="l-correct"></i>Correct</span>
                    <span><i class="l-wrong"></i>Wrong</span>
                    <span><i></i>Not answered</span>
                    <span><i class="l-flag"></i>Marked</span>
                </div>
            </aside>
        </div>
    </div>

    @include('student._math')

    <script type="application/json" id="practice-run-data">@json($payload)</script>

    @push('scripts')
        <script defer src="{{ asset('js/practice-run.js') }}?v={{ file_exists(public_path('js/practice-run.js')) ? filemtime(public_path('js/practice-run.js')) : 0 }}"></script>
    @endpush
@endsection