@extends('layouts.student')
@section('title', 'MCQ practice')
@section('content')
    <div class="page-head">
        <div>
            <h1>MCQ practice</h1>
            <div class="muted">Answer one question at a time and see the result straight away.</div>
        </div>
        <a class="btn" href="{{ route('student.progress') }}">My progress</a>
    </div>

    @if ($courses->isEmpty())
        <div class="card empty">You are not enrolled in any active course yet, so there is nothing to practise. Please ask the administrator to give you access and tell them your Student ID.</div>
    @else
        <form method="POST" action="{{ route('student.practice.start') }}" class="card" style="max-width: 720px;">
            @csrf

            <div class="field">
                <label for="course_id">Course</label>
                <select id="course_id" name="course_id">
                    <option value="">All my courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $wanted['course'] === (string) $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="subject_id">Subject</label>
                    <select id="subject_id" name="subject_id"></select>
                </div>
                <div class="field">
                    <label for="chapter_id">Chapter</label>
                    <select id="chapter_id" name="chapter_id"></select>
                </div>
            </div>

            <div class="field">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    <option value="">Any difficulty</option>
                    @foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('difficulty') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <label class="perm" style="margin-bottom: 16px;">
                <input type="checkbox" name="only_new" value="1" @checked(old('only_new'))>
                <span>Only questions I have not answered correctly yet</span>
            </label>

            <button type="submit" class="btn btn-primary btn-lg"><svg class="ic"><use href="#i-zap"/></svg> Start practice</button>
        </form>
    @endif

    @push('scripts')
    <script>
        (function () {
            var chapters = @json($chapters);
            var wantedSubject = @json((string) $wanted['subject']);
            var wantedChapter = @json((string) $wanted['chapter']);
            var courseSelect = document.getElementById('course_id');
            var subjectSelect = document.getElementById('subject_id');
            var chapterSelect = document.getElementById('chapter_id');

            if (!courseSelect) { return; }

            function visible() {
                var course = parseInt(courseSelect.value, 10);

                return chapters.filter(function (c) { return !course || c.courses.indexOf(course) !== -1; });
            }

            function fill(select, firstLabel, items, current) {
                select.innerHTML = '';

                var all = document.createElement('option');
                all.value = '';
                all.textContent = firstLabel;
                select.appendChild(all);

                items.forEach(function (item) {
                    var option = document.createElement('option');
                    option.value = item.value;
                    option.textContent = item.label;
                    if (String(item.value) === String(current)) { option.selected = true; }
                    select.appendChild(option);
                });
            }

            function fillSubjects(current) {
                var seen = {};
                var items = [];

                visible().forEach(function (c) {
                    if (!seen[c.subject_id]) {
                        seen[c.subject_id] = true;
                        items.push({ value: c.subject_id, label: c.subject });
                    }
                });

                fill(subjectSelect, 'All subjects', items, current);
            }

            function fillChapters(current) {
                var subject = subjectSelect.value;
                var items = visible()
                    .filter(function (c) { return !subject || String(c.subject_id) === subject; })
                    .map(function (c) { return { value: c.id, label: c.name }; });

                fill(chapterSelect, 'All chapters', items, current);
            }

            courseSelect.addEventListener('change', function () { fillSubjects(''); fillChapters(''); });
            subjectSelect.addEventListener('change', function () { fillChapters(''); });

            fillSubjects(wantedSubject);
            fillChapters(wantedChapter);
        })();
    </script>
    @endpush
@endsection