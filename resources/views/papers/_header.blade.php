@php
    $rulesText = trim((string) ($paper->rules_text ?? ''));
    $rulesBefore = $rulesText !== '' && ($paper->rules_position ?? 'after') === 'before';
    $rulesAfter = $rulesText !== '' && !$rulesBefore;
    $rulesStyle = 'text-align:center; font-size:12px; line-height:1.4;' . (!empty($paper->rules_italic) ? ' font-style:italic;' : '');
@endphp
<div class="paper-header"@if ($rulesAfter) style="margin-bottom: 4px;" @endif>
    @if ($paper->exam_title)
        <div class="ph-title">{{ $paper->exam_title }}</div>
    @endif
    <div class="ph-sub">Class {{ $paper->subject->class_level }} - {{ $paper->subject->name }}</div>
    @if ($paper->duration || $paper->full_marks)
        <div class="ph-meta">
            <span>@if ($paper->duration){{ \App\Support\Bangla::LABEL_TIME }}: {{ $paper->duration }}@endif</span>
            <span>@if ($paper->full_marks){{ \App\Support\Bangla::LABEL_FULL_MARKS }}: {{ $paper->full_marks }}@endif</span>
        </div>
    @endif
    @if ($rulesBefore)
        <div class="ph-rules" style="{{ $rulesStyle }} margin-top: 4px;">{!! \App\Support\MathHtml::render($rulesText) !!}</div>
    @endif
</div>
@if ($rulesAfter)
    <div class="ph-rules" style="{{ $rulesStyle }} margin: 0 0 10px;">{!! \App\Support\MathHtml::render($rulesText) !!}</div>
@endif