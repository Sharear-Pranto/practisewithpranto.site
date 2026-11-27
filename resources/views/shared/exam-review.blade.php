@php
    $num = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.') ?: '0';
@endphp
@foreach ($items as $item)
    <article class="mcq-card review-card is-{{ $item['status'] }}">
        <div class="mcq-head">
            <span class="mcq-no">Question {{ $item['number'] }}</span>
            <span class="review-result">
                @if ($item['status'] === 'correct')
                    <span class="badge badge-sq">Correct</span>
                @elseif ($item['status'] === 'wrong')
                    <span class="badge diff-hard">Incorrect</span>
                @else
                    <span class="badge">Not answered</span>
                @endif
                <span class="badge">{{ $item['earned'] > 0 ? '+' : '' }}{{ $num($item['earned']) }} / {{ $num($item['marks']) }} mark(s)</span>
            </span>
        </div>

        @if ($item['group_context'])
            <p class="mcq-context">{{ $item['group_context'] }}</p>
        @endif
        @if ($item['group_image'])
            <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($item['group_image']) }}" alt="">
        @endif
        @if ($item['context'])
            <p class="mcq-context">{{ $item['context'] }}</p>
        @endif
        @if ($item['image'])
            <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($item['image']) }}" alt="">
        @endif

        <p class="mcq-text">{{ $item['text'] }}</p>

        @include('shared.mcq-options', ['options' => $item['options'], 'correct' => $item['correct'], 'selected' => $item['selected'], 'who' => $who ?? 'Your'])

        @if ($item['explanation'])
            <div class="mcq-explain"><strong>Explanation:</strong> {{ $item['explanation'] }}</div>
        @endif
    </article>
@endforeach