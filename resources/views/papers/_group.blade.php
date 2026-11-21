@php
    $embed = $embedImages ?? false;
    $ctx = $group['context'];
    $ctxImage = $ctx->image_path
        ? ($embed ? \App\Support\ImageSrc::dataUri($ctx->image_path) : asset($ctx->image_path))
        : null;
@endphp
<div class="group">
    <div class="gctx" @unless ($embed) title="Context ID {{ $ctx->id }}" @endunless>
        @unless ($embed)<span class="qid no-print">Context ID {{ $ctx->id }}</span>@endunless
        @if ($ctx->context)
            <div>{!! \App\Support\MathHtml::render($ctx->context) !!}</div>
        @endif
        @if ($ctxImage)
            <div class="qimg"><img src="{{ $ctxImage }}" alt=""></div>
        @endif
    </div>
    @foreach ($group['questions'] as $k => $child)
        @include('papers._question', ['question' => $child, 'number' => $group['first'] + $k, 'answersAvailable' => $answersAvailable ?? false])
    @endforeach
</div>