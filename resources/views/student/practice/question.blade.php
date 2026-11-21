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

    <form method="POST" action="{{ route('student.practice.answer') }}" class="card" style="max-width: 760px;">
        @csrf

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
            <label class="popt">
                <input type="radio" name="option" value="{{ $letter }}" required>
                <span class="lbl">({{ \App\Support\Bangla::OPTION_LABELS[$letter] }})</span>
                <span class="qctx">{{ $optionText }}</span>
            </label>
        @endforeach

        <button type="submit" class="btn btn-primary btn-lg">Check answer</button>
    </form>

    @include('student._math')
@endsection