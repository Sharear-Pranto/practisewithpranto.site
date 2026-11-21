@extends('layouts.app')
@section('title', 'Questions')

@push('head')
    <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    <script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script>
    <script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script>
    <style>
        .filters { grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); }
        @media (max-width: 900px) { .filters { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 520px) { .filters { grid-template-columns: 1fr; } }
    </style>
@endpush

@section('content')
    @php $selectedSubject = (string) request('subject_id'); @endphp

    <div class="page-head">
        <h1>Questions <span class="badge">{{ $questions->total() }}</span></h1>
        <div class="row-actions">
            <a class="btn btn-primary" @cannot('questions.manage') hidden @endcannot href="{{ url('/questions/create') }}"><svg class="ic"><use href="#i-plus"/></svg> Add MCQ</a>
            <a class="btn btn-primary" @cannot('questions.manage') hidden @endcannot href="{{ url('/questions/create-cq') }}"><svg class="ic"><use href="#i-plus"/></svg> Add CQ</a>
            <a class="btn btn-primary" @cannot('questions.manage') hidden @endcannot href="{{ url('/questions/create-sq') }}"><svg class="ic"><use href="#i-plus"/></svg> Add SQ</a>
        </div>
    </div>

    @if ($note)
        <div class="alert alert-warn">{{ $note }}</div>
    @endif

    <form method="GET" action="{{ url('/questions') }}" class="card filters">
        <div class="field">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Search question text">
        </div>
        <div class="field">
            <label for="id">Question ID</label>
            <input type="text" id="id" name="id" value="{{ request('id') }}" inputmode="numeric" placeholder="e.g. 42">
        </div>
        <div class="field">
            <label for="kind">Type</label>
            <select id="kind" name="kind">
                <option value="">All</option>
                <option value="mcq" @selected(request('kind') === 'mcq')>All MCQ</option>
                <option value="1" @selected(request('kind') === '1')>MCQ Type 1</option>
                <option value="2" @selected(request('kind') === '2')>MCQ Type 2</option>
                <option value="3" @selected(request('kind') === '3')>MCQ Type 3</option>
                <option value="cq" @selected(request('kind') === 'cq')>CQ</option>
                <option value="sq" @selected(request('kind') === 'sq')>SQ</option>
            </select>
        </div>
        <div class="field">
            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id">
                <option value="">All subjects</option>
                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}" @selected($selectedSubject === (string) $s->id)>Class {{ $s->class_level }} - {{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="chapter_id">Chapter</label>
            <select id="chapter_id" name="chapter_id">
                <option value="">All chapters</option>
                @foreach ($subjects as $s)
                    @if ($selectedSubject === '')
                        <optgroup label="Class {{ $s->class_level }} - {{ $s->name }}">
                            @foreach ($s->chapters as $c)
                                <option value="{{ $c->id }}" @selected((string) request('chapter_id') === (string) $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </optgroup>
                    @elseif ($selectedSubject === (string) $s->id)
                        @foreach ($s->chapters as $c)
                            <option value="{{ $c->id }}" @selected((string) request('chapter_id') === (string) $c->id)>{{ $c->name }}</option>
                        @endforeach
                    @endif
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="course_id">Course</label>
            <select id="course_id" name="course_id">
                <option value="">All courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty">
                <option value="">Any</option>
                @foreach (\App\Models\Question::DIFFICULTIES as $dKey => $dLabel)
                    <option value="{{ $dKey }}" @selected(request('difficulty') === $dKey)>{{ $dLabel }}</option>
                @endforeach
            </select>
        </div>
        <div class="row-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a class="btn" href="{{ url('/questions') }}">Reset</a>
        </div>
    </form>

    @forelse ($questions as $question)
        @include('questions._item', ['question' => $question])
    @empty
        <div class="card empty">No questions found.</div>
    @endforelse

    @if ($questions->hasPages())
        <div class="pager">
            @if ($questions->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $questions->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $questions->currentPage() }} of {{ $questions->lastPage() }}</span>
            @if ($questions->hasMorePages())
                <a class="btn btn-sm" href="{{ $questions->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif
@endsection

@push('scripts')
@php
    $subjectData = $subjects->map(fn ($s) => [
        'id'       => $s->id,
        'label'    => 'Class ' . $s->class_level . ' - ' . $s->name,
        'chapters' => $s->chapters->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values(),
    ])->values();
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function () {
        renderMathInElement(document.body, {
            delimiters: [
                {left: '$$', right: '$$', display: true},
                {left: '$', right: '$', display: false}
            ]
        });
    });
</script>

<script>
    document.addEventListener('click', function (e) {
        var button = e.target.closest ? e.target.closest('.view-answer') : null;

        if (!button) { return; }

        var box = document.getElementById(button.getAttribute('data-target'));

        if (!box) { return; }

        box.hidden = !box.hidden;
        button.textContent = box.hidden ? 'View Answer' : 'Hide Answer';
    });
</script>

<script>
    // the Chapter list shows only the chapters of the chosen subject
    (function () {
        var subjects = @json($subjectData);
        var subjectSelect = document.getElementById('subject_id');
        var chapterSelect = document.getElementById('chapter_id');

        if (!subjectSelect || !chapterSelect) { return; }

        function rebuild() {
            var current = chapterSelect.value;
            var subjectId = subjectSelect.value;
            var all = document.createElement('option');

            chapterSelect.innerHTML = '';
            all.value = '';
            all.textContent = 'All chapters';
            chapterSelect.appendChild(all);

            subjects.forEach(function (subject) {
                if (subjectId && String(subject.id) !== subjectId) { return; }

                var parent = chapterSelect;

                if (!subjectId) {
                    parent = document.createElement('optgroup');
                    parent.label = subject.label;
                    chapterSelect.appendChild(parent);
                }

                subject.chapters.forEach(function (chapter) {
                    var option = document.createElement('option');
                    option.value = chapter.id;
                    option.textContent = chapter.name;
                    if (String(chapter.id) === current) { option.selected = true; }
                    parent.appendChild(option);
                });
            });
        }

        subjectSelect.addEventListener('change', rebuild);
    })();
</script>
@endpush