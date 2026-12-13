/* =====================================================================
   Notifications for students, moderators and the Admin.
   The bell opens a small floating panel (no new page). Every few seconds the server is asked, in a very
   light request, whether anything is new; when something is, the count, the panel and a short message
   update by themselves. The panel closes with the X, the bell again, Escape or a click outside it.
   ===================================================================== */
(function () {
    'use strict';

    var POLL_MS = 8000;

    var X_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

    function el(tag, className, text) {
        var node = document.createElement(tag);

        if (className) { node.className = className; }
        if (text != null) { node.textContent = text; }

        return node;
    }

    function init() {
        var bells = [].slice.call(document.querySelectorAll('[data-bell]'));

        if (!bells.length) { return; }

        var feedUrl = bells[0].getAttribute('data-feed');
        var readAllUrl = bells[0].getAttribute('data-read-all');
        var pageUrl = bells[0].getAttribute('data-page');
        var baseTitle = document.title.replace(/^\(\d+\+?\)\s*/, '');

        var panel = null;
        var bodyEl = null;
        var newEl = null;
        var readAllBtn = null;
        var activeBell = null;
        var items = null;          // the last list received (null until the panel was opened once)
        var latest = null;         // the newest notification id seen so far
        var unread = 0;
        var stopped = false;       // the session ended: no more asking
        var polling = false;
        var loading = false;

        var firstBadge = bells[0].querySelector('.bell-count');

        if (firstBadge) { unread = parseInt(firstBadge.textContent, 10) || 0; }

        function token() {
            var meta = document.querySelector('meta[name="csrf-token"]');

            if (meta) { return meta.getAttribute('content'); }

            var input = document.querySelector('input[name="_token"]');

            return input ? input.value : '';
        }

        function request(url, method) {
            return fetch(url, {
                method: method || 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token() },
                credentials: 'same-origin'
            }).then(function (res) {
                // an ended session answers with a page, not with data
                if (res.redirected || !/json/.test(res.headers.get('content-type') || '')) {
                    stopped = true;

                    throw new Error('session');
                }

                if (!res.ok) { throw new Error('http ' + res.status); }

                return res.json();
            });
        }

        /* ---------- the number on the bell, in the tab title, and in the panel ---------- */
        function setUnread(n) {
            unread = Math.max(0, n);

            bells.forEach(function (bell) {
                var badge = bell.querySelector('.bell-count');

                if (unread > 0) {
                    if (!badge) { badge = el('span', 'bell-count'); bell.appendChild(badge); }

                    badge.textContent = unread > 99 ? '99+' : String(unread);
                } else if (badge) {
                    badge.parentNode.removeChild(badge);
                }

                bell.setAttribute('aria-label', 'Notifications' + (unread ? ', ' + unread + ' unread' : ''));
            });

            document.title = (unread > 0 ? '(' + (unread > 99 ? '99+' : unread) + ') ' : '') + baseTitle;

            if (newEl) { newEl.textContent = unread > 0 ? unread + ' new' : ''; }
            if (readAllBtn) { readAllBtn.hidden = unread === 0; }
        }

        /* ---------- a short message for something new ---------- */
        var toastBox = null;

        function toast(message) {
            if (window.SX && window.SX.toast) { window.SX.toast(message, 'info', 5000); return; }

            if (!toastBox) {
                toastBox = el('div', 'sx-toasts');
                toastBox.setAttribute('aria-live', 'polite');
                document.body.appendChild(toastBox);
            }

            var node = el('div', 'sx-toast sx-toast-info', message);

            node.addEventListener('click', function () { if (node.parentNode) { node.parentNode.removeChild(node); } });
            toastBox.appendChild(node);

            setTimeout(function () { if (node.parentNode) { node.parentNode.removeChild(node); } }, 5000);
        }

        /* ---------- the panel ---------- */
        function build() {
            panel = el('div', 'nt-panel');
            panel.setAttribute('role', 'dialog');
            panel.setAttribute('aria-label', 'Notifications');
            panel.tabIndex = -1;
            panel.hidden = true;

            var head = el('div', 'nt-head');
            var close = el('button', 'nt-close');

            newEl = el('span', 'nt-new');
            readAllBtn = el('button', 'nt-readall', 'Mark all as read');
            readAllBtn.type = 'button';
            readAllBtn.hidden = unread === 0;
            close.type = 'button';
            close.setAttribute('aria-label', 'Close notifications');
            close.innerHTML = X_ICON;

            head.appendChild(el('strong', 'nt-title', 'Notifications'));
            head.appendChild(newEl);
            head.appendChild(readAllBtn);
            head.appendChild(close);

            bodyEl = el('div', 'nt-body');

            var foot = el('div', 'nt-foot');
            var all = el('a', 'nt-all', 'See all notifications');

            all.href = pageUrl;
            foot.appendChild(all);

            panel.appendChild(head);
            panel.appendChild(bodyEl);
            panel.appendChild(foot);
            document.body.appendChild(panel);

            close.addEventListener('click', closePanel);
            readAllBtn.addEventListener('click', markAll);

            setUnread(unread);
        }

        function skeleton() {
            bodyEl.innerHTML = '<div class="nt-skel"><span class="sx-skel sx-skel-line short"></span><span class="sx-skel sx-skel-line"></span></div><div class="nt-skel"><span class="sx-skel sx-skel-line short"></span><span class="sx-skel sx-skel-line"></span></div><div class="nt-skel"><span class="sx-skel sx-skel-line short"></span><span class="sx-skel sx-skel-line"></span></div>';
        }

        function renderList() {
            if (!bodyEl || items === null) { return; }

            bodyEl.innerHTML = '';

            if (!items.length) {
                bodyEl.appendChild(el('p', 'nt-empty', 'No notifications yet.'));

                return;
            }

            var ul = el('ul', 'nt-list');

            items.forEach(function (n) {
                var li = el('li');
                var a = el('a', 'nt-item' + (n.read ? '' : ' unread'));

                a.href = n.open;
                a.title = n.time || '';
                a.appendChild(el('span', 'nt-item-title', n.title));

                if (n.body) { a.appendChild(el('span', 'nt-item-body', n.body)); }

                a.appendChild(el('span', 'nt-item-time', n.ago));

                // opening it marks it as read on the server; here the panel just shows it at once
                a.addEventListener('click', function () {
                    if (a.classList.contains('unread')) {
                        a.classList.remove('unread');
                        setUnread(unread - 1);
                    }
                });

                li.appendChild(a);
                ul.appendChild(li);
            });

            bodyEl.appendChild(ul);
        }

        function showError() {
            if (!bodyEl) { return; }

            bodyEl.innerHTML = '';

            var box = el('div', 'nt-error');
            var retry = el('button', 'btn btn-sm', 'Try again');

            retry.type = 'button';
            retry.addEventListener('click', function () { skeleton(); loadList(false).catch(showError); });

            box.appendChild(el('p', null, 'The notifications could not be loaded.'));
            box.appendChild(retry);
            bodyEl.appendChild(box);
        }

        // asks for the list; with announce = true, anything newer than before is announced in a short message
        function loadList(announce) {
            if (loading) { return Promise.resolve(); }

            loading = true;

            return request(feedUrl).then(function (d) {
                loading = false;

                var before = latest;
                var fresh = d.items.filter(function (n) { return !n.read && before !== null && n.id > before; });

                items = d.items;
                latest = Math.max(latest || 0, d.latest);
                setUnread(d.unread);
                renderList();

                if (announce && fresh.length) {
                    toast(fresh.length === 1 ? fresh[0].title : fresh.length + ' new notifications');
                }
            }, function (e) {
                loading = false;

                throw e;
            });
        }

        function isOpen() { return !!panel && !panel.hidden; }

        function visibleBell() {
            var shown = bells.filter(function (b) { return b.getClientRects().length > 0; });

            return shown[0] || bells[0];
        }

        function place() {
            var bell = (activeBell && activeBell.getClientRects().length) ? activeBell : visibleBell();
            var r = bell.getBoundingClientRect();
            var vw = window.innerWidth;
            var bar = document.getElementById('topbar');
            var barBottom = bar ? bar.getBoundingClientRect().bottom : r.bottom;
            var top;

            if (vw <= 640) {
                top = barBottom + 6;
                panel.style.left = '8px';
                panel.style.right = '8px';
                panel.style.width = 'auto';
            } else {
                top = Math.max(r.bottom + 10, barBottom + 6);
                panel.style.left = 'auto';
                panel.style.right = Math.max(8, vw - r.right - 8) + 'px';
                panel.style.width = '';
            }

            panel.style.top = top + 'px';
            panel.style.maxHeight = Math.max(240, window.innerHeight - top - 12) + 'px';
        }

        function openPanel(bell) {
            if (!panel) { build(); }

            activeBell = bell;
            place();
            panel.hidden = false;

            bells.forEach(function (b) { b.setAttribute('aria-expanded', b === bell ? 'true' : 'false'); });

            if (items === null) { skeleton(); } else { renderList(); }

            loadList(false).catch(showError);
            panel.focus({ preventScroll: true });
        }

        function closePanel() {
            if (!isOpen()) { return; }

            panel.hidden = true;
            bells.forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });

            if (activeBell) { activeBell.focus({ preventScroll: true }); }
        }

        function markAll() {
            request(readAllUrl, 'POST').then(function () {
                if (items) { items.forEach(function (n) { n.read = true; }); renderList(); }

                setUnread(0);
            }, function () { toast('Could not mark them as read. Please try again.'); });
        }

        bells.forEach(function (bell) {
            bell.addEventListener('click', function (e) {
                e.preventDefault();

                if (isOpen() && activeBell === bell) { closePanel(); } else { openPanel(bell); }
            });
        });

        document.addEventListener('click', function (e) {
            if (!isOpen()) { return; }

            if (panel.contains(e.target) || bells.some(function (b) { return b.contains(e.target); })) { return; }

            closePanel();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isOpen()) { closePanel(); }
        });

        window.addEventListener('resize', function () { if (isOpen()) { place(); } });

        /* ---------- the number on the Inbox link of the student menu ---------- */
        function setInbox(count) {
            [].forEach.call(document.querySelectorAll('[data-inbox]'), function (link) {
                var badge = link.querySelector('.nav-badge');

                if (count > 0) {
                    if (!badge) { badge = el('span', 'nav-badge'); link.appendChild(badge); }

                    badge.textContent = String(count);
                } else if (badge) {
                    badge.parentNode.removeChild(badge);
                }
            });
        }

        /* ---------- asking the server every few seconds whether anything is new ---------- */
        function poll() {
            if (stopped || polling || document.hidden) { return; }

            polling = true;

            request(feedUrl + (feedUrl.indexOf('?') === -1 ? '?' : '&') + 'mode=count').then(function (d) {
                polling = false;

                if (typeof d.inbox === 'number') { setInbox(d.inbox); }

                if (latest === null) {
                    // the first answer only tells where things stand
                    latest = d.latest;
                    setUnread(d.unread);

                    return;
                }

                var isNew = d.latest > latest;
                var changed = d.unread !== unread;

                if (isNew || (changed && isOpen())) {
                    loadList(isNew).catch(function () { /* the next round tries again */ });
                } else if (changed) {
                    setUnread(d.unread);
                }
            }, function () { polling = false; });
        }

        setInterval(poll, POLL_MS);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) { poll(); } });
        window.addEventListener('focus', poll);
        window.addEventListener('online', poll);

        poll();
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();