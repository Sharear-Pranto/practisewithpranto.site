@extends('layouts.exam')
@section('title', $version->title)
@section('content')
    @php $perQuestion = rtrim(rtrim(number_format($version->marks_per_question, 2), '0'), '.'); @endphp

    <div class="exam-bar">
        <div class="exam-title">{{ $version->title }}</div>
        <div id="save-status" class="small muted" aria-live="polite">All answers are saved</div>
        <div id="timer" class="exam-timer" aria-label="Time left">--:--</div>
        <button type="button" id="submit-btn" class="btn btn-primary">Submit examination</button>
    </div>

    <div id="stopped" class="exam-overlay" hidden>
        <div class="card" style="max-width: 460px; text-align: center;">
            <h2>This examination cannot continue here</h2>
            <p id="stopped-text">It is open in another browser or device.</p>
            <a class="btn btn-primary" href="{{ route('student.exams.show', $exam) }}">Back</a>
        </div>
    </div>

    <div class="exam-layout">
        <div class="exam-main">
            @foreach ($questions as $i => $q)
                <section class="exam-q card" data-id="{{ $q['id'] }}" @if ($i > 0) hidden @endif>
                    <div class="muted small">Question {{ $q['number'] }} of {{ $total }} &middot; {{ $perQuestion }} mark(s)</div>

                    @if ($q['group_context'])
                        <p class="qctx"><em>{{ $q['group_context'] }}</em></p>
                    @endif
                    @if ($q['group_image'])
                        <p><img class="qimage" src="{{ asset($q['group_image']) }}" alt=""></p>
                    @endif
                    @if ($q['context'])
                        <p class="qctx"><em>{{ $q['context'] }}</em></p>
                    @endif
                    @if ($q['image'])
                        <p><img class="qimage" src="{{ asset($q['image']) }}" alt=""></p>
                    @endif

                    <p class="qctx"><strong>{{ $q['text'] }}</strong></p>

                    @foreach ($q['options'] as $display => $text)
                        <label class="popt">
                            <input type="radio" name="q{{ $q['id'] }}" value="{{ $display }}" data-q="{{ $q['id'] }}" @checked($q['selected'] === $display)>
                            <span class="lbl">({{ \App\Support\Bangla::OPTION_LABELS[$display] }})</span>
                            <span class="qctx">{{ $text }}</span>
                        </label>
                    @endforeach

                    <button type="button" class="btn btn-sm clear-answer" data-q="{{ $q['id'] }}">Clear answer</button>
                </section>
            @endforeach

            <div class="exam-controls">
                <button type="button" id="prev" class="btn">Previous</button>
                <span id="position" class="muted small"></span>
                <button type="button" id="next" class="btn btn-primary">Next</button>
            </div>
        </div>

        <aside class="exam-nav card">
            <h3 style="margin-top: 0;">Questions</h3>
            <div class="qgrid">
                @foreach ($questions as $i => $q)
                    <button type="button" class="qnav" data-goto="{{ $i }}" data-q="{{ $q['id'] }}">{{ $q['number'] }}</button>
                @endforeach
            </div>
            <p class="small muted" style="margin: 12px 0 4px;"><span class="qdot answered"></span> Answered &nbsp; <span class="qdot"></span> Not answered</p>
            <p id="progress-text" class="small" style="margin: 0;"></p>
        </aside>
    </div>

    <form id="submit-form" method="POST" action="{{ route('student.exams.submit', $exam) }}">
        @csrf
        <input type="hidden" name="answers" id="answers-json" value="">
        <input type="hidden" name="auto" id="auto-flag" value="0">
    </form>
@endsection

@push('scripts')
<script>
(function () {
    var cfg = @json($config);

    var timerEl = document.getElementById('timer');
    var statusEl = document.getElementById('save-status');
    var progressEl = document.getElementById('progress-text');
    var positionEl = document.getElementById('position');
    var sections = [].slice.call(document.querySelectorAll('.exam-q'));
    var navButtons = [].slice.call(document.querySelectorAll('.qnav'));
    var prevBtn = document.getElementById('prev');
    var nextBtn = document.getElementById('next');
    var submitBtn = document.getElementById('submit-btn');
    var form = document.getElementById('submit-form');
    var storeKey = 'exam_pending_' + cfg.attempt;

    var current = 0;
    var submitting = false;
    var flushing = false;
    var stoppedFlag = false;
    var retryTimer = null;
    var pending = {};
    var lastReport = {};
    var endAt = performance.now() + cfg.remaining * 1000;

    try { pending = JSON.parse(localStorage.getItem(storeKey) || '{}') || {}; } catch (e) { pending = {}; }

    function radios(q) { return document.querySelectorAll('input[type="radio"][data-q="' + q + '"]'); }

    function selected(q) {
        var value = null;
        radios(q).forEach(function (r) { if (r.checked) { value = r.value; } });
        return value;
    }

    function persist() {
        try {
            if (Object.keys(pending).length) { localStorage.setItem(storeKey, JSON.stringify(pending)); }
            else { localStorage.removeItem(storeKey); }
        } catch (e) {}
    }

    function setStatus(text, bad) {
        statusEl.textContent = text;
        statusEl.style.color = bad ? '#fca5a5' : '';
    }

    function refresh() {
        var answered = 0;

        navButtons.forEach(function (button, i) {
            var has = selected(button.getAttribute('data-q')) !== null;

            button.classList.toggle('answered', has);
            button.classList.toggle('current', i === current);

            if (has) { answered++; }
        });

        progressEl.textContent = answered + ' of ' + sections.length + ' answered';
        positionEl.textContent = (current + 1) + ' / ' + sections.length;
        prevBtn.disabled = current === 0;
        nextBtn.disabled = current === sections.length - 1;

        return answered;
    }

    function show(i) {
        current = Math.max(0, Math.min(sections.length - 1, i));
        sections.forEach(function (section, index) { section.hidden = index !== current; });
        refresh();
        window.scrollTo(0, 0);
    }

    function send(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrf },
            body: JSON.stringify(body),
            keepalive: true,
            credentials: 'same-origin'
        });
    }

    function stopped(data) {
        if (data && data.submitted) { submitting = true; window.onbeforeunload = null; window.location = cfg.submittedUrl; return; }

        stoppedFlag = true;
        document.getElementById('stopped').hidden = false;
        document.getElementById('stopped-text').textContent = 'This examination is open in another browser or device.';
    }

    function flush() {
        if (flushing || submitting || stoppedFlag) { return; }

        var keys = Object.keys(pending);

        if (!keys.length) { setStatus('All answers are saved'); return; }

        flushing = true;
        setStatus('Saving...');

        var q = keys[0];
        var sent = pending[q];

        send(cfg.answerUrl, { question: parseInt(q, 10), option: sent }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) { return { res: res, data: data }; });
        }).then(function (r) {
            flushing = false;

            if (r.res.status === 409) { stopped(r.data); return; }
            if (!r.res.ok) { throw new Error('rejected'); }

            if (r.data.remaining !== undefined) { endAt = performance.now() + r.data.remaining * 1000; }
            if (pending[q] === sent) { delete pending[q]; }

            persist();
            flush();
        }).catch(function () {
            flushing = false;
            setStatus('No connection. Your answers are kept and will be saved when you are back online.', true);
            clearTimeout(retryTimer);
            retryTimer = setTimeout(flush, 4000);
        });
    }

    function choose(q, option) {
        pending[q] = option;
        persist();
        refresh();
        flush();
    }

    // answers kept in the browser from before a refresh or a lost connection
    Object.keys(pending).forEach(function (q) {
        radios(q).forEach(function (r) { r.checked = pending[q] !== null && r.value === pending[q]; });
    });

    document.querySelectorAll('input[type="radio"][data-q]').forEach(function (r) {
        r.addEventListener('change', function () { choose(r.getAttribute('data-q'), r.value); });
    });

    document.querySelectorAll('.clear-answer').forEach(function (button) {
        button.addEventListener('click', function () {
            var q = button.getAttribute('data-q');
            radios(q).forEach(function (r) { r.checked = false; });
            choose(q, null);
        });
    });

    navButtons.forEach(function (button) {
        button.addEventListener('click', function () { show(parseInt(button.getAttribute('data-goto'), 10)); });
    });

    prevBtn.addEventListener('click', function () { show(current - 1); });
    nextBtn.addEventListener('click', function () { show(current + 1); });

    function finalSubmit(auto) {
        if (submitting) { return; }

        submitting = true;
        window.onbeforeunload = null;
        submitBtn.disabled = true;

        var map = {};
        sections.forEach(function (section) {
            var q = section.getAttribute('data-id');
            map[q] = selected(q);
        });

        document.getElementById('answers-json').value = JSON.stringify(map);
        document.getElementById('auto-flag').value = auto ? '1' : '0';
        form.submit();
    }

    submitBtn.addEventListener('click', function () {
        var answered = refresh();
        var left = sections.length - answered;
        var text = 'You have answered ' + answered + ' of ' + sections.length + ' questions.'
            + (left ? ' ' + left + ' question(s) are not answered.' : '')
            + '\n\nSubmit your examination now? You cannot change your answers afterwards.';

        if (confirm(text)) { finalSubmit(false); }
    });

    function pad(n) { return n < 10 ? '0' + n : String(n); }

    function format(total) {
        var h = Math.floor(total / 3600);
        var m = Math.floor((total % 3600) / 60);
        var s = total % 60;

        return (h ? h + ':' + pad(m) : pad(m)) + ':' + pad(s);
    }

    // the countdown runs from the time the server reported, so a refresh or the device clock cannot change it
    setInterval(function () {
        var left = Math.max(0, Math.ceil((endAt - performance.now()) / 1000));

        timerEl.textContent = format(left);
        timerEl.classList.toggle('warn', left <= 300);
        timerEl.classList.toggle('danger', left <= 60);

        if (left <= 0 && !submitting && !stoppedFlag) { finalSubmit(true); }
    }, 250);

    setInterval(function () {
        if (submitting || stoppedFlag) { return; }

        send(cfg.heartbeatUrl, {}).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) { return { res: res, data: data }; });
        }).then(function (r) {
            if (r.res.status === 409 || r.data.submitted) { stopped(r.data); return; }
            if (r.data.remaining !== undefined) { endAt = performance.now() + r.data.remaining * 1000; }
        }).catch(function () {});
    }, 20000);

    window.addEventListener('online', flush);

    window.onbeforeunload = function (e) {
        if (submitting) { return; }

        e.preventDefault();
        e.returnValue = '';

        return '';
    };

    function report(type) {
        if (!cfg.logActivity || submitting || stoppedFlag) { return; }

        var now = Date.now();

        if (lastReport[type] && now - lastReport[type] < 4000) { return; }

        lastReport[type] = now;
        send(cfg.eventUrl, { type: type }).catch(function () {});
    }

    document.addEventListener('visibilitychange', function () { if (document.hidden) { report('tab_hidden'); } });
    window.addEventListener('blur', function () { report('window_blur'); });
    ['copy', 'cut', 'paste'].forEach(function (type) {
        document.addEventListener(type, function (e) { e.preventDefault(); report(type); });
    });
    document.addEventListener('contextmenu', function (e) { e.preventDefault(); report('context_menu'); });

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof renderMathInElement === 'function') {
            renderMathInElement(document.body, {
                delimiters: [
                    {left: '$$', right: '$$', display: true},
                    {left: '$', right: '$', display: false}
                ]
            });
        }
    });

    show(0);
    flush();
})();
</script>
@endpush