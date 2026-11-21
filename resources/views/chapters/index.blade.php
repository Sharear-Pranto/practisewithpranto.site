@extends('layouts.app')
@section('title', 'Chapters')
@section('content')
    <div class="page-head">
        <div>
            <h1>Chapters</h1>
            <div class="muted">Organise the chapters of each subject. Click a number to see those questions.</div>
        </div>
    </div>

    <div class="subject-tabs" id="subject-tabs" role="tablist" aria-label="Subjects" hidden></div>

    @foreach ($subjects as $subject)
        @php
            $chapterCount = $subject->chapters->count();
            $subjectTotal = 0;

            foreach ($subject->chapters as $c) {
                $st = $stats->get($c->id);
                $subjectTotal += (int) ($st->mcq ?? 0) + (int) ($st->cq ?? 0) + (int) ($st->sq ?? 0);
            }

            $subjectLabel = 'Class ' . $subject->class_level . ' - ' . $subject->name;
        @endphp
        <section class="card subject-panel" id="subject-{{ $subject->id }}" data-label="{{ $subjectLabel }}" data-count="{{ $chapterCount }}">
            <div class="panel-head">
                <div>
                    <h2>{{ $subjectLabel }}</h2>
                    <div class="muted small">{{ $chapterCount }} chapter(s) &middot; {{ $subjectTotal }} question(s)</div>
                </div>
                <form method="POST" action="{{ url('/chapters') }}" @cannot('chapters.manage') hidden @endcannot class="add-chapter">
                    @csrf
                    <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                    <input type="text" name="name" maxlength="150" placeholder="New chapter name" aria-label="New chapter name for {{ $subjectLabel }}" required>
                    <button type="submit" class="btn btn-primary"><svg class="ic"><use href="#i-plus"/></svg> Add chapter</button>
                </form>
            </div>

            @if ($subject->chapters->isEmpty())
                <p class="empty">No chapters yet. Add the first one above.</p>
            @else
                <ul class="chapter-list">
                    @foreach ($subject->chapters as $chapter)
                        @php
                            $others = $subject->chapters->where('id', '!=', $chapter->id);
                            $s = $stats->get($chapter->id);
                            $mcq = (int) ($s->mcq ?? 0);
                            $ctx = (int) ($s->ctx ?? 0);
                            $cq = (int) ($s->cq ?? 0);
                            $sq = (int) ($s->sq ?? 0);
                            $total = $mcq + $cq + $sq;
                            $base = url('/questions') . '?chapter_id=' . $chapter->id;
                        @endphp
                        <li class="chapter-row">
                            <div class="ch-main">
                                <div class="ch-name">{{ $chapter->name }}</div>
                                <div class="ch-counts">
                                    @if ($mcq + $ctx > 0)
                                        <a class="ch-pill" href="{{ $base . '&kind=mcq' }}">MCQ <b>{{ $mcq }}</b>@if ($ctx > 0)<small>+{{ $ctx }} ctx</small>@endif</a>
                                    @else
                                        <span class="ch-pill zero">MCQ <b>0</b></span>
                                    @endif

                                    @if ($cq > 0)
                                        <a class="ch-pill" href="{{ $base . '&kind=cq' }}">CQ <b>{{ $cq }}</b></a>
                                    @else
                                        <span class="ch-pill zero">CQ <b>0</b></span>
                                    @endif

                                    @if ($sq > 0)
                                        <a class="ch-pill" href="{{ $base . '&kind=sq' }}">SQ <b>{{ $sq }}</b></a>
                                    @else
                                        <span class="ch-pill zero">SQ <b>0</b></span>
                                    @endif

                                    @if ($total > 0)
                                        <a class="ch-pill total" href="{{ $base }}">Total <b>{{ $total }}</b></a>
                                    @else
                                        <span class="ch-pill total zero">Total <b>0</b></span>
                                    @endif
                                </div>
                            </div>

                            <div class="ch-actions">
                                <details class="pop">
                                    <summary class="btn btn-sm" @cannot('chapters.manage') hidden @endcannot><svg class="ic"><use href="#i-edit"/></svg> Rename</summary>
                                    <div class="pop-panel">
                                        <form method="POST" action="{{ url('/chapters/' . $chapter->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <label for="rename-{{ $chapter->id }}">Chapter name</label>
                                            <input type="text" id="rename-{{ $chapter->id }}" name="name" value="{{ $chapter->name }}" maxlength="150" required>
                                            <button type="submit" class="btn btn-primary btn-sm"><svg class="ic"><use href="#i-check"/></svg> Save name</button>
                                        </form>
                                    </div>
                                </details>

                                <details class="pop">
                                    <summary class="btn btn-sm btn-danger" @cannot('chapters.delete') hidden @endcannot><svg class="ic"><use href="#i-trash"/></svg> Delete</summary>
                                    <div class="pop-panel">
                                        @if ($chapter->questions_count === 0)
                                            <form method="POST" action="{{ url('/chapters/' . $chapter->id) }}" onsubmit="return confirm('Delete this empty chapter?');">
                                                @csrf
                                                @method('DELETE')
                                                <p>This chapter has no questions. Delete it?</p>
                                                <button type="submit" class="btn btn-danger btn-sm"><svg class="ic"><use href="#i-trash"/></svg> Delete chapter</button>
                                            </form>
                                        @elseif ($others->isEmpty())
                                            <p class="muted">This is the only chapter of the subject and it has questions. Add another chapter first, so its questions have a place to move to.</p>
                                        @else
                                            <form method="POST" action="{{ url('/chapters/' . $chapter->id) }}" onsubmit="return confirm('Move {{ $chapter->questions_count }} question(s) to the chosen chapter and delete this chapter?');">
                                                @csrf
                                                @method('DELETE')
                                                <p>{{ $chapter->questions_count }} question(s) will be moved to another chapter of this subject.</p>
                                                <label for="move-{{ $chapter->id }}">Move questions to</label>
                                                <select id="move-{{ $chapter->id }}" name="move_to" required>
                                                    <option value="">Choose chapter</option>
                                                    @foreach ($others as $other)
                                                        <option value="{{ $other->id }}">{{ $other->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-danger btn-sm"><svg class="ic"><use href="#i-trash"/></svg> Move and delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </details>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endforeach
@endsection

@push('scripts')
<script>
(function () {
    var panels = [].slice.call(document.querySelectorAll('.subject-panel'));
    var holder = document.getElementById('subject-tabs');

    if (!panels.length || !holder) { return; }

    var store = null;
    try { store = window.localStorage; } catch (e) {}
    var key = 'qg_chapter_tab';

    function show(id) {
        panels.forEach(function (p) { p.hidden = p.id !== id; });

        holder.querySelectorAll('.tab').forEach(function (b) {
            var on = b.getAttribute('data-target') === id;
            b.classList.toggle('active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });

        if (store) { try { store.setItem(key, id); } catch (e) {} }
    }

    panels.forEach(function (p) {
        var button = document.createElement('button');
        var name = document.createElement('span');
        var count = document.createElement('i');

        name.textContent = p.getAttribute('data-label');
        count.textContent = p.getAttribute('data-count');

        button.type = 'button';
        button.className = 'tab';
        button.setAttribute('role', 'tab');
        button.setAttribute('data-target', p.id);
        button.appendChild(name);
        button.appendChild(count);
        button.addEventListener('click', function () { show(p.id); });

        holder.appendChild(button);
    });

    var wanted = (location.hash || '').replace('#', '');

    if (!wanted || !document.getElementById(wanted)) {
        wanted = store ? (store.getItem(key) || '') : '';
    }

    if (!wanted || !document.getElementById(wanted)) {
        wanted = panels[0].id;
    }

    holder.hidden = false;
    show(wanted);

    // small pop-up boxes (Rename / Delete): one open at a time, closed by Esc or a click elsewhere
    function closeAll(except) {
        document.querySelectorAll('details.pop[open]').forEach(function (d) { if (d !== except) { d.open = false; } });
    }

    document.addEventListener('toggle', function (e) {
        var d = e.target;

        if (!d.classList || !d.classList.contains('pop') || !d.open) { return; }

        closeAll(d);

        var field = d.querySelector('input[type="text"], select');

        if (field) { field.focus(); }
    }, true);

    document.addEventListener('click', function (e) {
        if (!e.target.closest || !e.target.closest('details.pop')) { closeAll(null); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeAll(null); }
    });
})();
</script>
@endpush