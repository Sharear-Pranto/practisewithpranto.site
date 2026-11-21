@php
    $q = $question ?? null;
    $val = fn ($field, $default = '') => old($field, $q ? ($q->{$field} ?? $default) : $default);
    $style = $val('answer_style', 'lines');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card" id="question-form">
    @csrf
    @if ($q) @method('PUT') @endif

    <div class="grid-2">
        <div class="field">
            <label for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id">
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((string) $val('subject_id') === (string) $subject->id)>Class {{ $subject->class_level }} - {{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="chapter_id">Chapter</label>
            <select id="chapter_id" name="chapter_id"></select>
        </div>
    </div>

    <div class="field">
        <label for="question_text">Question</label>
        <textarea id="question_text" name="question_text" rows="4">{{ $val('question_text') }}</textarea>
        <p class="hint">Press Enter for a new line. Equations: use $...$ inline and $$...$$ for display (LaTeX).</p>
    </div>

    <div class="field">
        <label for="image">Image (optional, max 1 MB)</label>
        @if ($q && $q->image_path)
            <p><img src="{{ asset($q->image_path) }}" alt="" style="max-width:300px; border:1px solid #e5e7eb; border-radius:8px;"></p>
            <p><label class="radio-pill"><input type="checkbox" name="remove_image" value="1"> Remove the current image</label></p>
            <p class="hint">Or choose a new image to replace it:</p>
        @endif
        <input type="file" id="image" name="image" accept="image/*">
    </div>

    <div class="field">
        <label for="answer_text">Answer (optional)</label>
        <textarea id="answer_text" name="answer_text" rows="3">{{ $val('answer_text') }}</textarea>
        <p class="hint">Shown only when "Show Answer" is on, and on the separate answer sheet.</p>
    </div>

    <div class="field">
        <label for="explanation">Explanation (optional)</label>
        <textarea id="explanation" name="explanation" rows="3">{{ $val('explanation') }}</textarea>
        <p class="hint">Shown to students together with the answer.</p>
    </div>

    <div class="field">
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty">
            @foreach (\App\Models\Question::DIFFICULTIES as $dKey => $dLabel)
                <option value="{{ $dKey }}" @selected((string) $val('difficulty', 'medium') === $dKey)>{{ $dLabel }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label>Answer space format</label>
        <div class="segmented">
            <label class="seg"><input type="radio" name="answer_style" value="lines" @checked($style !== 'box')><span>Horizontal lines</span></label>
            <label class="seg"><input type="radio" name="answer_style" value="box" @checked($style === 'box')><span>Empty box</span></label>
        </div>
    </div>

    <div class="field">
        <label for="answer_lines">Answer space size (in lines)</label>
        <input type="number" id="answer_lines" name="answer_lines" min="0" max="25" value="{{ $val('answer_lines', 3) }}" style="max-width:140px;">
        <p class="hint">The number of writing lines printed under the question, or the height of the box in lines. Use 0 for no space.</p>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-lg"><svg class="ic"><use href="#i-check"/></svg> {{ $q ? 'Save changes' : 'Save question' }}</button>
        <a class="btn btn-lg" href="{{ url('/questions') }}">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
(function () {
    var chapters = @json($chaptersBySubject);
    var hasQuestion = @json((bool) $q);
    var hasOldInput = @json(old('subject_id') !== null);
    var wantedChapter = @json((string) $val('chapter_id'));

    var form = document.getElementById('question-form');
    var subjectSelect = document.getElementById('subject_id');
    var chapterSelect = document.getElementById('chapter_id');

    var store = null;
    try { store = window.localStorage; } catch (e) {}

    // remember the subject and chapter used last when adding questions
    if (!hasQuestion && !hasOldInput && store) {
        var s = store.getItem('qg_subject');
        if (s && subjectSelect.querySelector('option[value="' + s + '"]')) {
            subjectSelect.value = s;
            wantedChapter = store.getItem('qg_chapter') || '';
        }
    }

    function fillChapters(selected) {
        chapterSelect.innerHTML = '';
        (chapters[subjectSelect.value] || []).forEach(function (c) {
            var option = document.createElement('option');
            option.value = c.id;
            option.textContent = c.name;
            if (String(c.id) === String(selected)) { option.selected = true; }
            chapterSelect.appendChild(option);
        });
    }

    subjectSelect.addEventListener('change', function () { fillChapters(''); });

    form.addEventListener('submit', function () {
        if (!hasQuestion && store) {
            try {
                store.setItem('qg_subject', subjectSelect.value);
                store.setItem('qg_chapter', chapterSelect.value);
            } catch (err) {}
        }
    });

    fillChapters(wantedChapter);
})();
</script>
@endpush