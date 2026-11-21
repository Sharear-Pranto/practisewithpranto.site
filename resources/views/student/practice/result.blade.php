@extends('layouts.student')
@section('title', 'MCQ practice')
@section('content')
    <div class="page-head">
        <h1>Question {{ $number }}</h1>
        <form method="POST" action="{{ route('student.practice.finish') }}">
            @csrf
            <button type="submit" class="btn">End practice</button>
        </form>
    </div>

    <div class="card" style="max-width: 760px;">
        @if ($isCorrect)
            <div class="verdict ok">Correct! Well done.</div>
        @else
            <div class="verdict bad">Incorrect. The correct answer is ({{ \App\Support\Bangla::OPTION_LABELS[$correct] ?? '?' }}).</div>
        @endif

        @if ($context)
            <p class="qctx"><em>{{ $context }}</em></p>
        @endif
        @if ($image0)
            <p><img class="qimage" src="{{ asset($image0) }}" alt=""></p>
        @endif
        @if ($context2)
            <p class="qctx"><em>{{ $context2 }}</em></p>
        @endif
        @if ($image)
            <p><img class="qimage" src="{{ asset($image) }}" alt=""></p>
        @endif

        <p class="qctx"><strong>{{ $text }}</strong></p>

        @foreach ($options as $letter => $optionText)
            @php
                $state = $letter === $correct ? 'correct' : ($letter === $selected ? 'wrong' : '');
            @endphp
            <div class="popt {{ $state }}">
                <span class="lbl">({{ \App\Support\Bangla::OPTION_LABELS[$letter] }})</span>
                <span class="qctx">{{ $optionText }}</span>
                @if ($letter === $selected)<span class="badge">Your answer</span>@endif
                @if ($letter === $correct)<span class="badge badge-sq">Correct answer</span>@endif
            </div>
        @endforeach

        @if ($explanation)
            <div class="explain qctx"><strong>Explanation:</strong> {{ $explanation }}</div>
        @endif

        <form method="POST" action="{{ route('student.practice.next') }}" style="margin-top: 16px;">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg">Next question</button>
        </form>
    </div>

    @include('student._math')
@endsection