@php
    $labels = \App\Support\Bangla::OPTION_LABELS;
    $num = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.') ?: '0';
@endphp
@foreach ($items as $item)
    <div class="card qcard">
        <div class="qmeta">
            <span class="badge">Q{{ $item['number'] }}</span>
            @if ($item['status'] === 'correct')
                <span class="badge badge-sq">Correct</span>
            @elseif ($item['status'] === 'wrong')
                <span class="badge diff-hard">Incorrect</span>
            @else
                <span class="badge">Not answered</span>
            @endif
            <span class="badge">{{ $item['earned'] > 0 ? '+' : '' }}{{ $num($item['earned']) }} / {{ $num($item['marks']) }} mark(s)</span>
        </div>

        @if ($item['group_context'])
            <p class="qctx"><em>{{ $item['group_context'] }}</em></p>
        @endif
        @if ($item['group_image'])
            <p><img class="qimage" src="{{ asset($item['group_image']) }}" alt=""></p>
        @endif
        @if ($item['context'])
            <p class="qctx"><em>{{ $item['context'] }}</em></p>
        @endif
        @if ($item['image'])
            <p><img class="qimage" src="{{ asset($item['image']) }}" alt=""></p>
        @endif

        <p class="qctx"><strong>{{ $item['text'] }}</strong></p>

        @foreach ($item['options'] as $letter => $text)
            @php $state = $letter === $item['correct'] ? 'correct' : ($letter === $item['selected'] ? 'wrong' : ''); @endphp
            <div class="popt {{ $state }}">
                <span class="lbl">({{ $labels[$letter] }})</span>
                <span class="qctx">{{ $text }}</span>
                @if ($letter === $item['selected'])<span class="badge">{{ $who }} answer</span>@endif
                @if ($letter === $item['correct'])<span class="badge badge-sq">Correct answer</span>@endif
            </div>
        @endforeach

        @if ($item['explanation'])
            <div class="explain qctx"><strong>Explanation:</strong> {{ $item['explanation'] }}</div>
        @endif
    </div>
@endforeach