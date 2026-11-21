@extends('layouts.app')
@section('title', 'Preview')

@push('head')
    <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    <script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script>
    <script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script>
@endpush

@section('content')
    @php $showAnswer = request()->boolean('answers'); @endphp

    <div class="page-head">
        <div>
            <h1>{{ $title }}</h1>
            <div class="muted">{{ $heading }}</div>
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ route('admin.exams.show', $exam) }}">Back to the examination</a>
            @if ($showAnswer)
                <a class="btn btn-primary" href="{{ request()->url() }}">Hide answers</a>
            @else
                <a class="btn btn-primary" href="{{ request()->fullUrlWithQuery(['answers' => 1]) }}">Show correct answers</a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="stat-grid" style="margin: 0;">
            <div><div class="stat-value">{{ $info['questions'] }}</div><div class="muted small">Questions</div></div>
            <div><div class="stat-value">{{ (float) $info['total'] }}</div><div class="muted small">Total marks ({{ (float) $info['perQuestion'] }} per question)</div></div>
            <div><div class="stat-value">{{ $info['duration'] ?: '-' }}</div><div class="muted small">Minutes</div></div>
            <div><div class="stat-value" style="font-size: 20px;">{{ $info['negative'] !== null ? '-' . (float) $info['negative'] : 'None' }}</div><div class="muted small">Negative marking per wrong answer</div></div>
        </div>
        <p class="muted small" style="margin: 12px 0 0;">
            @if ($info['starts_at'] && $info['ends_at'])
                Opens {{ \App\Support\DateFmt::stamp($info['starts_at']) }}, closes {{ \App\Support\DateFmt::stamp($info['ends_at']) }}.
            @else
                The schedule is not set yet.
            @endif
        </p>
        @if ($instructions)
            <div class="explain qctx"><strong>Instructions:</strong> {{ $instructions }}</div>
        @endif
    </div>

    @forelse ($questions as $i => $q)
        @include('admin.exams._question', ['q' => $q, 'number' => $i + 1, 'showAnswer' => $showAnswer])
    @empty
        <div class="card empty">This examination has no questions yet.</div>
    @endforelse

    @push('scripts')
    <script>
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
    </script>
    @endpush
@endsection