@extends('layouts.app')
@section('title', $exam ? 'Edit examination' : 'New examination')
@section('content')
    @php
        $tz = config('display.timezone', 'Asia/Dhaka');
        $local = fn ($date) => $date ? $date->copy()->timezone($tz)->format('Y-m-d\TH:i') : '';
        $v = fn ($field, $default = '') => old($field, $exam ? $exam->{$field} : $default);
        $flag = fn ($field, $default = false) => (bool) old($field, $exam ? $exam->{$field} : $default);
    @endphp

    <div class="page-head">
        <h1>{{ $exam ? 'Edit examination' : 'New examination' }}</h1>
        <a class="btn" href="{{ $exam ? route('admin.exams.show', $exam) : route('admin.exams.index') }}">Cancel</a>
    </div>

    @if ($exam && $exam->status === 'published')
        <div class="alert alert-warn"><svg class="ic"><use href="#i-alert"/></svg><div>This examination is published. Changes are saved in the working copy only. Students keep getting the published version until you republish.</div></div>
    @endif

    <form method="POST" action="{{ $exam ? route('admin.exams.update', $exam) : route('admin.exams.store') }}" class="card">
        @csrf
        @if ($exam) @method('PUT') @endif

        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ $v('title') }}" maxlength="200" required>
        </div>

        <div class="field">
            <label for="instructions">Instructions for students (optional)</label>
            <textarea id="instructions" name="instructions" rows="4" maxlength="5000">{{ $v('instructions') }}</textarea>
        </div>

        <h2>Course, subject and chapters</h2>
        @if ($locked)
            <p class="muted small">The course and subject cannot change after the first publication. You can still change the chapters.</p>
        @endif
        <div class="grid-2">
            <div class="field">
                <label for="course_id">Course</label>
                <select id="course_id" name="course_id" @disabled($locked)>
                    <option value="">Choose a course</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $v('course_id') === (string) $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="subject_id">Subject</label>
                <select id="subject_id" name="subject_id" @disabled($locked)></select>
            </div>
        </div>
        <div class="field">
            <label>Chapters</label>
            <div class="chips" id="chapter-box"></div>
        </div>

        <h2>Schedule</h2>
        <p class="muted small">Times are in Bangladesh time. Students can only start between the start and the expiry time. A student who starts late gets less time, because the examination closes at the expiry time.</p>
        <div class="grid-2">
            <div class="field">
                <label for="starts_at">Starts at</label>
                <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $exam ? $local($exam->starts_at) : '') }}">
            </div>
            <div class="field">
                <label for="ends_at">Expires at</label>
                <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $exam ? $local($exam->ends_at) : '') }}">
            </div>
        </div>
        <div class="field" style="max-width: 260px;">
            <label for="duration_minutes">Duration (minutes)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" min="1" max="720" value="{{ $v('duration_minutes') }}">
        </div>

        <h2>Marks</h2>
        <div class="field">
            <label>Set the marks by</label>
            <div class="segmented">
                <label class="seg"><input type="radio" name="marks_mode" value="per_question" @checked($v('marks_mode', 'per_question') === 'per_question')><span>Marks per question</span></label>
                <label class="seg"><input type="radio" name="marks_mode" value="total" @checked($v('marks_mode', 'per_question') === 'total')><span>Total marks</span></label>
            </div>
        </div>
        <div class="field" style="max-width: 260px;">
            <label for="marks_value">Marks</label>
            <input type="number" id="marks_value" name="marks_value" min="0.01" step="0.01" value="{{ $v('marks_value', 1) }}" required>
            <p class="hint">The other value is calculated from the number of questions.</p>
        </div>

        <label class="perm"><input type="checkbox" name="negative_marking" value="1" @checked($flag('negative_marking'))><span>Negative marking: deduct marks for each wrong answer (unanswered questions lose nothing)</span></label>
        <div class="field" style="max-width: 260px; margin-top: 8px;">
            <label for="negative_value">Marks deducted per wrong answer</label>
            <input type="number" id="negative_value" name="negative_value" min="0" step="0.01" value="{{ $v('negative_value', 0) }}">
        </div>

        <h2>Security</h2>
        <p class="muted small">These are enforced on the server when students take the examination.</p>
        <label class="perm"><input type="checkbox" name="shuffle_questions" value="1" @checked($flag('shuffle_questions'))><span>Shuffle the question order for each student</span></label>
        <label class="perm"><input type="checkbox" name="shuffle_options" value="1" @checked($flag('shuffle_options'))><span>Shuffle the option order for each student</span></label>
        <label class="perm"><input type="checkbox" name="single_session" value="1" @checked($flag('single_session'))><span>Allow only one device or browser session at a time</span></label>
        <label class="perm"><input type="checkbox" name="log_activity" value="1" @checked($flag('log_activity', true))><span>Record suspicious activity</span></label>

        <h2>Answer review</h2>
        <p class="muted small">Students always see their marks right after submitting. This decides when they can see the correct answers and explanations.</p>
        <label class="perm"><input type="checkbox" name="review_after_close" value="1" @checked($flag('review_after_close'))><span>Students can review the correct answers only after the examination closes (after the expiry time)</span></label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">{{ $exam ? 'Save changes' : 'Create examination' }}</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    var tree = @json($tree);
    var locked = @json($locked);
    var wantedCourse = @json((string) ($exam ? $exam->course_id : old('course_id')));
    var wantedSubject = @json((string) old('subject_id', $exam ? $exam->subject_id : ''));
    var wantedChapters = @json(array_map('strval', (array) old('chapter_ids', $chosenChapters)));

    var courseSelect = document.getElementById('course_id');
    var subjectSelect = document.getElementById('subject_id');
    var chapterBox = document.getElementById('chapter-box');

    function subjectsOf(courseId) { return tree[courseId] || []; }

    function fillSubjects(selected) {
        subjectSelect.innerHTML = '';

        var first = document.createElement('option');
        first.value = '';
        first.textContent = 'Choose a subject';
        subjectSelect.appendChild(first);

        subjectsOf(courseSelect.value || wantedCourse).forEach(function (subject) {
            var option = document.createElement('option');
            option.value = subject.id;
            option.textContent = subject.label;
            if (String(subject.id) === String(selected)) { option.selected = true; }
            subjectSelect.appendChild(option);
        });
    }

    function fillChapters(selected) {
        chapterBox.innerHTML = '';

        subjectsOf(courseSelect.value || wantedCourse).forEach(function (subject) {
            if (String(subject.id) !== String(subjectSelect.value || wantedSubject)) { return; }

            subject.chapters.forEach(function (chapter) {
                var label = document.createElement('label');
                var box = document.createElement('input');
                var text = document.createElement('span');

                label.className = 'chip';
                box.type = 'checkbox';
                box.name = 'chapter_ids[]';
                box.value = chapter.id;
                box.checked = selected.indexOf(String(chapter.id)) !== -1;
                text.textContent = chapter.name;

                label.appendChild(box);
                label.appendChild(text);
                chapterBox.appendChild(label);
            });
        });

        if (!chapterBox.children.length) {
            chapterBox.textContent = 'Choose a course and a subject to see its chapters.';
        }
    }

    if (!locked) {
        courseSelect.addEventListener('change', function () { wantedCourse = courseSelect.value; fillSubjects(''); fillChapters([]); });
        subjectSelect.addEventListener('change', function () { wantedSubject = subjectSelect.value; fillChapters([]); });
    }

    fillSubjects(wantedSubject);
    fillChapters(wantedChapters);
})();
</script>
@endpush