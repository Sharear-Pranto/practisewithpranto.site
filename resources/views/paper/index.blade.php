@extends('layouts.app')
@section('title', 'Generate paper')

@push('head')
    <style>
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0 16px; }
        @media (max-width: 640px) { .grid-3 { grid-template-columns: 1fr; } }
    </style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Generate paper</h1>
            <div class="muted">Pick the type, subject and chapters. You can review the selected questions before the paper is saved.</div>
        </div>
    </div>

    <form method="GET" action="{{ url('/paper/preview') }}" class="card" id="gen-form">
        <div class="field">
            <label>Paper type</label>
            <div class="segmented">
                <label class="seg"><input type="radio" name="type" value="mcq" @checked(old('type', $type) === 'mcq')><span>MCQ paper</span></label>
                <label class="seg"><input type="radio" name="type" value="cq" @checked(old('type', $type) === 'cq')><span>CQ paper</span></label>
                <label class="seg"><input type="radio" name="type" value="sq" @checked(old('type', $type) === 'sq')><span>SQ paper</span></label>
            </div>
        </div>

        <div class="grid-2">
            <div class="field">
                <label for="subject_id">Subject</label>
                <select id="subject_id" name="subject_id">
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected(old('subject_id', optional($subject)->id) == $s->id)>Class {{ $s->class_level }} - {{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="count">Number of questions</label>
                <select id="count" name="count"></select>
            </div>
        </div>

        <div class="field">
            <label>Chapters</label>
            <div class="chips" id="chapter-box"></div>
            <div class="small muted" style="margin-top:8px;"><a href="#" id="chap-all">Select all</a> | <a href="#" id="chap-none">Select none</a></div>
        </div>

        <div class="field" id="pct-box">
            <div class="field-head">
                <label>MCQ question mix</label>
                <span id="pct-total" class="badge">Total 100%</span>
            </div>
            <p class="hint">Choose how the paper is split between the three MCQ types. The total must be exactly 100%. If a type runs short in the chosen chapters, its share moves to the other types automatically.</p>
            <div class="grid-3">
                @foreach ([1 => 'Type 1 - Regular', 2 => 'Type 2 - Multiple-Completion', 3 => 'Type 3 - Contextual-Based'] as $k => $name)
                    <div class="field">
                        <label for="pct{{ $k }}">{{ $name }} (%)</label>
                        <input type="number" min="0" max="100" step="1" id="pct{{ $k }}" name="pct[{{ $k }}]" class="pct-input" value="{{ old('pct.' . $k, $pct[$k]) }}">
                        <div class="small muted">about <span class="approx" data-k="{{ $k }}">0</span> questions{{ $k === 3 ? ' (in whole contexts)' : '' }}</div>
                    </div>
                @endforeach
            </div>
            <a href="#" id="pct-reset" class="small">Reset to 60 / 20 / 20</a>
        </div>

        <details class="field" @if (old('exam_title', request('exam_title')) || old('duration', request('duration')) || old('full_marks', request('full_marks')) || old('rules_text', request('rules_text'))) open @endif>
            <summary>Paper header (optional)</summary>
            <div class="field">
                <label for="exam_title">Exam title</label>
                <input type="text" id="exam_title" name="exam_title" value="{{ old('exam_title', request('exam_title')) }}" maxlength="200" placeholder="e.g. Half Yearly Examination 2026">
            </div>
            <div class="grid-2">
                <div class="field">
                    <label for="duration">Time</label>
                    <input type="text" id="duration" name="duration" value="{{ old('duration', request('duration')) }}" maxlength="50" placeholder="e.g. 1 hour 30 minutes">
                </div>
                <div class="field">
                    <label for="full_marks">Full marks</label>
                    <input type="text" id="full_marks" name="full_marks" value="{{ old('full_marks', request('full_marks')) }}" maxlength="20" placeholder="e.g. 30">
                </div>
            </div>
        <div class="field">
                <label for="rules_text">Rules / instructions text</label>
                <textarea id="rules_text" name="rules_text" rows="3" maxlength="1000" placeholder="e.g. Answer all questions. Each question carries equal marks.">{{ old('rules_text', request('rules_text')) }}</textarea>
                <p class="hint">Optional. Printed centered in a smaller font, right next to the horizontal line of the header. Press Enter for a new line.</p>
            </div>
            <div class="grid-2">
                <div class="field">
                    <label>Position</label>
                    <div class="segmented">
                        <label class="seg"><input type="radio" name="rules_position" value="before" @checked(old('rules_position', request('rules_position', 'after')) === 'before')><span>Before the line</span></label>
                        <label class="seg"><input type="radio" name="rules_position" value="after" @checked(old('rules_position', request('rules_position', 'after')) !== 'before')><span>After the line</span></label>
                    </div>
                </div>
                <div class="field">
                    <label>Style</label>
                    <label class="radio-pill"><input type="checkbox" name="rules_italic" value="1" @checked(old('rules_italic', request('rules_italic')))> Italic</label>
                </div>
            </div>
        </details>

        <div class="field" id="shuffle-box">
            <label style="display:block; font-weight:600;"><input type="checkbox" name="shuffle_options" value="1" @checked($shuffle ?? true)> Shuffle MCQ options</label>
            <p class="hint">Every option is placed in a random order each time a paper is generated. The correct answer always follows its option.</p>
        </div>

        <button type="submit" id="gen-submit" class="btn btn-primary btn-lg"><svg class="ic"><use href="#i-eye"/></svg> Preview selection</button>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        var chaptersBySubject = @json($chaptersBySubject);
        var countOptions = @json($countOptions);
        var savedChapters = @json(array_map('strval', (array) old('chapter_ids', $selectedChapterIds)));
        var savedCount = "{{ old('count', $count) }}";

        var subjectSelect = document.getElementById('subject_id');
        var chapterBox = document.getElementById('chapter-box');
        var countSelect = document.getElementById('count');
        var pctBox = document.getElementById('pct-box');
        var pctTotal = document.getElementById('pct-total');
        var submitBtn = document.getElementById('gen-submit');
        var pctInputs = document.querySelectorAll('.pct-input');

        function currentType() {
            return document.querySelector('input[name="type"]:checked').value;
        }

        function fillChapters() {
            chapterBox.innerHTML = '';
            var list = chaptersBySubject[subjectSelect.value] || [];
            var useSaved = savedChapters.length > 0;

            list.forEach(function (c) {
                var label = document.createElement('label');
                label.className = 'chip';

                var box = document.createElement('input');
                box.type = 'checkbox';
                box.name = 'chapter_ids[]';
                box.value = c.id;
                box.checked = useSaved ? savedChapters.indexOf(String(c.id)) !== -1 : true;

                var text = document.createElement('span');
                text.textContent = c.name;

                label.appendChild(box);
                label.appendChild(text);
                chapterBox.appendChild(label);
            });

            savedChapters = [];
        }

        function fillCounts() {
            countSelect.innerHTML = '';
            countOptions[currentType()].forEach(function (n) {
                var option = document.createElement('option');
                option.value = n;
                option.textContent = n + ' questions';
                if (String(n) === savedCount) { option.selected = true; }
                countSelect.appendChild(option);
            });
        }

        function setAll(state) {
            chapterBox.querySelectorAll('input').forEach(function (b) { b.checked = state; });
        }

        function pctValues() {
            return [1, 2, 3].map(function (k) { return parseInt(document.getElementById('pct' + k).value, 10) || 0; });
        }

        function approx(n, p) {
            var raw = p.map(function (x) { return n * x / 100; });
            var base = raw.map(Math.floor);
            var left = n - base.reduce(function (a, b) { return a + b; }, 0);
            var order = raw.map(function (v, i) { return { i: i, f: v - Math.floor(v) }; }).sort(function (a, b) { return b.f - a.f; });
            for (var j = 0; j < left; j++) { base[order[j % 3].i]++; }
            return base;
        }

        function updatePct() {
            var p = pctValues();
            var total = p[0] + p[1] + p[2];
            var ok = total === 100;
            var mcq = currentType() === 'mcq';
            var n = parseInt(countSelect.value, 10) || 0;
            var a = approx(n, p);

            pctTotal.textContent = 'Total ' + total + '%';
            pctTotal.style.background = ok ? '#dcfce7' : '#fee2e2';
            pctTotal.style.color = ok ? '#166534' : '#991b1b';

            document.querySelectorAll('.approx').forEach(function (s) {
                s.textContent = a[parseInt(s.getAttribute('data-k'), 10) - 1];
            });

            pctBox.style.display = mcq ? '' : 'none';
            document.getElementById('shuffle-box').style.display = mcq ? '' : 'none';
            pctInputs.forEach(function (i) { i.disabled = !mcq; });
            submitBtn.disabled = mcq && !ok;
        }

        subjectSelect.addEventListener('change', fillChapters);
        document.querySelectorAll('input[name="type"]').forEach(function (radio) {
            radio.addEventListener('change', function () { fillCounts(); updatePct(); });
        });
        countSelect.addEventListener('change', updatePct);
        pctInputs.forEach(function (i) { i.addEventListener('input', updatePct); });
        document.getElementById('chap-all').addEventListener('click', function (e) { e.preventDefault(); setAll(true); });
        document.getElementById('chap-none').addEventListener('click', function (e) { e.preventDefault(); setAll(false); });
        document.getElementById('pct-reset').addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('pct1').value = 60;
            document.getElementById('pct2').value = 20;
            document.getElementById('pct3').value = 20;
            updatePct();
        });

        fillChapters();
        fillCounts();
        updatePct();
    })();
</script>
@endpush