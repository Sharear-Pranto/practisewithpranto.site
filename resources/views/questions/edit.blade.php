@extends('layouts.app')
@section('title', 'Edit question')
@section('content')
    <div class="page-head">
        <h1>Edit {{ strtoupper($question->type) }} #{{ $question->id }}</h1>
        <a class="btn" href="{{ url('/questions') }}">Back to questions</a>
    </div>

    @if ($parent)
        <div class="alert alert-warn">
            This question is linked to contextual question #{{ $parent->id }}. You can edit it freely. To change its subject or turn it into Type 3, unlink it first.
            <form method="POST" action="{{ url('/questions/' . $question->id . '/unlink') }}" style="display:inline;" onsubmit="return confirm('Unlink this question? It will appear on its own again.');">
                @csrf
                <button type="submit" class="btn btn-sm">Unlink</button>
            </form>
        </div>
    @endif

    @if ($hasLinks)
        <div class="alert alert-warn">This contextual question has linked questions, so its type and subject can't change until they are all unlinked. You can still reorder, add or remove links below.</div>
    @endif

    @include($question->type === 'sq' ? 'questions._form_sq' : 'questions._form', ['type' => $question->type, 'action' => url('/questions/' . $question->id), 'question' => $question])
@endsection