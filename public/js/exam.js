/* =====================================================================
   The examination screen: every question on one page.
   - Answers are saved the moment they are chosen. A refresh, a closed browser or a lost connection loses nothing:
     what could not be sent is kept on the device and sent when the connection is back.
   - The time comes from the server and is counted down here, so the device clock cannot change it.
   - The question tracker (answered, not answered, marked for review) jumps to any question, follows the
     reading position, and stays on screen on a phone as one row of numbers.
   The correct answers are never on this page.
   ===================================================================== */
(function () {
    'use strict';

    function init() {
        var doc = document;
        var win = window;
        var SX = win.SX;
        var dataEl = doc.getElementById('exam-data');

        if (!SX || !dataEl) { return; }

        var cfg = JSON.parse(dataEl.textContent);

        var bar = doc.getElementById('exam-bar');
        var timerEl = doc.getElementById('timer');
        var statusEl = doc.getElementById('save-status');
        var navEl = doc.getElementById('ex-nav');
        var chipsEl = doc.getElementById('ex-chips');
        var navToggle = doc.getElementById('ex-nav-toggle');
        var countsEl = doc.getElementById('ex-counts');
        var finishText = doc.getElementById('finish-text');
        var form = doc.getElementById('submit-form');
        var nextBtn = doc.getElementById('next-unanswered');
        var submitBtns = [doc.getElementById('submit-btn'), doc.getElementById('submit-bottom')].filter(Boolean);
        var cards = [].slice.call(doc.querySelectorAll('.ex-q'));
        var order = cards.map(function (c) { return c.getAttribute('data-id'); });
        var cardOf = {};
        var chipOf = {};

        cards.forEach(function (c) { cardOf[c.getAttribute('data-id')] = c; });
        [].forEach.call(doc.querySelectorAll('.ex-chip'), function (c) { chipOf[c.getAttribute('data-goto')] = c; });

        var storeKey = 'exam_pending_' + cfg.attempt;
        var flagKey = 'exam_flags_' + cfg.attempt;

        function read(key) {
            try { return JSON.parse(localStorage.getItem(key) || 'null'); } catch (e) { return null; }
        }

        function write(key, value) {
            try {
                if (value && Object.keys(value).length) { localStorage.setItem(key, JSON.stringify(value)); }
                else { localStorage.removeItem(key); }
            } catch (e) { /* storage may be off */ }
        }

        var pending = read(storeKey) || {};   // question id -> the letter chosen (or null) that the server has not confirmed yet
        var flags = read(flagKey) || {};      // question id -> true (marked for review; only on this device)

        var submitting = false;
        var flushing = false;
        var stoppedFlag = false;
        var retryTimer = null;
        var current = -1;
        var offset = 120;
        var endAt = performance.now() + cfg.remaining * 1000;
        var lastReport = {};

        /* ---------- what is chosen ---------- */
        function options(q) { return cardOf[q].querySelectorAll('.mcq-opt'); }

        function selectedOf(q) {
            var letter = null;

            [].forEach.call(options(q), function (o) { if (o.classList.contains('is-selected')) { letter = o.getAttribute('data-letter'); } });

            return letter;
        }

        function paint(q, letter) {
            [].forEach.call(options(q), function (o) {
                var on = letter !== null && o.getAttribute('data-letter') === letter;

                o.classList.toggle('is-selected', on);
                o.setAttribute('aria-checked', on ? 'true' : 'false');
            });

            var clear = cardOf[q].querySelector('.ex-clear');

            if (clear) { clear.hidden = letter === null; }

            if (chipOf[q]) { chipOf[q].classList.toggle('is-answered', letter !== null); }
        }

        function paintFlag(q) {
            var on = !!flags[q];
            var button = cardOf[q].querySelector('.mcq-flag');

            cardOf[q].classList.toggle('is-flagged', on);

            if (chipOf[q]) { chipOf[q].classList.toggle('is-flagged', on); }

            if (button) {
                button.classList.toggle('is-on', on);
                button.setAttribute('aria-pressed', on ? 'true' : 'false');
                button.lastChild.textContent = on ? 'Marked for review' : 'Mark for review';
            }
        }

        function counts() {
            var answered = 0;
            var flagged = 0;

            order.forEach(function (q) {
                if (selectedOf(q) !== null) { answered++; }
                if (flags[q]) { flagged++; }
            });

            return { answered: answered, flagged: flagged, total: order.length };
        }

        function refresh() {
            var c = counts();

            countsEl.textContent = c.answered + ' / ' + c.total + ' answered' + (c.flagged ? ' \u00b7 ' + c.flagged + ' marked' : '');
            finishText.textContent = 'You have answered ' + c.answered + ' of ' + c.total + ' questions.'
                + (c.total - c.answered ? ' ' + (c.total - c.answered) + ' not answered.' : '')
                + (c.flagged ? ' ' + c.flagged + ' marked for review.' : '');

            return c;
        }

        function setStatus(text, bad) {
            statusEl.textContent = text;
            statusEl.classList.toggle('is-bad', !!bad);
        }

        /* ---------- saving the answers ---------- */
        function persist() { write(storeKey, pending); }

        function stopped(data) {
            if (data && data.submitted) {
                submitting = true;
                win.onbeforeunload = null;
                win.location = cfg.submittedUrl;

                return;
            }

            stoppedFlag = true;
            doc.getElementById('stopped-text').textContent = 'This examination is open in another browser or device.';
            doc.getElementById('stopped').hidden = false;
        }

        function flush() {
            if (flushing || submitting || stoppedFlag) { return; }

            var keys = Object.keys(pending);

            if (!keys.length) { setStatus('All answers are saved'); return; }

            flushing = true;
            setStatus('Saving...');

            var q = keys[0];
            var sent = pending[q];

            // the same answer sent again only repeats the same choice, so retrying is safe
            SX.fetchJson(cfg.answerUrl, { method: 'POST', body: { question: parseInt(q, 10), option: sent }, idempotencyKey: SX.uuid(), retries: 2 }).then(function (data) {
                flushing = false;

                if (data.remaining !== undefined) { endAt = performance.now() + data.remaining * 1000; }
                if (pending[q] === sent) { delete pending[q]; }

                persist();
                flush();
            }, function (e) {
                flushing = false;

                if (e && e.status === 409) { stopped(e.data); return; }

                // a request the server refuses for good must not block the others
                if (e && e.status >= 400 && e.status < 500 && e.status !== 419 && e.status !== 429) {
                    if (pending[q] === sent) { delete pending[q]; }

                    persist();
                    SX.toast((e.userMessage || 'One answer could not be saved.'), 'error');
                    flush();

                    return;
                }

                setStatus('No connection. Your answers are kept and will be saved when you are back online.', true);
                clearTimeout(retryTimer);
                retryTimer = setTimeout(flush, 4000);
            });
        }

        function choose(q, letter) {
            if (submitting || stoppedFlag) { return; }

            paint(q, letter);
            pending[q] = letter;
            persist();
            refresh();
            flush();
        }

        /* ---------- the tracker ---------- */
        function measure() {
            var barHeight = bar.getBoundingClientRect().height;
            var phone = win.innerWidth <= 899;
            var navHeight = phone ? navEl.getBoundingClientRect().height : 0;

            offset = barHeight + navHeight + 14;
            doc.documentElement.style.setProperty('--bar-h', barHeight + 'px');
            doc.documentElement.style.setProperty('--ex-offset', offset + 'px');
        }

        function setCurrent(i) {
            if (i === current) { return; }

            if (current >= 0 && chipOf[order[current]]) { chipOf[order[current]].classList.remove('is-current'); }

            current = i;

            var chip = chipOf[order[i]];

            if (!chip) { return; }

            chip.classList.add('is-current');

            // keep the current number in view: sideways on a phone, up and down on a computer
            if (chipsEl.scrollWidth > chipsEl.clientWidth + 2) {
                chipsEl.scrollLeft = chip.offsetLeft - chipsEl.clientWidth / 2 + chip.offsetWidth / 2;
            } else if (chipsEl.scrollHeight > chipsEl.clientHeight + 2) {
                chipsEl.scrollTop = chip.offsetTop - chipsEl.clientHeight / 2 + chip.offsetHeight / 2;
            }
        }

        var ticking = false;

        function spy() {
            ticking = false;

            var index = 0;

            for (var i = 0; i < cards.length; i++) {
                index = i;

                if (cards[i].getBoundingClientRect().bottom - offset > 60) { break; }
            }

            // at the very end of the page the last question counts as the current one
            if (win.innerHeight + win.pageYOffset >= doc.documentElement.scrollHeight - 4) { index = cards.length - 1; }

            setCurrent(index);
        }

        function onScroll() {
            if (!ticking) {
                ticking = true;
                win.requestAnimationFrame(spy);
            }
        }

        function goTo(q) {
            var card = cardOf[q];

            if (!card) { return; }

            navEl.classList.remove('open');
            navToggle.setAttribute('aria-expanded', 'false');
            measure();
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function nextUnanswered() {
            var start = current < 0 ? 0 : current + 1;

            for (var step = 0; step < order.length; step++) {
                var q = order[(start + step) % order.length];

                if (selectedOf(q) === null) { goTo(q); return; }
            }

            SX.toast('Every question is answered.', 'success', 2200);
        }

        /* ---------- equations, drawn when a question comes near the screen ---------- */
        function renderMath(node) {
            if (node.getAttribute('data-math') === '1') { return; }

            node.setAttribute('data-math', '1');

            if (SX.math) {
                SX.math(node);
            } else if (typeof win.renderMathInElement === 'function') {
                win.renderMathInElement(node, {
                    delimiters: [{ left: '$$', right: '$$', display: true }, { left: '$', right: '$', display: false }],
                    throwOnError: false
                });
            }
        }

        if ('IntersectionObserver' in win) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        renderMath(entry.target);
                        observer.unobserve(entry.target);
                        measure();
                    }
                });
            }, { rootMargin: '1400px 0px' });

            cards.forEach(function (card) { observer.observe(card); });
        } else {
            cards.forEach(renderMath);
        }

        /* ---------- events ---------- */
        doc.querySelector('.ex-main').addEventListener('click', function (e) {
            var opt = e.target.closest('.mcq-opt');

            if (opt) { choose(opt.getAttribute('data-q'), opt.getAttribute('data-letter')); return; }

            var clear = e.target.closest('[data-clear]');

            if (clear) { choose(clear.getAttribute('data-clear'), null); return; }

            var flag = e.target.closest('[data-flag]');

            if (flag) {
                var q = flag.getAttribute('data-flag');

                if (flags[q]) { delete flags[q]; } else { flags[q] = true; }

                write(flagKey, flags);
                paintFlag(q);
                refresh();
            }
        });

        chipsEl.addEventListener('click', function (e) {
            var chip = e.target.closest('.ex-chip');

            if (chip) { goTo(chip.getAttribute('data-goto')); }
        });

        navToggle.addEventListener('click', function () {
            var open = navEl.classList.toggle('open');

            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            measure();
        });

        nextBtn.addEventListener('click', nextUnanswered);

        win.addEventListener('scroll', onScroll, { passive: true });
        win.addEventListener('resize', function () { measure(); onScroll(); });
        win.addEventListener('online', flush);

        /* ---------- submitting ---------- */
        function finalSubmit(auto) {
            if (submitting) { return; }

            submitting = true;
            win.onbeforeunload = null;
            submitBtns.forEach(function (b) { b.disabled = true; });

            var map = {};

            order.forEach(function (q) { map[q] = selectedOf(q); });

            doc.getElementById('answers-json').value = JSON.stringify(map);
            doc.getElementById('auto-flag').value = auto ? '1' : '0';
            form.submit();
        }

        function askSubmit() {
            var c = refresh();
            var text = 'You have answered ' + c.answered + ' of ' + c.total + ' questions.'
                + (c.total - c.answered ? '\n' + (c.total - c.answered) + ' question(s) are not answered.' : '')
                + (c.flagged ? '\n' + c.flagged + ' question(s) are marked for review.' : '')
                + '\n\nSubmit your examination now? You cannot change your answers afterwards.';

            if (win.confirm(text)) { finalSubmit(false); }
        }

        submitBtns.forEach(function (b) { b.addEventListener('click', askSubmit); });

        /* ---------- the time ---------- */
        function pad(n) { return n < 10 ? '0' + n : String(n); }

        function format(total) {
            var h = Math.floor(total / 3600);
            var m = Math.floor((total % 3600) / 60);
            var s = total % 60;

            return (h ? h + ':' + pad(m) : pad(m)) + ':' + pad(s);
        }

        setInterval(function () {
            var left = Math.max(0, Math.ceil((endAt - performance.now()) / 1000));

            timerEl.textContent = format(left);
            timerEl.classList.toggle('warn', left <= 300);
            timerEl.classList.toggle('danger', left <= 60);

            if (left <= 0 && !submitting && !stoppedFlag) { finalSubmit(true); }
        }, 250);

        // every few seconds the server confirms how much time is really left and that this is still the only open session
        setInterval(function () {
            if (submitting || stoppedFlag) { return; }

            SX.fetchJson(cfg.heartbeatUrl, { method: 'POST', body: {}, retries: 0 }).then(function (d) {
                if (d.submitted) { stopped(d); return; }
                if (d.remaining !== undefined) { endAt = performance.now() + d.remaining * 1000; }
            }, function (e) {
                if (e && e.status === 409) { stopped(e.data); }
            });
        }, 20000);

        win.onbeforeunload = function (e) {
            if (submitting) { return; }

            e.preventDefault();
            e.returnValue = '';

            return '';
        };

        /* ---------- suspicious activity (only when the examination records it) ---------- */
        function report(type) {
            if (!cfg.logActivity || submitting || stoppedFlag) { return; }

            var now = Date.now();

            if (lastReport[type] && now - lastReport[type] < 4000) { return; }

            lastReport[type] = now;
            SX.fetchJson(cfg.eventUrl, { method: 'POST', body: { type: type }, retries: 0 }).then(null, function () { /* not important */ });
        }

        doc.addEventListener('visibilitychange', function () { if (doc.hidden) { report('tab_hidden'); } });
        win.addEventListener('blur', function () { report('window_blur'); });
        ['copy', 'cut', 'paste'].forEach(function (type) {
            doc.addEventListener(type, function (e) { e.preventDefault(); report(type); });
        });
        doc.addEventListener('contextmenu', function (e) { e.preventDefault(); report('context_menu'); });

        /* ---------- start ---------- */
        // answers kept on this device from before a refresh or a lost connection are shown and sent
        Object.keys(pending).forEach(function (q) { if (cardOf[q]) { paint(q, pending[q]); } });
        order.forEach(function (q) { paint(q, selectedOf(q)); paintFlag(q); });

        refresh();
        measure();
        spy();
        flush();
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();