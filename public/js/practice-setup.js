/* =====================================================================
   MCQ practice, step by step: choose a course, then its chapters.
   A main chapter (for example "...-4.1", "...-4.2" grouped under one title) expands to show its parts.
   Ticking a main chapter ticks every part; parts can then be unticked one by one.
   ===================================================================== */
(function () {
    'use strict';

    function el(tag, className, text) {
        var node = document.createElement(tag);

        if (className) { node.className = className; }
        if (text != null) { node.textContent = text; }

        return node;
    }

    function init() {
        var form = document.getElementById('practice-setup');
        var dataEl = document.getElementById('practice-data');

        if (!form || !dataEl) { return; }

        var data = JSON.parse(dataEl.textContent);
        var courses = data.courses || [];

        var courseList = document.getElementById('course-list');
        var stepChapters = document.getElementById('step-chapters');
        var stepOptions = document.getElementById('step-options');
        var chapterList = document.getElementById('chapter-list');
        var courseInput = document.getElementById('course-input');
        var hidden = document.getElementById('hidden-inputs');
        var countEl = document.getElementById('sel-count');
        var startBtn = document.getElementById('start-btn');

        var course = null;
        var selected = {};   // chapter id -> true
        var expanded = {};   // main chapter key -> true
        var groups = [];     // rendered main chapters
        var singles = [];    // rendered normal chapters
        var allIds = [];

        function ids(group) {
            return group.parts.map(function (part) { return part.id; });
        }

        function pickRow(text, extraClass) {
            var row = el('label', 'pick-row' + (extraClass ? ' ' + extraClass : ''));
            var input = el('input', 'pick-input');

            input.type = 'checkbox';
            row.appendChild(input);
            row.appendChild(el('span', 'pick-box'));
            row.appendChild(el('span', 'pick-title', text));

            return { row: row, input: input };
        }

        function renderCourses() {
            courseList.innerHTML = '';

            courses.forEach(function (c) {
                var card = el('button', 'pick-card');

                card.type = 'button';
                card.setAttribute('data-course', c.id);
                card.setAttribute('aria-pressed', 'false');
                card.appendChild(el('span', 'pick-card-title', c.title));
                card.addEventListener('click', function () { chooseCourse(c.id, true); });
                courseList.appendChild(card);
            });
        }

        function renderSingle(group, block) {
            var part = group.parts[0];
            var r = pickRow(group.title);

            r.input.addEventListener('change', function () {
                if (r.input.checked) { selected[part.id] = true; } else { delete selected[part.id]; }

                sync();
            });

            singles.push({ id: part.id, input: r.input });
            block.appendChild(r.row);
        }

        function renderGroup(group, block) {
            var wrap = el('div', 'pick-group');
            var head = el('div', 'pick-group-head');
            var main = pickRow(group.title, 'is-main');
            var toggle = el('button', 'pick-toggle');
            var parts = el('div', 'pick-parts');
            var partInputs = {};

            toggle.type = 'button';
            toggle.setAttribute('aria-label', 'Show or hide the parts of ' + group.title);
            toggle.addEventListener('click', function () {
                expanded[group.key] = !expanded[group.key];
                sync();
            });

            // a main chapter selects all of its parts, and opens them so they can be changed
            main.input.addEventListener('change', function () {
                ids(group).forEach(function (id) {
                    if (main.input.checked) { selected[id] = true; } else { delete selected[id]; }
                });

                if (main.input.checked) { expanded[group.key] = true; }

                sync();
            });

            group.parts.forEach(function (part) {
                var r = pickRow(part.label || part.name, 'is-part');

                r.input.addEventListener('change', function () {
                    if (r.input.checked) { selected[part.id] = true; } else { delete selected[part.id]; }

                    sync();
                });

                partInputs[part.id] = r.input;
                parts.appendChild(r.row);
            });

            head.appendChild(main.row);
            head.appendChild(toggle);
            wrap.appendChild(head);
            wrap.appendChild(parts);
            block.appendChild(wrap);

            groups.push({ group: group, main: main.input, toggle: toggle, parts: parts, partInputs: partInputs });
        }

        function renderChapters() {
            chapterList.innerHTML = '';
            groups = [];
            singles = [];
            allIds = [];

            course.sections.forEach(function (section) {
                var block = el('section', 'pick-section');

                block.appendChild(el('h3', 'pick-section-title', section.label));

                section.groups.forEach(function (group) {
                    ids(group).forEach(function (id) { allIds.push(id); });

                    if (group.multi) { renderGroup(group, block); } else { renderSingle(group, block); }
                });

                chapterList.appendChild(block);
            });

            if (!allIds.length) {
                chapterList.appendChild(el('div', 'card empty', 'This course has no chapters yet.'));
            }

            sync();
        }

        function sync() {
            groups.forEach(function (g) {
                var all = ids(g.group);
                var count = all.filter(function (id) { return selected[id]; }).length;

                all.forEach(function (id) { g.partInputs[id].checked = !!selected[id]; });

                g.main.checked = count === all.length;
                g.main.indeterminate = count > 0 && count < all.length;
                g.parts.hidden = !expanded[g.group.key];
                g.toggle.setAttribute('aria-expanded', expanded[g.group.key] ? 'true' : 'false');
            });

            singles.forEach(function (s) { s.input.checked = !!selected[s.id]; });

            // what is sent: every chosen chapter, and the main chapters that are chosen as a whole
            hidden.innerHTML = '';

            allIds.forEach(function (id) {
                if (!selected[id]) { return; }

                var input = el('input');

                input.type = 'hidden';
                input.name = 'chapter_ids[]';
                input.value = id;
                hidden.appendChild(input);
            });

            groups.forEach(function (g) {
                var all = ids(g.group);

                if (all.every(function (id) { return selected[id]; })) {
                    var input = el('input');

                    input.type = 'hidden';
                    input.name = 'main[]';
                    input.value = g.group.key;
                    hidden.appendChild(input);
                }
            });

            var n = allIds.filter(function (id) { return selected[id]; }).length;

            countEl.textContent = n === 0 ? 'Nothing selected yet' : n + (n === 1 ? ' chapter selected' : ' chapters selected');
            startBtn.disabled = n === 0;
            startBtn.textContent = n === 0 ? 'Choose chapters to start' : 'Start practice (' + n + (n === 1 ? ' chapter)' : ' chapters)');
        }

        function chooseCourse(id, reset) {
            course = courses.filter(function (c) { return c.id === id; })[0] || null;

            [].forEach.call(courseList.children, function (card) {
                card.setAttribute('aria-pressed', course && String(course.id) === card.getAttribute('data-course') ? 'true' : 'false');
            });

            if (!course) { return; }

            if (reset) {
                selected = {};
                expanded = {};
            }

            courseInput.value = course.id;
            stepChapters.hidden = false;
            stepOptions.hidden = false;
            renderChapters();

            if (reset) {
                stepChapters.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        document.getElementById('sel-all').addEventListener('click', function () {
            allIds.forEach(function (id) { selected[id] = true; });
            sync();
        });

        document.getElementById('sel-none').addEventListener('click', function () {
            selected = {};
            sync();
        });

        form.addEventListener('submit', function (e) {
            if (startBtn.disabled) { e.preventDefault(); return; }

            startBtn.disabled = true;
            startBtn.classList.add('sx-busy');
            startBtn.textContent = 'Starting...';
        });

        // coming back with the browser's Back button must not leave the button stuck
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) { startBtn.classList.remove('sx-busy'); sync(); }
        });

        renderCourses();

        // a chosen course and chapters: from a validation error (old input) or from a link such as "Practice" on the course page
        var wantCourse = (data.old && data.old.course) ? parseInt(data.old.course, 10) : (data.preselect ? data.preselect.course : null);
        var wantChapters = (data.old && data.old.chapters && data.old.chapters.length) ? data.old.chapters : ((data.preselect && data.preselect.chapters) || []);

        if (wantCourse) {
            chooseCourse(wantCourse, false);

            wantChapters.forEach(function (id) { selected[id] = true; });

            groups.forEach(function (g) {
                if (ids(g.group).some(function (id) { return selected[id]; })) { expanded[g.group.key] = true; }
            });

            sync();
        }
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();