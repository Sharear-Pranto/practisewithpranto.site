/* =====================================================================
   Comments on a question, in a window over the page (no new page), and the student inbox.
   - Any element with data-comment="QUESTION_ID" data-source="qa|practice" opens the conversation about that
     question; an element with data-thread="ID" opens an existing conversation (the inbox uses it).
   - Equations ($x^2$, $$...$$, \(...\), \[...\]) are drawn in every message.
   - While the window is open it asks the server every few seconds whether the conversation changed, and a new
     message appears by itself. The inbox list does the same.
   - A message is sent with a key, so a repeat (double tap, retry on a bad connection) is stored once.
   ===================================================================== */
(function () {
    'use strict';

    var MAX = 1000;
    var LIVE_MS = 5000;
    var INBOX_MS = 8000;
    var X_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

    function el(tag, className, text) {
        var node = document.createElement(tag);

        if (className) { node.className = className; }
        if (text != null) { node.textContent = text; }

        return node;
    }

    function init() {
        var SX = window.SX;
        var base = document.body ? document.body.getAttribute('data-comments') : '';

        if (!SX || !base) { return; }

        var root = null;
        var bodyEl = null;
        var subEl = null;
        var quoteEl = null;
        var form = null;
        var area = null;
        var countEl = null;
        var sendBtn = null;
        var noteEl = null;
        var lastFocus = null;
        var editTimer = null;
        var liveTimer = null;
        var polling = false;
        var sending = false;

        // what the window is about now
        var ctx = { question: null, source: 'qa', id: null, thread: null, receivedAt: 0, rev: '0', keys: null, quote: '', deferred: null };

        /* ---------- building the window once ---------- */
        function build() {
            root = el('div', 'cm-backdrop');
            root.hidden = true;

            var modal = el('div', 'cm-modal');
            var head = el('div', 'cm-head');
            var titles = el('div', 'cm-titles');
            var close = el('button', 'cm-close');

            modal.setAttribute('role', 'dialog');
            modal.setAttribute('aria-modal', 'true');
            modal.setAttribute('aria-label', 'Comments on this question');
            modal.tabIndex = -1;

            titles.appendChild(el('strong', 'cm-title', 'Comments'));
            subEl = el('span', 'cm-sub');
            titles.appendChild(subEl);

            close.type = 'button';
            close.setAttribute('aria-label', 'Close the comments');
            close.innerHTML = X_ICON;

            head.appendChild(titles);
            head.appendChild(close);

            quoteEl = el('div', 'cm-quote');
            bodyEl = el('div', 'cm-body');

            form = el('form', 'cm-compose');
            area = el('textarea', 'cm-input');
            area.rows = 3;
            area.maxLength = MAX;
            area.placeholder = 'Write your comment...';
            area.setAttribute('aria-label', 'Your comment');

            var foot = el('div', 'cm-foot');

            countEl = el('span', 'cm-count', '0/' + MAX);
            sendBtn = el('button', 'btn btn-primary cm-send', 'Send');
            sendBtn.type = 'submit';
            sendBtn.disabled = true;
            noteEl = el('p', 'cm-note');
            noteEl.hidden = true;

            foot.appendChild(countEl);
            foot.appendChild(sendBtn);
            form.appendChild(area);
            form.appendChild(foot);

            modal.appendChild(head);
            modal.appendChild(quoteEl);
            modal.appendChild(bodyEl);
            modal.appendChild(noteEl);
            modal.appendChild(form);
            root.appendChild(modal);
            document.body.appendChild(root);

            close.addEventListener('click', closeWindow);
            root.addEventListener('mousedown', function (e) { if (e.target === root) { closeWindow(); } });

            area.addEventListener('input', function () {
                countEl.textContent = area.value.length + '/' + MAX;
                sendBtn.disabled = area.value.trim() === '';
            });

            area.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'Enter' && !sendBtn.disabled) { form.requestSubmit ? form.requestSubmit() : sendBtn.click(); }
            });

            form.addEventListener('submit', function (e) { e.preventDefault(); send(); });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !root.hidden) { closeWindow(); }
            });

            bodyEl.addEventListener('click', onBodyClick);
        }

        function openWindow() {
            if (!root) { build(); }

            lastFocus = document.activeElement;
            root.hidden = false;
            document.documentElement.classList.add('cm-open');
        }

        function closeWindow() {
            if (!root || root.hidden) { return; }

            root.hidden = true;
            document.documentElement.classList.remove('cm-open');
            clearInterval(editTimer);
            clearInterval(liveTimer);

            if (lastFocus && lastFocus.focus) { try { lastFocus.focus({ preventScroll: true }); } catch (e) { /* gone */ } }
        }

        /* ---------- drawing ---------- */
        function skeleton() {
            bodyEl.innerHTML = '<div class="cm-skel"><span class="sx-skel sx-skel-line short"></span><span class="sx-skel sx-skel-line"></span></div><div class="cm-skel"><span class="sx-skel sx-skel-line short"></span><span class="sx-skel sx-skel-line"></span></div>';
        }

        function secondsLeft(m) {
            var passed = Math.floor((Date.now() - ctx.receivedAt) / 1000);

            return Math.max(0, (m.edit_left || 0) - passed);
        }

        function bubble(m, isNew) {
            var mine = m.who === 'student';
            var wrap = el('div', 'cm-msg ' + (mine ? 'is-mine' : 'is-staff') + (isNew ? ' is-new' : ''));
            var meta = el('div', 'cm-meta');

            wrap.setAttribute('data-key', m.key);
            meta.appendChild(el('strong', null, mine ? 'You' : 'Teacher'));

            var time = el('span', null, m.ago + (m.edited ? ' (edited)' : ''));

            time.title = m.time || '';
            meta.appendChild(time);

            // the text exactly as written is kept apart: once an equation is drawn, the element no longer holds it
            var text = el('div', 'cm-text', m.body);

            text.setAttribute('data-raw', m.body);

            wrap.appendChild(meta);
            wrap.appendChild(text);

            if (mine && secondsLeft(m) > 0) {
                var actions = el('div', 'cm-actions');
                var edit = el('button', 'cm-link', 'Edit');
                var del = el('button', 'cm-link is-danger', 'Delete');

                edit.type = 'button';
                edit.setAttribute('data-act', 'edit');
                del.type = 'button';
                del.setAttribute('data-act', 'delete');
                actions.setAttribute('data-left', String(m.edit_left));
                actions.appendChild(edit);

                if (m.can_delete) { actions.appendChild(del); }

                actions.appendChild(el('span', 'cm-hint', 'You can change this for a short time.'));
                wrap.appendChild(actions);
            }

            return wrap;
        }

        // quiet = an update that arrived by itself: the reader keeps their place, new messages are marked
        function render(data, keepClock, quiet) {
            var gap = bodyEl.scrollHeight - bodyEl.scrollTop - bodyEl.clientHeight;
            var wasTop = bodyEl.scrollTop;
            var nearBottom = !quiet || gap < 90;
            var known = ctx.keys;
            var fresh = {};

            ctx.thread = data.thread;
            ctx.deferred = null;

            if (!keepClock) { ctx.receivedAt = Date.now(); }

            if (data.rev !== undefined) { ctx.rev = String(data.rev); }

            ctx.question = data.question ? data.question.id : ctx.question;
            ctx.quote = data.question && data.question.text ? data.question.text : '';

            subEl.textContent = data.question ? 'Question ID ' + data.question.id : '';
            quoteEl.textContent = ctx.quote;
            quoteEl.hidden = !ctx.quote;

            bodyEl.innerHTML = '';

            if (!data.thread || !data.thread.messages.length) {
                bodyEl.appendChild(el('p', 'cm-empty', 'No comments yet. Ask a question or share a thought about this question. A teacher will reply here.'));
            } else {
                data.thread.messages.forEach(function (m) {
                    fresh[m.key] = true;
                    bodyEl.appendChild(bubble(m, quiet && known && !known[m.key]));
                });
            }

            ctx.keys = fresh;

            var place = function () {
                if (nearBottom) { bodyEl.scrollTop = bodyEl.scrollHeight; } else { bodyEl.scrollTop = wasTop; }
            };

            place();

            // drawing the equations changes the heights, so the place is kept once more afterwards
            SX.math(bodyEl).then(place);
            SX.math(quoteEl);

            var canPost = data.can_post !== false;

            form.hidden = !canPost;
            noteEl.hidden = canPost;
            noteEl.textContent = canPost ? '' : (data.reason || 'You cannot add comments here.');

            if (canPost) {
                area.placeholder = data.thread ? 'Write a reply...' : 'Write your comment...';
            }

            clearInterval(editTimer);
            editTimer = setInterval(refreshEditable, 15000);
        }

        // the "Edit / Delete" links go away when the time for changing a message is over
        function refreshEditable() {
            if (!bodyEl) { return; }

            [].forEach.call(bodyEl.querySelectorAll('.cm-actions[data-left]'), function (box) {
                var left = parseInt(box.getAttribute('data-left'), 10) - Math.floor((Date.now() - ctx.receivedAt) / 1000);

                if (left <= 0 && box.parentNode) { box.parentNode.removeChild(box); }
            });
        }

        function showError(e, closeToo) {
            var message = (e && e.userMessage) || 'Something went wrong. Please try again.';

            if (closeToo) {
                bodyEl.innerHTML = '';
                bodyEl.appendChild(el('p', 'cm-empty', message));
                form.hidden = true;
            }

            SX.toast(message, 'error');
        }

        /* ---------- loading a conversation ---------- */
        function threadQuery() {
            var id = ctx.thread ? ctx.thread.id : ctx.id;

            return id ? '?id=' + id : '?question=' + ctx.question + '&source=' + encodeURIComponent(ctx.source);
        }

        function load(query) {
            openWindow();
            skeleton();
            form.hidden = true;
            noteEl.hidden = true;
            quoteEl.hidden = true;
            subEl.textContent = '';
            area.value = '';
            countEl.textContent = '0/' + MAX;
            sendBtn.disabled = true;
            ctx.keys = null;
            ctx.rev = '0';
            ctx.thread = null;
            clearInterval(liveTimer);

            SX.fetchJson(base + '/thread' + query).then(function (data) {
                render(data);

                if (!form.hidden) { area.focus({ preventScroll: true }); }

                liveTimer = setInterval(poll, LIVE_MS);
            }, function (e) { showError(e, true); });
        }

        /* ---------- a new message appears by itself ---------- */
        function poll() {
            if (!root || root.hidden || polling || sending || document.hidden) { return; }

            polling = true;

            SX.fetchJson(base + '/thread' + threadQuery() + '&rev=' + encodeURIComponent(ctx.rev), { retries: 0 }).then(function (data) {
                polling = false;

                if (!data || data.unchanged || root.hidden) { return; }

                // someone is changing a message right now: the update waits until that is finished
                if (bodyEl.querySelector('.cm-edit')) { ctx.deferred = data; return; }

                render(data, false, true);
            }, function () { polling = false; });
        }

        document.addEventListener('visibilitychange', function () { if (!document.hidden) { poll(); } });
        window.addEventListener('focus', poll);

        /* ---------- sending, editing, deleting ---------- */
        function send() {
            var text = area.value.trim();

            if (!text || sendBtn.getAttribute('data-sx-busy')) { return; }

            var payload = ctx.thread ? { thread: ctx.thread.id, body: text } : (ctx.id ? { thread: ctx.id, body: text } : { question: ctx.question, source: ctx.source, body: text });
            var key = SX.uuid();

            sending = true;

            SX.busy(sendBtn, function () {
                return SX.fetchJson(base, { method: 'POST', body: payload, idempotencyKey: key }).then(function (data) {
                    area.value = '';
                    countEl.textContent = '0/' + MAX;
                    sendBtn.disabled = true;
                    render(data, false, true);
                    bodyEl.scrollTop = bodyEl.scrollHeight;
                    SX.toast('Your comment was sent.', 'success', 2200);
                });
            }).then(function () { sending = false; }, function (e) {
                sending = false;
                showError(e, false);
                sendBtn.disabled = area.value.trim() === '';
            });
        }

        function stopEditing() {
            if (ctx.deferred) {
                render(ctx.deferred, true, true);
            } else {
                render({ thread: ctx.thread, question: { id: ctx.question, text: ctx.quote }, can_post: !form.hidden, rev: ctx.rev }, true, true);
            }
        }

        function onBodyClick(e) {
            var btn = e.target.closest('[data-act]');

            if (!btn) { return; }

            var wrap = btn.closest('.cm-msg');
            var key = wrap.getAttribute('data-key');
            var act = btn.getAttribute('data-act');

            if (act === 'edit') { startEdit(wrap, key); }
            else if (act === 'delete') { removeMessage(key); }
            else if (act === 'cancel') { stopEditing(); }
            else if (act === 'save') { saveEdit(wrap, key, btn); }
        }

        function startEdit(wrap, key) {
            var text = wrap.querySelector('.cm-text');
            var box = el('textarea', 'cm-input cm-edit');
            var actions = el('div', 'cm-actions');
            var save = el('button', 'btn btn-sm btn-primary', 'Save');
            var cancel = el('button', 'btn btn-sm', 'Cancel');

            // the original text, not the drawn equations
            box.value = text.getAttribute('data-raw') || text.textContent;
            box.rows = 3;
            box.maxLength = MAX;
            save.type = 'button';
            save.setAttribute('data-act', 'save');
            cancel.type = 'button';
            cancel.setAttribute('data-act', 'cancel');

            actions.appendChild(save);
            actions.appendChild(cancel);

            text.replaceWith(box);

            var old = wrap.querySelector('.cm-actions');

            if (old) { old.replaceWith(actions); } else { wrap.appendChild(actions); }

            box.focus();
        }

        function saveEdit(wrap, key, btn) {
            var box = wrap.querySelector('.cm-edit');
            var text = box.value.trim();

            if (!text) { SX.toast('The comment cannot be empty.', 'error'); return; }

            SX.busy(btn, function () {
                return SX.fetchJson(base + '/edit', { method: 'POST', body: { key: key, body: text } }).then(function (data) {
                    render(data, false, true);
                    SX.toast('Saved.', 'success', 1800);
                });
            }).catch(function (e) { showError(e, false); });
        }

        function removeMessage(key) {
            if (!window.confirm('Delete this message?')) { return; }

            SX.fetchJson(base + '/delete', { method: 'POST', body: { key: key } }).then(function (data) {
                render(data, false, true);
                SX.toast('Deleted.', 'success', 1800);
            }, function (e) { showError(e, false); });
        }

        /* ---------- what opens it ---------- */
        document.addEventListener('click', function (e) {
            var open = e.target.closest ? e.target.closest('[data-comment]') : null;

            if (open) {
                e.preventDefault();
                ctx.question = parseInt(open.getAttribute('data-comment'), 10);
                ctx.source = open.getAttribute('data-source') || 'qa';
                ctx.id = null;
                load('?question=' + ctx.question + '&source=' + encodeURIComponent(ctx.source));

                return;
            }

            var thread = e.target.closest ? e.target.closest('[data-thread]') : null;

            if (thread) {
                e.preventDefault();
                ctx.id = parseInt(thread.getAttribute('data-thread'), 10);
                ctx.question = null;
                load('?id=' + ctx.id);
            }
        });

        /* ---------- the inbox page: equations, and a list that keeps itself up to date ---------- */
        var list = document.getElementById('inbox-list');

        if (list) {
            var feed = list.getAttribute('data-feed');
            var rev = list.getAttribute('data-rev') || '';
            var page = (window.location.search.match(/[?&]page=(\d+)/) || [])[1];
            var inboxBusy = false;

            SX.math(list);

            var inboxPoll = function () {
                if (!feed || inboxBusy || document.hidden) { return; }

                inboxBusy = true;

                SX.fetchJson(feed + '?rev=' + encodeURIComponent(rev) + (page ? '&page=' + page : ''), { retries: 0 }).then(function (d) {
                    inboxBusy = false;

                    if (!d || d.unchanged) { return; }

                    var before = {};

                    [].forEach.call(list.querySelectorAll('[data-thread]'), function (item) { before[item.getAttribute('data-thread')] = item.className; });

                    rev = String(d.rev);
                    list.innerHTML = d.html;

                    // a conversation that is new, or has a new message, is marked for a moment
                    [].forEach.call(list.querySelectorAll('.inbox-row'), function (row) {
                        var item = row.querySelector('[data-thread]');
                        var was = item ? before[item.getAttribute('data-thread')] : undefined;

                        if (item && (was === undefined || (item.classList.contains('unread') && was.indexOf('unread') === -1))) { row.classList.add('is-new'); }
                    });

                    SX.math(list);
                }, function () { inboxBusy = false; });
            };

            setInterval(inboxPoll, INBOX_MS);
            document.addEventListener('visibilitychange', function () { if (!document.hidden) { inboxPoll(); } });
            window.addEventListener('focus', inboxPoll);
        }

        // a link such as /student/inbox?open=12 (from a notification) opens that conversation at once
        var params = new URLSearchParams(window.location.search);

        if (params.get('open') && list) {
            ctx.id = parseInt(params.get('open'), 10);
            load('?id=' + ctx.id);
        }
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();