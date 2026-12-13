/* =====================================================================
   MCQ practice screen: one question at a time without reloading the page.
   The server keeps the whole practice (questions shown, answers, marks for review), so a refresh, a closed
   browser or a lost connection never loses anything. An answer is sent with a key, so sending it twice
   (slow network, double tap, retry) is counted once.
   ===================================================================== */
(function () {
    'use strict';

    var FLAG_ICON = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 22V4"/><path d="M4 4h13l-2 4 2 4H4"/></svg>';
    var SKELETON = '<span class="sx-skel sx-skel-line short"></span><span class="sx-skel sx-skel-line"></span><span class="sx-skel sx-skel-line"></span><span class="sx-skel sx-skel-block"></span><span class="sx-skel sx-skel-block"></span><span class="sx-skel sx-skel-block"></span>';
    var LETTERS = ['A', 'B', 'C', 'D'];

    function el(tag, className, text) {
        var node = document.createElement(tag);

        if (className) { node.className = className; }
        if (text != null) { node.textContent = text; }

        return node;
    }

    function init() {
        var root = document.getElementById('practice-run');
        var dataEl = document.getElementById('practice-run-data');

        if (!root || !dataEl || !window.SX) { return; }

        var SX = window.SX;
        var data = JSON.parse(dataEl.textContent);
        var urls = data.urls;
        var labels = data.labels;
        var state = data.state;
        var storeKey = 'practice_pending_' + data.session;

        var cardEl = document.getElementById('pr-card');
        var barEl = document.getElementById('pr-bar');
        var chipsEl = document.getElementById('pr-chips');
        var totalsEl = document.getElementById('pr-totals');
        var noticeEl = document.getElementById('pr-notice');
        var navEl = document.getElementById('pr-nav');
        var navToggle = document.getElementById('pr-nav-toggle');

        var selected = null;    // an option chosen but not checked yet
        var loading = false;    // a question is being fetched
        var checking = false;   // an answer is being checked
        var waiting = false;    // an answer is kept on this device until the connection is back
        var retryTimer = null;

        function api(url, body, key) {
            return SX.fetchJson(url, { method: 'POST', body: body || {}, idempotencyKey: key || null, retries: key ? 3 : 0 });
        }

        function renderMath(node) {
            if (typeof window.renderMathInElement === 'function') {
                window.renderMathInElement(node, {
                    delimiters: [{ left: '$$', right: '$$', display: true }, { left: '$', right: '$', display: false }],
                    throwOnError: false
                });
            }
        }

        function label(letter) {
            return labels[LETTERS.indexOf(letter)] || letter;
        }

        /* ---------- pending answer, kept on this device until the server has it ---------- */
        function savePending(p) {
            try { localStorage.setItem(storeKey, JSON.stringify(p)); } catch (e) { /* storage may be off */ }
        }

        function readPending() {
            try { return JSON.parse(localStorage.getItem(storeKey) || 'null'); } catch (e) { return null; }
        }

        function clearPending() {
            try { localStorage.removeItem(storeKey); } catch (e) { /* ignore */ }
        }

        /* ---------- drawing ---------- */
        function renderTotals() {
            var t = state.totals;
            var pct = t.answered ? Math.round(t.correct / t.answered * 100) : 0;

            totalsEl.textContent = 'Answered ' + t.answered + ' \u00b7 Correct ' + t.correct + (t.answered ? ' (' + pct + '%)' : '');
        }

        function renderChips() {
            var current = state.current ? state.current.position : 0;
            var active = null;

            chipsEl.innerHTML = '';

            state.items.forEach(function (it) {
                var chip = el('button', 'pr-chip s-' + it.s + (it.p === current ? ' is-current' : '') + (it.f ? ' is-flagged' : ''), String(it.p));
                var text = it.s === 'open' ? 'not answered' : (it.s === 'correct' ? 'correct' : 'incorrect');

                chip.type = 'button';
                chip.setAttribute('data-p', it.p);
                chip.setAttribute('aria-label', 'Question ' + it.p + ', ' + text + (it.f ? ', marked for review' : ''));

                if (it.p === current) { chip.setAttribute('aria-current', 'true'); active = chip; }

                chipsEl.appendChild(chip);
            });

            // keep the current number in view (sideways on a phone, up and down on a computer)
            if (active) {
                if (chipsEl.scrollWidth > chipsEl.clientWidth) {
                    chipsEl.scrollLeft = active.offsetLeft - chipsEl.clientWidth / 2 + active.offsetWidth / 2;
                } else if (chipsEl.scrollHeight > chipsEl.clientHeight) {
                    chipsEl.scrollTop = active.offsetTop - chipsEl.clientHeight / 2 + active.offsetHeight / 2;
                }
            }
        }

        function flagButton(c) {
            var b = el('button', 'mcq-flag' + (c.flagged ? ' is-on' : ''));
            var text = el('span', null, c.flagged ? 'Marked for review' : 'Mark for review');

            b.type = 'button';
            b.setAttribute('data-act', 'flag');
            b.setAttribute('aria-pressed', c.flagged ? 'true' : 'false');
            b.innerHTML = FLAG_ICON;
            b.appendChild(text);

            return b;
        }

        function renderCard() {
            var c = state.current;

            cardEl.innerHTML = '';

            if (!c) {
                cardEl.appendChild(el('p', 'muted', 'There is no question to show.'));
                return;
            }

            var head = el('div', 'mcq-head');

            head.appendChild(el('span', 'mcq-no', 'Question ' + c.position));
            head.appendChild(flagButton(c));
            cardEl.appendChild(head);

            if (c.unavailable) {
                cardEl.appendChild(el('p', 'mcq-text', 'This question is no longer available. Please continue with the next one.'));
                return;
            }

            if (c.group_context) { cardEl.appendChild(el('p', 'mcq-context', c.group_context)); }

            if (c.group_image) {
                var gi = el('img', 'mcq-img');
                gi.src = c.group_image; gi.alt = ''; gi.loading = 'lazy'; gi.draggable = false;
                cardEl.appendChild(gi);
            }

            if (c.context) { cardEl.appendChild(el('p', 'mcq-context', c.context)); }

            if (c.image) {
                var qi = el('img', 'mcq-img');
                qi.src = c.image; qi.alt = ''; qi.loading = 'lazy'; qi.draggable = false;
                cardEl.appendChild(qi);
            }

            cardEl.appendChild(el('p', 'mcq-text', c.text));

            if (c.answered) {
                cardEl.appendChild(el('div', 'verdict mcq-verdict ' + (c.is_correct ? 'ok' : 'bad'),
                    c.is_correct ? 'Correct! Well done.' : 'Incorrect. The correct answer is (' + label(c.correct) + ').'));
            }

            var group = el('div', 'mcq-options');

            group.setAttribute('role', 'radiogroup');
            group.setAttribute('aria-label', 'Answer options');

            LETTERS.forEach(function (letter) {
                var text = c.options[letter];

                if (text == null || text === '') { return; }

                var opt = el('button', 'mcq-opt');
                var mark = el('span', 'mcq-mark');
                var chosen = c.answered ? c.selected : selected;

                opt.type = 'button';
                opt.setAttribute('role', 'radio');
                opt.setAttribute('data-letter', letter);
                opt.setAttribute('aria-checked', chosen === letter ? 'true' : 'false');
                opt.appendChild(el('span', 'mcq-letter', label(letter)));
                opt.appendChild(el('span', 'mcq-body', text));
                opt.appendChild(mark);

                if (c.answered) {
                    opt.classList.add('is-locked');
                    opt.tabIndex = -1;

                    if (letter === c.correct) { opt.classList.add('is-correct'); mark.textContent = 'Correct answer'; }
                    else if (letter === c.selected) { opt.classList.add('is-wrong'); mark.textContent = 'Your answer'; }
                } else if (chosen === letter) {
                    opt.classList.add('is-selected');
                }

                group.appendChild(opt);
            });

            cardEl.appendChild(group);

            if (c.answered && c.explanation) {
                var ex = el('div', 'mcq-explain');

                ex.appendChild(el('strong', null, 'Explanation: '));
                ex.appendChild(document.createTextNode(c.explanation));
                cardEl.appendChild(ex);
            }

            if (c.answered && c.question_id) {
                var cb = el('button', 'mcq-comment btn btn-sm', 'Comment on this question');

                cb.type = 'button';
                cb.setAttribute('data-comment', c.question_id);
                cb.setAttribute('data-source', 'practice');
                cardEl.appendChild(cb);
            }

            renderMath(cardEl);
        }

        function actionButton(className, text, act) {
            var b = el('button', className, text);

            b.type = 'button';
            b.setAttribute('data-act', act);

            return b;
        }

        function renderBar() {
            var c = state.current;
            var busy = loading || checking;

            barEl.innerHTML = '';

            if (!c) { barEl.hidden = true; return; }

            barEl.hidden = false;

            var prev = actionButton('btn pr-prev', 'Previous', 'prev');

            prev.disabled = c.position <= 1 || busy;
            barEl.appendChild(prev);

            var primary;

            if (c.answered || c.unavailable) {
                primary = actionButton('btn btn-primary btn-lg pr-primary', 'Next question', 'next');
                primary.disabled = busy;
            } else {
                primary = actionButton('btn btn-primary btn-lg pr-primary', checking ? 'Checking...' : (waiting ? 'Waiting for connection...' : 'Check answer'), 'check');
                primary.disabled = !selected || checking || waiting || loading;

                if (checking || waiting) { primary.classList.add('is-busy'); }
            }

            barEl.appendChild(primary);

            if (!c.answered && !c.unavailable) {
                var skip = actionButton('btn pr-skip', 'Skip', 'next');

                skip.disabled = busy || waiting;
                barEl.appendChild(skip);
            }
        }

        function renderNotice() {
            noticeEl.innerHTML = '';

            if (!state.exhausted) { noticeEl.hidden = true; return; }

            noticeEl.hidden = false;
            noticeEl.appendChild(el('p', null, 'That was the last question for this selection. You have been through every question that matches. You can go back to any question from the list, or choose other chapters.'));

            var links = el('div', 'pr-notice-links');
            var a = el('a', 'btn btn-sm btn-primary', 'Choose other chapters');
            var b = el('a', 'btn btn-sm', 'See my progress');

            a.href = urls.setup;
            b.href = urls.progress;
            links.appendChild(a);
            links.appendChild(b);
            noticeEl.appendChild(links);
        }

        function renderAll() {
            renderTotals();
            renderChips();
            renderCard();
            renderBar();
            renderNotice();
        }

        function keepCardInView() {
            var top = cardEl.getBoundingClientRect().top;

            if (top < 70 || top > window.innerHeight * 0.6) {
                window.scrollTo({ top: Math.max(0, top + window.pageYOffset - 84), behavior: 'smooth' });
            }
        }

        function apply(s) {
            state = s;
            selected = null;
            renderAll();
        }

        /* ---------- moving between questions ---------- */
        function fail(e) {
            loading = false;
            checking = false;

            SX.toast((e && e.userMessage) || 'Something went wrong. Please try again.', 'error');

            if (e && e.data && e.data.redirect) {
                setTimeout(function () { window.location.href = e.data.redirect; }, 1600);

                return;
            }

            renderAll();
        }

        function go(request) {
            if (loading || checking) { return; }

            loading = true;
            cardEl.innerHTML = SKELETON;
            renderBar();

            request().then(function (s) {
                loading = false;
                apply(s);
                keepCardInView();
            }, fail);
        }

        function next() { go(function () { return api(urls.next); }); }

        function jump(position) {
            if (state.current && state.current.position === position) { return; }

            go(function () { return api(urls.jump, { position: position }); });
        }

        /* ---------- checking an answer ---------- */
        function send(p) {
            checking = true;
            waiting = false;
            renderBar();

            api(urls.answer, { position: p.position, option: p.option }, p.key).then(function (s) {
                checking = false;
                waiting = false;
                clearPending();
                apply(s);
                keepCardInView();
            }, function (e) {
                checking = false;

                if (e && e.network) {
                    waiting = true;
                    renderBar();
                    scheduleRetry();
                    SX.toast('No connection. Your answer is kept here and will be checked as soon as you are back online.', 'error');

                    return;
                }

                clearPending();
                fail(e);
            });
        }

        function check() {
            var c = state.current;

            if (!c || c.answered || !selected || checking || loading || waiting) { return; }

            var p = { position: c.position, option: selected, key: SX.uuid() };

            savePending(p);
            send(p);
        }

        function retry() {
            var p = readPending();

            if (!p || checking) { return; }

            // already answered (for example on another tab)? then there is nothing to send
            var item = state.items.filter(function (it) { return it.p === p.position; })[0];

            if (item && item.s !== 'open') { clearPending(); waiting = false; renderBar(); return; }

            send(p);
        }

        function scheduleRetry() {
            clearTimeout(retryTimer);
            retryTimer = setTimeout(retry, 8000);
        }

        window.addEventListener('online', retry);

        /* ---------- mark for review ---------- */
        function setFlag(position, value) {
            state.items.forEach(function (it) { if (it.p === position) { it.f = value; } });

            if (state.current && state.current.position === position) { state.current.flagged = value; }
        }

        function paintFlag() {
            var b = cardEl.querySelector('.mcq-flag');
            var c = state.current;

            if (!b || !c) { return; }

            b.classList.toggle('is-on', !!c.flagged);
            b.setAttribute('aria-pressed', c.flagged ? 'true' : 'false');
            b.lastChild.textContent = c.flagged ? 'Marked for review' : 'Mark for review';
        }

        function toggleFlag() {
            var c = state.current;

            if (!c) { return; }

            var value = !c.flagged;
            var position = c.position;

            setFlag(position, value);
            paintFlag();
            renderChips();

            api(urls.flag, { position: position, flagged: value }, SX.uuid()).then(null, function (e) {
                setFlag(position, !value);
                paintFlag();
                renderChips();
                SX.toast((e && e.userMessage) || 'The mark could not be saved.', 'error');
            });
        }

        /* ---------- choosing an option ---------- */
        function choose(letter) {
            var c = state.current;

            if (!c || c.answered || c.unavailable || loading || checking || waiting) { return; }

            selected = letter;

            [].forEach.call(cardEl.querySelectorAll('.mcq-opt'), function (opt) {
                var on = opt.getAttribute('data-letter') === letter;

                opt.classList.toggle('is-selected', on);
                opt.setAttribute('aria-checked', on ? 'true' : 'false');
            });

            renderBar();
        }

        /* ---------- events ---------- */
        root.addEventListener('click', function (e) {
            var t = e.target;
            var opt = t.closest('.mcq-opt');

            if (opt) { choose(opt.getAttribute('data-letter')); return; }

            var chip = t.closest('.pr-chip');

            if (chip) { jump(parseInt(chip.getAttribute('data-p'), 10)); return; }

            var act = t.closest('[data-act]');

            if (!act || act.disabled) { return; }

            var name = act.getAttribute('data-act');

            if (name === 'check') { check(); }
            else if (name === 'next') { next(); }
            else if (name === 'prev') { jump(state.current.position - 1); }
            else if (name === 'flag') { toggleFlag(); }
        });

        navToggle.addEventListener('click', function () {
            var open = navEl.classList.toggle('open');

            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        document.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey || !state.current) { return; }

            var tag = (e.target.tagName || '').toLowerCase();

            if (tag === 'input' || tag === 'textarea' || tag === 'select') { return; }

            var c = state.current;
            var key = String(e.key).toLowerCase();
            var map = { '1': 'A', '2': 'B', '3': 'C', '4': 'D', 'a': 'A', 'b': 'B', 'c': 'C', 'd': 'D' };

            if (map[key] && !c.answered) { choose(map[key]); e.preventDefault(); return; }

            if (key === 'enter') {
                var onOption = e.target.closest ? e.target.closest('.mcq-opt') : null;

                // Enter on an answer that is not chosen yet simply chooses it (the button's own click)
                if (onOption && !c.answered && selected !== onOption.getAttribute('data-letter')) { return; }

                if ((tag !== 'button' && tag !== 'a') || onOption) {
                    if (c.answered || c.unavailable) { next(); } else { check(); }

                    e.preventDefault();
                }
            } else if (key === 'arrowright' && (c.answered || c.unavailable)) {
                next();
            } else if (key === 'arrowleft' && c.position > 1) {
                jump(c.position - 1);
            }
        });

        // coming back with the Back button shows the state the server has
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                SX.fetchJson(urls.state).then(apply, function () { /* keep what is shown */ });
            }
        });

        renderAll();

        // an answer that could not be sent before (offline, or the browser was closed) is sent now
        if (readPending()) { retry(); }
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();