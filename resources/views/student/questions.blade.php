@extends('layouts.student')
@section('title', 'Questions and answers')
@section('content')
    <div class="page-head">
        <div>
            <h1>Questions and answers</h1>
            <div class="muted">The questions of your courses, with their answers.</div>
        </div>
        <a class="btn btn-primary" href="{{ route('student.practice') }}"><svg class="ic"><use href="#i-zap"/></svg> Practice MCQs</a>
    </div>

    <form method="GET" action="{{ route('student.questions') }}" class="card filters" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));">
        <div class="field">
            <label for="course_id">Course</label>
            <select id="course_id" name="course_id">
                <option value="">All my courses</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id">
                <option value="">All subjects</option>
                @foreach ($tree as $subject)
                    <option value="{{ $subject['id'] }}" @selected((string) request('subject_id') === (string) $subject['id'])>{{ $subject['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="chapter_id">Chapter</label>
            <select id="chapter_id" name="chapter_id">
                <option value="">All chapters</option>
                @foreach ($tree as $subject)
                    @if (!request('subject_id') || (string) request('subject_id') === (string) $subject['id'])
                        @foreach ($subject['chapters'] as $chapter)
                            <option value="{{ $chapter['id'] }}" @selected((string) request('chapter_id') === (string) $chapter['id'])>{{ $chapter['name'] }}</option>
                        @endforeach
                    @endif
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">All types</option>
                <option value="mcq" @selected(request('type') === 'mcq')>MCQ</option>
                <option value="cq" @selected(request('type') === 'cq')>CQ</option>
                <option value="sq" @selected(request('type') === 'sq')>SQ</option>
            </select>
        </div>
        <div class="row-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a class="btn" href="{{ route('student.questions') }}">Reset</a>
        </div>
    </form>

    @forelse ($questions as $question)
        @include('student._card', ['question' => $question])
    @empty
        <div class="card empty">No questions found. Questions appear here when you are enrolled in a course that has chapters with questions.</div>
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

    @include('student._math')
    @push('scripts')
    <script>
        (function () {
            var tree = @json($tree);
            var subjectSelect = document.getElementById('subject_id');
            var chapterSelect = document.getElementById('chapter_id');

            // the chapter list shows only the chapters of the chosen subject
            subjectSelect.addEventListener('change', function () {
                var subjectId = subjectSelect.value;
                var current = chapterSelect.value;
                var all = document.createElement('option');

                chapterSelect.innerHTML = '';
                all.value = '';
                all.textContent = 'All chapters';
                chapterSelect.appendChild(all);

                tree.forEach(function (subject) {
                    if (subjectId && String(subject.id) !== subjectId) { return; }

                    subject.chapters.forEach(function (chapter) {
                        var option = document.createElement('option');
                        option.value = chapter.id;
                        option.textContent = chapter.name;
                        if (String(chapter.id) === current) { option.selected = true; }
                        chapterSelect.appendChild(option);
                    });
                });
            });
        })();
    </script>
    @endpush
@endsection