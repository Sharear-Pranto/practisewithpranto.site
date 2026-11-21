@php
    $q = $question ?? null;
    $parts = $parts ?? [];
    $linkedItems = $linkedItems ?? [];
    $hasLinks = $hasLinks ?? false;
    $isLinked = $q && $q->parent_id;
    $isMcq = $type === 'mcq';
    $val = fn ($field, $default = '') => old($field, $q ? ($q->{$field} ?? $default) : $default);
    $kind = (int) old('mcq_kind', $q ? ($q->mcq_kind ?? 1) : 1);
    $kindNames = [1 => 'Type 1 - Regular', 2 => 'Type 2 - Multiple-Completion', 3 => 'Type 3 - Contextual-Based'];
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card" id="question-form">
    @csrf
    @if ($q) @method('PUT') @endif

    @if ($isMcq)
        <div class="field">
            <label>MCQ type</label>
            <div class="segmented">
                @foreach ($kindNames as $k => $name)
                    @php $locked = ($k === 3 && $isLinked) || ($k !== 3 && $hasLinks); @endphp
                    <label class="seg"><input type="radio" name="mcq_kind" value="{{ $k }}" @checked($kind === $k) @disabled($locked)><span>{{ $name }}</span></label>
                @endforeach
            </div>
            <p class="hint" id="kind-hint"></p>
        </div>
    @endif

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

    <div class="field" @if ($isMcq) data-kinds="1 2" @endif>
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty">
            @foreach (\App\Models\Question::DIFFICULTIES as $dKey => $dLabel)
                <option value="{{ $dKey }}" @selected((string) $val('difficulty', 'medium') === $dKey)>{{ $dLabel }}</option>
            @endforeach
        </select>
    </div>

    <div class="field" @if ($isMcq) data-kinds="2 3" @endif>
        <label for="context">Context</label>
        <textarea id="context" name="context" rows="{{ $isMcq ? 4 : 5 }}">{{ $val('context') }}</textarea>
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

    @if ($isMcq)
        <div data-kinds="1 2">
            <div class="field">
                <label for="question_text">Question</label>
                <textarea id="question_text" name="question_text" rows="3">{{ $val('question_text') }}</textarea>
            </div>

            <div class="grid-2">
                @foreach (['A', 'B', 'C', 'D'] as $letter)
                    @php $k = strtolower($letter); @endphp
                    <div class="field">
                        <div class="field-head">
                            <label for="option_{{ $k }}">Option {{ $letter }}</label>
                            <label class="radio-pill"><input type="radio" name="correct_option" value="{{ $letter }}" @checked($val('correct_option', 'A') === $letter)> Correct answer</label>
                        </div>
                        <textarea id="option_{{ $k }}" name="option_{{ $k }}" rows="2">{{ $val('option_' . $k) }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="field" data-kinds="1 2">
            <label for="explanation">Explanation (optional)</label>
            <textarea id="explanation" name="explanation" rows="3">{{ $val('explanation') }}</textarea>
            <p class="hint">Shown to students together with the correct answer. Equations: $...$ (LaTeX).</p>
        </div>

        <div class="field" data-kinds="3">
            <label>Linked questions</label>
            <p class="hint">Search and add Type 1 or Type 2 questions of the selected subject. Drag the rows (or use the arrows) to set their order. A question can belong to only one contextual question.</p>
            <input type="text" id="link-search" placeholder="Search questions to link..." autocomplete="off">
            <div id="link-results" class="link-results"></div>
            <p class="small muted" style="margin:12px 0 4px;">Selected, in the order they will appear:</p>
            <ul id="link-selected" class="link-selected"></ul>
            <p class="muted small" id="link-empty">Nothing selected yet.</p>
        </div>
    @else
        @foreach (['a', 'b', 'c', 'd'] as $label)
            @php $row = isset($partRows) ? $partRows->get($label) : null; @endphp
            <div class="field cq-part">
                <label for="part_{{ $label }}">Question ({{ $label }}){{ $label === 'd' ? ' - optional' : '' }}</label>
                <textarea id="part_{{ $label }}" name="parts[{{ $label }}]" rows="2">{{ old('parts.' . $label, $parts[$label] ?? '') }}</textarea>

                <details @if ((string) old('answers.' . $label, $row->answer_text ?? '') !== '' || ($row && $row->answer_image)) open @endif>
                    <summary>Answer for ({{ $label }}) - optional</summary>
                    <textarea name="answers[{{ $label }}]" rows="3" placeholder="Answer text (optional)">{{ old('answers.' . $label, $row->answer_text ?? '') }}</textarea>
                    @if ($row && $row->answer_image)
                        <p><img src="{{ asset($row->answer_image) }}" alt="" style="max-width:300px; border:1px solid #e5e7eb; border-radius:8px;"></p>
                        <p><label class="radio-pill"><input type="checkbox" name="remove_answer_images[{{ $label }}]" value="1"> Remove the current answer image</label></p>
                    @endif
                    <input type="file" name="answer_images[{{ $label }}]" accept="image/*">
                    <p class="hint">Answer image (optional, max 5 MB). Large images are fitted to the page width without distortion.</p>
                </details>
            </div>
        @endforeach
        @endif

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-lg"><svg class="ic"><use href="#i-check"/></svg> {{ $q ? 'Save changes' : 'Save question' }}</button>
        <a class="btn btn-lg" href="{{ url('/questions') }}">Cancel</a>
    </div>
</form>

@push('scripts')
<script>
(function () {
    var isMcq = @json($isMcq);
    var hasQuestion = @json((bool) $q);
    var hasOldInput = @json(old('subject_id') !== null);
    var originalKind = @json($q ? (string) ($q->mcq_kind ?? '') : '');
    var excludeId = @json($q ? $q->id : 0);
    var chapters = @json($chaptersBySubject);
    var searchUrl = @json(url('/questions/link-search'));
    var initialLinks = @json($linkedItems);
    var wantedChapter = @json((string) $val('chapter_id'));

    var form = document.getElementById('question-form');
    var subjectSelect = document.getElementById('subject_id');
    var chapterSelect = document.getElementById('chapter_id');
    var searchBox = document.getElementById('link-search');
    var resultsBox = document.getElementById('link-results');
    var selectedList = document.getElementById('link-selected');
    var emptyNote = document.getElementById('link-empty');
    var hintBox = document.getElementById('kind-hint');
    var lastResults = [];
    var timer = null;
    var dragEl = null;

    var hints = {
        '1': 'One question with four options and one correct answer. An image is optional. A context is not used.',
        '2': 'A context, one main question, four options and one correct answer. An image is optional.',
        '3': 'A shared context linked to one or more Type 1 or Type 2 questions. It is always printed together with all its linked questions.'
    };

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

    function currentKind() {
        var checked = document.querySelector('input[name="mcq_kind"]:checked');
        return checked ? checked.value : '1';
    }

    function applyKind() {
        if (!isMcq) { return; }
        var k = currentKind();
        document.querySelectorAll('[data-kinds]').forEach(function (el) {
            el.style.display = el.getAttribute('data-kinds').split(' ').indexOf(k) !== -1 ? '' : 'none';
        });
        if (hintBox) { hintBox.textContent = hints[k] || ''; }
        if (k === '3') { runSearch(); }
    }

    function renumber() {
        if (!selectedList) { return; }
        var items = selectedList.querySelectorAll('li');
        items.forEach(function (li, i) { li.querySelector('.no').textContent = (i + 1) + '.'; });
        emptyNote.style.display = items.length ? 'none' : '';
    }

    function makeButton(label, title) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'btn btn-sm';
        b.textContent = label;
        b.title = title;
        return b;
    }

    function addItem(item) {
        if (!selectedList || selectedList.querySelector('li[data-id="' + item.id + '"]')) { return; }

        var li = document.createElement('li');
        li.draggable = true;
        li.setAttribute('data-id', item.id);
        li.setAttribute('data-saved', item.saved ? '1' : '0');

        var handle = document.createElement('span');
        handle.className = 'handle';
        handle.textContent = '\u2630';

        var no = document.createElement('span');
        no.className = 'no';

        var badge = document.createElement('span');
        badge.className = 'badge';
        badge.textContent = 'Type ' + item.kind;

        var txt = document.createElement('span');
        txt.className = 'txt';
        txt.textContent = (item.chapter ? item.chapter + ' | ' : '') + item.text;

        var up = makeButton('\u25B2', 'Move up');
        var down = makeButton('\u25BC', 'Move down');
        var remove = makeButton('\u2715', 'Remove from this context');

        up.addEventListener('click', function () {
            var prev = li.previousElementSibling;
            if (prev) { selectedList.insertBefore(li, prev); renumber(); }
        });
        down.addEventListener('click', function () {
            var next = li.nextElementSibling;
            if (next) { selectedList.insertBefore(next, li); renumber(); }
        });
        remove.addEventListener('click', function () {
            if (li.getAttribute('data-saved') === '1' && !confirm('Unlink this question from the context? It will appear on its own again after you save.')) { return; }
            li.remove();
            renumber();
            renderResults();
        });

        var hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'linked_ids[]';
        hidden.value = item.id;

        [handle, no, badge, txt, up, down, remove, hidden].forEach(function (el) { li.appendChild(el); });
        selectedList.appendChild(li);
        renumber();
    }

    function renderResults() {
        if (!resultsBox) { return; }
        resultsBox.innerHTML = '';

        if (!lastResults.length) {
            var none = document.createElement('div');
            none.className = 'link-result muted';
            none.textContent = 'No matching questions available to link.';
            resultsBox.appendChild(none);
            return;
        }

        lastResults.forEach(function (r) {
            var row = document.createElement('div');
            row.className = 'link-result';

            var info = document.createElement('span');
            info.textContent = 'Type ' + r.kind + ' | ' + (r.chapter ? r.chapter + ' | ' : '') + r.text;

            var already = selectedList.querySelector('li[data-id="' + r.id + '"]');
            var btn = makeButton(already ? 'Added' : 'Add', 'Add to this context');
            btn.disabled = !!already;
            btn.addEventListener('click', function () { addItem(r); renderResults(); });

            row.appendChild(info);
            row.appendChild(btn);
            resultsBox.appendChild(row);
        });
    }

    function runSearch() {
        if (!isMcq || !searchBox || currentKind() !== '3') { return; }

        var url = searchUrl + '?subject_id=' + encodeURIComponent(subjectSelect.value)
            + '&exclude=' + excludeId + '&q=' + encodeURIComponent(searchBox.value.trim());

        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (rows) { lastResults = rows; renderResults(); })
            .catch(function () { resultsBox.textContent = 'Search failed. Please try again.'; });
    }

    function clearLinks() {
        if (!selectedList) { return; }
        selectedList.innerHTML = '';
        renumber();
    }

    function dragAfter(y) {
        var closest = null;
        var closestOffset = Number.NEGATIVE_INFINITY;
        selectedList.querySelectorAll('li:not(.dragging)').forEach(function (li) {
            var box = li.getBoundingClientRect();
            var offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closestOffset) { closestOffset = offset; closest = li; }
        });
        return closest;
    }

    if (selectedList) {
        selectedList.addEventListener('dragstart', function (e) {
            var li = e.target.closest ? e.target.closest('li') : null;
            if (!li) { return; }
            dragEl = li;
            li.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            try { e.dataTransfer.setData('text/plain', li.getAttribute('data-id')); } catch (err) {}
        });
        selectedList.addEventListener('dragend', function () {
            if (dragEl) { dragEl.classList.remove('dragging'); }
            dragEl = null;
            renumber();
        });
        selectedList.addEventListener('dragover', function (e) {
            if (!dragEl) { return; }
            e.preventDefault();
            var after = dragAfter(e.clientY);
            if (after === null) { selectedList.appendChild(dragEl); } else { selectedList.insertBefore(dragEl, after); }
        });
    }

    if (searchBox) {
        searchBox.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(runSearch, 250);
        });
        searchBox.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); }
        });
    }

    subjectSelect.addEventListener('change', function () {
        fillChapters('');
        if (isMcq) { clearLinks(); runSearch(); }
    });

    document.querySelectorAll('input[name="mcq_kind"]').forEach(function (r) {
        r.addEventListener('change', applyKind);
    });

    form.addEventListener('submit', function (e) {
        if (isMcq && hasQuestion) {
            var k = currentKind();

            if (originalKind && originalKind !== '3' && k === '3'
                && !confirm('Changing to Type 3 removes this question\'s text, options and correct answer. Continue?')) {
                e.preventDefault();
                return;
            }

            if ((originalKind === '2' || originalKind === '3') && k === '1'
                && !confirm('Type 1 has no context, so the context will be removed. Continue?')) {
                e.preventDefault();
                return;
            }
        }

        if (!hasQuestion && store) {
            try {
                store.setItem('qg_subject', subjectSelect.value);
                store.setItem('qg_chapter', chapterSelect.value);
            } catch (err) {}
        }
    });

    fillChapters(wantedChapter);
    initialLinks.forEach(addItem);
    renumber();
    applyKind();
})();
</script>
@endpush