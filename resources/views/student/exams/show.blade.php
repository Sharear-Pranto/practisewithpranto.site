@extends('layouts.student')
@section('title', $version->title)
@section('content')
    @php
        $now = now();
        $submitted = $attempt && $attempt->status === 'submitted';
        $inProgress = $attempt && !$submitted;
        $upcoming = !$attempt && $version->starts_at->gt($now);
        $expired = !$attempt && $version->ends_at->lte($now);
        $open = !$attempt && !$upcoming && !$expired;
    @endphp

    <div class="page-head">
        <div>
            <h1>{{ $version->title }}</h1>
            <div class="muted">{{ $exam->course->title }} &middot; Class {{ $exam->subject->class_level }} - {{ $exam->subject->name }}</div>
        </div>
        <a class="btn" href="{{ route('student.exams') }}">All examinations</a>
    </div>

    <div class="card">
        <div class="stat-grid" style="margin: 0;">
            <div><div class="stat-value">{{ $version->question_count }}</div><div class="muted small">Questions</div></div>
            <div><div class="stat-value">{{ (float) $version->total_marks }}</div><div class="muted small">Total marks</div></div>
            <div><div class="stat-value">{{ $version->duration_minutes }}</div><div class="muted small">Minutes</div></div>
            <div><div class="stat-value" style="font-size: 20px;">{{ $version->negative_marking ? '-' . (float) $version->negative_value . ' per wrong answer' : 'None' }}</div><div class="muted small">Negative marking</div></div>
        </div>
        <p class="muted small" style="margin: 12px 0 0;">Opens {{ \App\Support\DateFmt::stamp($version->starts_at) }} &middot; Deadline {{ \App\Support\DateFmt::stamp($version->ends_at) }}</p>
        @if ($version->review_after_close)<p class="muted small" style="margin: 6px 0 0;">The correct answers can be reviewed after the examination closes.</p>@endif
        @if ($version->instructions)
            <div class="explain qctx"><strong>Instructions:</strong> {{ $version->instructions }}</div>
        @endif
    </div>

    <div class="card">
        @if ($submitted)
            <p>You submitted this examination on {{ \App\Support\DateFmt::stamp($attempt->submitted_at) }}.</p>
            <a class="btn btn-primary" href="{{ route('student.exams.submitted', $exam) }}">View my submission</a>
        @elseif ($inProgress)
            <p>Your attempt is in progress. Time left: <strong class="count-down" data-seconds="{{ \App\Services\ExamAttempts::remaining($attempt) }}">--</strong></p>
            <form method="POST" action="{{ route('student.exams.start', $exam) }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg">Continue the examination</button>
            </form>
        @elseif ($upcoming)
            <p>This examination has not started yet. It starts in <strong class="count-down" data-seconds="{{ max(0, $version->starts_at->getTimestamp() - $now->getTimestamp()) }}">--</strong>.</p>
            <button type="button" class="btn btn-lg" disabled>Not open yet</button>
        @elseif ($expired)
            <p>This examination has closed. It is no longer possible to start it.</p>
        @elseif ($open)
            <p>Once you start, the timer runs for <strong>{{ $version->duration_minutes }} minutes</strong> (or until the deadline, whichever comes first) and cannot be paused. You can take this examination only once.</p>
            <form method="POST" action="{{ route('student.exams.start', $exam) }}" onsubmit="return confirm('Start the examination now? The timer starts immediately and cannot be paused.');">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg">Start the examination</button>
            </form>
        @endif
    </div>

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

                    if (left === 0 && !el.getAttribute('data-done')) {
                        el.setAttribute('data-done', '1');
                        setTimeout(function () { location.reload(); }, 1500);
                    }
                });
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
    @endpush
@endsection