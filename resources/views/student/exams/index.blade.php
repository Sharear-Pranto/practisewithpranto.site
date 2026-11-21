@extends('layouts.student')
@section('title', 'Examinations')
@section('content')
    <div class="page-head">
        <div>
            <h1>Examinations</h1>
            <div class="muted">Upcoming, ongoing and completed examinations of your courses.</div>
        </div>
    </div>

    @php
        $block = function ($rows) {
            return $rows;
        };
    @endphp

    <h2>Ongoing</h2>
    @forelse ($ongoing as $row)
        @php $v = $row['version']; $e = $row['exam']; @endphp
        <div class="card">
            <div class="page-head" style="margin: 0;">
                <div>
                    <h2 style="margin: 0;">{{ $v->title }} <span class="badge st-ongoing">{{ $row['state'] === 'in_progress' ? 'In progress' : 'Open now' }}</span></h2>
                    <div class="muted small">{{ $e->course->title }} &middot; Class {{ $e->subject->class_level }} - {{ $e->subject->name }}</div>
                    <div class="muted small">Deadline: <strong>{{ \App\Support\DateFmt::stamp($row['at']) }}</strong> &middot; Duration: {{ $v->duration_minutes }} minutes &middot; {{ $v->question_count }} questions &middot; {{ (float) $v->total_marks }} marks</div>
                    <div class="small">Time left: <strong class="count-down" data-seconds="{{ max(0, $row['at']->getTimestamp() - now()->getTimestamp()) }}">--</strong></div>
                </div>
                <a class="btn btn-primary" href="{{ route('student.exams.show', $e) }}">{{ $row['state'] === 'in_progress' ? 'Continue' : 'Open' }}</a>
            </div>
        </div>
    @empty
        <div class="card empty">No examination is open right now.</div>
    @endforelse

    <h2>Upcoming</h2>
    @forelse ($upcoming as $row)
        @php $v = $row['version']; $e = $row['exam']; @endphp
        <div class="card">
            <div class="page-head" style="margin: 0;">
                <div>
                    <h2 style="margin: 0;">{{ $v->title }} <span class="badge st-upcoming">Upcoming</span></h2>
                    <div class="muted small">{{ $e->course->title }} &middot; Class {{ $e->subject->class_level }} - {{ $e->subject->name }}</div>
                    <div class="muted small">Starts: <strong>{{ \App\Support\DateFmt::stamp($v->starts_at) }}</strong> &middot; Deadline: {{ \App\Support\DateFmt::stamp($v->ends_at) }} &middot; Duration: {{ $v->duration_minutes }} minutes</div>
                    <div class="small">Starts in: <strong class="count-down" data-seconds="{{ max(0, $v->starts_at->getTimestamp() - now()->getTimestamp()) }}">--</strong></div>
                </div>
                <a class="btn" href="{{ route('student.exams.show', $e) }}">Details</a>
            </div>
        </div>
    @empty
        <div class="card empty">No upcoming examinations.</div>
    @endforelse

    <h2>Completed</h2>
    @forelse ($completed as $row)
        @php $v = $row['version']; $e = $row['exam']; $a = $row['attempt']; @endphp
        <div class="card">
            <div class="page-head" style="margin: 0;">
                <div>
                    <h2 style="margin: 0;">{{ $v->title }}
                        @if ($row['state'] === 'submitted')<span class="badge badge-sq">Submitted</span>@else<span class="badge st-ended">Not attempted</span>@endif
                    </h2>
                    <div class="muted small">{{ $e->course->title }} &middot; Class {{ $e->subject->class_level }} - {{ $e->subject->name }}</div>
                    @if ($a)
                        <div class="muted small">Submitted {{ \App\Support\DateFmt::stamp($a->submitted_at) }} &middot; Marks: <strong>{{ (float) $a->score }} / {{ (float) $v->total_marks }}</strong></div>
                    @else
                        <div class="muted small">It closed on {{ \App\Support\DateFmt::stamp($v->ends_at) }}.</div>
                    @endif
                </div>
                <a class="btn" href="{{ $a ? route('student.exams.submitted', $e) : route('student.exams.show', $e) }}">{{ $a ? 'View' : 'Details' }}</a>
            </div>
        </div>
    @empty
        <div class="card empty">Nothing completed yet.</div>
    @endforelse

    @push('scripts')
    <script>
        (function () {
            var started = performance.now();
            var items = [].slice.call(document.querySelectorAll('.count-down'));

            function pad(n) { return n < 10 ? '0' + n : String(n); }

            function format(total) {
                var d = Math.floor(total / 86400);
                var h = Math.floor((total % 86400) / 3600);
                var m = Math.floor((total % 3600) / 60);
                var s = total % 60;

                return (d ? d + ' d ' : '') + (d || h ? pad(h) + ':' : '') + pad(m) + ':' + pad(s);
            }

            function tick() {
                var elapsed = Math.floor((performance.now() - started) / 1000);

                items.forEach(function (el) {
                    var left = Math.max(0, parseInt(el.getAttribute('data-seconds'), 10) - elapsed);
                    el.textContent = left > 0 ? format(left) : 'now';
                });
            }

            tick();
            setInterval(tick, 1000);
            setTimeout(function () { if (items.some(function (el) { return el.textContent === 'now'; })) { location.reload(); } }, 61000);
        })();
    </script>
    @endpush
@endsection