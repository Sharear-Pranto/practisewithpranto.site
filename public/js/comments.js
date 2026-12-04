/* =====================================================================
   Comments on a question, in a window over the page (no new page).
   Any element with data-comment="QUESTION_ID" data-source="qa|practice" opens the conversation about that
   question; an element with data-thread="ID" opens an existing conversation (the inbox uses it).
   A message is sent with a key, so a repeat (double tap, retry on a bad connection) is stored once.
   ===================================================================== */
(function () {
    'use strict';

    var MAX = 1000;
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

        // what the window is about now
        var ctx = { question: null, source: 'qa', id: null, thread: null, receivedAt: 0 };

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

        function bubble(m) {
            var mine = m.who === 'student';
            var wrap = el('div', 'cm-msg ' + (mine ? 'is-mine' : 'is-staff'));
            var meta = el('div', 'cm-meta');

            wrap.setAttribute('data-key', m.key);
            meta.appendChild(el('strong', null, mine ? 'You' : 'Teacher'));

            var time = el('span', null, m.ago + (m.edited ? ' (edited)' : ''));

            time.title = m.time || '';
            meta.appendChild(time);

            var text = el('div', 'cm-text', m.body);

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

        function render(data, keepClock) {
            ctx.thread = data.thread;

            if (!keepClock) { ctx.receivedAt = Date.now(); }

            ctx.question = data.question ? data.question.id : ctx.question;

            subEl.textContent = data.question ? 'Question ID ' + data.question.id : '';
            quoteEl.textContent = data.question && data.question.text ? data.question.text : '';
            quoteEl.hidden = !(data.question && data.question.text);

            bodyEl.innerHTML = '';

            if (!data.thread || !data.thread.messages.length) {
                bodyEl.appendChild(el('p', 'cm-empty', 'No comments yet. Ask a question or share a thought about this question. A teacher will reply here.'));
            } else {
                data.thread.messages.forEach(function (m) { bodyEl.appendChild(bubble(m)); });
                bodyEl.scrollTop = bodyEl.scrollHeight;
            }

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

            [].forEach.call(bodyEl.querySelectorAll('.cm-actions'), function (box) {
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

            SX.fetchJson(base + '/thread' + query).then(function (data) {
                render(data);

                if (!form.hidden) { area.focus({ preventScroll: true }); }
            }, function (e) { showError(e, true); });
        }

        /* ---------- sending, editing, deleting ---------- */
        function send() {
            var text = area.value.trim();

            if (!text || sendBtn.getAttribute('data-sx-busy')) { return; }

            var payload = ctx.id ? { thread: ctx.id, body: text } : { question: ctx.question, source: ctx.source, body: text };
            var key = SX.uuid();

            SX.busy(sendBtn, function () {
                return SX.fetchJson(base, { method: 'POST', body: payload, idempotencyKey: key }).then(function (data) {
                    area.value = '';
                    countEl.textContent = '0/' + MAX;
                    sendBtn.disabled = true;
                    render(data);
                    SX.toast('Your comment was sent.', 'success', 2200);
                });
            }).catch(function (e) { showError(e, false); sendBtn.disabled = area.value.trim() === ''; });
        }

        function onBodyClick(e) {
            var btn = e.target.closest('[data-act]');

            if (!btn) { return; }

            var wrap = btn.closest('.cm-msg');
            var key = wrap.getAttribute('data-key');
            var act = btn.getAttribute('data-act');

            if (act === 'edit') { startEdit(wrap, key); }
            else if (act === 'delete') { removeMessage(key); }
            else if (act === 'cancel') { render({ thread: ctx.thread, question: { id: ctx.question, text: quoteEl.textContent }, can_post: !form.hidden }, true); }
            else if (act === 'save') { saveEdit(wrap, key, btn); }
        }

        function startEdit(wrap, key) {
            var text = wrap.querySelector('.cm-text');
            var old = text.textContent;
            var box = el('textarea', 'cm-input cm-edit');
            var actions = el('div', 'cm-actions');
            var save = el('button', 'btn btn-sm btn-primary', 'Save');
            var cancel = el('button', 'btn btn-sm', 'Cancel');

            box.value = old;
            box.rows = 3;
            box.maxLength = MAX;
            save.type = 'button';
            save.setAttribute('data-act', 'save');
            cancel.type = 'button';
            cancel.setAttribute('data-act', 'cancel');

            actions.appendChild(save);
            actions.appendChild(cancel);

            text.replaceWith(box);

            var old2 = wrap.querySelector('.cm-actions');

            if (old2) { old2.replaceWith(actions); } else { wrap.appendChild(actions); }

            box.focus();
        }

        function saveEdit(wrap, key, btn) {
            var box = wrap.querySelector('.cm-edit');
            var text = box.value.trim();

            if (!text) { SX.toast('The comment cannot be empty.', 'error'); return; }

            SX.busy(btn, function () {
                return SX.fetchJson(base + '/edit', { method: 'POST', body: { key: key, body: text } }).then(function (data) {
                    render(data);
                    SX.toast('Saved.', 'success', 1800);
                });
            }).catch(function (e) { showError(e, false); });
        }

        function removeMessage(key) {
            if (!window.confirm('Delete this message?')) { return; }

            SX.fetchJson(base + '/delete', { method: 'POST', body: { key: key } }).then(function (data) {
                render(data);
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

        // a link such as /student/inbox?open=12 (from a notification) opens that conversation at once
        var params = new URLSearchParams(window.location.search);

        if (params.get('open') && document.getElementById('inbox-list')) {
            ctx.id = parseInt(params.get('open'), 10);
            load('?id=' + ctx.id);
        }
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();