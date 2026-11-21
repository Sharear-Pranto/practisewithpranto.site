@php
    $embed = $embedImages ?? false;
    $markAnswers = $answersAvailable ?? false;
    $isSq = $question->type === 'sq';
    $imageSrc = $question->image_path
        ? ($embed ? \App\Support\ImageSrc::dataUri($question->image_path) : asset($question->image_path))
        : null;
    $imageAfterQuestion = ($question->type === 'mcq' && !$question->context) || $isSq;
    $hasSqAnswer = $isSq && $markAnswers && !empty($question->answer_text);
@endphp
<div class="q" @unless ($embed) title="Question ID {{ $question->id }}" @endunless>
    @unless ($embed)<span class="qid no-print">ID {{ $question->id }}</span>@endunless
    <span class="num">{{ \App\Support\Bangla::digits($number) }}.</span>
    <div class="qbody{{ $hasSqAnswer ? ' sq-has-ans' : '' }}">
        @if ($question->context)
            <div>{!! \App\Support\MathHtml::render($question->context) !!}</div>
        @endif

        @if ($imageSrc && !$imageAfterQuestion)
            <div class="qimg"><img src="{{ $imageSrc }}" alt=""></div>
        @endif

        @if ($isSq)
            <div>{!! \App\Support\MathHtml::render($question->question_text) !!}</div>

            @if ($imageSrc)
                <div class="qimg"><img src="{{ $imageSrc }}" alt=""></div>
            @endif

            @if ($hasSqAnswer)
                <div class="sq-ans">{!! \App\Support\MathHtml::render($question->answer_text) !!}</div>
            @endif

            @if ((int) ($question->answer_lines ?? 3) > 0)
                <div class="ans-space{{ ($question->answer_style ?? 'lines') === 'box' ? ' box' : '' }}" style="--lines: {{ (int) ($question->answer_lines ?? 3) }}"></div>
            @endif
        @elseif ($question->type === 'mcq')
            @php
                $labels = \App\Support\Bangla::OPTION_LABELS;
                $arranged = \App\Support\OptionOrder::arrange($question);
                $texts = array_values(array_column($arranged, 'text'));
                $mods = [];

                foreach (['landscape' => 'l', 'portrait' => 'p'] as $orientationName => $short) {
                    foreach ([2, 1] as $colCount) {
                        $mods[] = 'm-' . $short . $colCount . '-' . \App\Support\OptionLayout::mode($texts, $orientationName, $colCount);
                    }
                }
            @endphp
            <div>{!! \App\Support\MathHtml::render($question->question_text) !!}</div>

            @if ($imageSrc && $imageAfterQuestion)
                <div class="qimg"><img src="{{ $imageSrc }}" alt=""></div>
            @endif

            <div class="opts {{ implode(' ', $mods) }}">
                @foreach ($arranged as $letter => $option)
                    @php $isCorrect = $markAnswers && $option['correct']; @endphp
                    <div class="opt"><span class="oi{{ $isCorrect ? ' is-correct' : '' }}"><span class="lb">({{ $labels[$letter] }})</span><span class="tx">{!! \App\Support\MathHtml::render($option['text']) !!}</span></span></div>
                @endforeach
            </div>
        @else
            @foreach ($question->parts as $part)
                <div class="opt">({{ $part->part_label }}) {!! \App\Support\MathHtml::render($part->part_text) !!}</div>
            @endforeach
        @endif
    </div>
</div>