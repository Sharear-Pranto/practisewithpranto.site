@extends('layouts.app')
@section('title', $course ? 'Edit course' : 'Add course')
@section('content')
    @php
        $chosen = array_map('intval', (array) old('chapter_ids', $chosenChapters));
        $chosenMods = array_map('intval', (array) old('moderator_ids', $chosenModerators));
        $active = (bool) old('is_active', $course ? $course->is_active : true);
    @endphp

    <div class="page-head">
        <h1>{{ $course ? 'Edit course' : 'Add course' }}</h1>
        <a class="btn" href="{{ $course ? route('admin.courses.show', $course) : route('admin.courses.index') }}">Cancel</a>
    </div>

    <form method="POST" action="{{ $course ? route('admin.courses.update', $course) : route('admin.courses.store') }}" class="card">
        @csrf
        @if ($course) @method('PUT') @endif

        <div class="field">
            <label for="title">Course title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $course->title ?? '') }}" maxlength="150" required>
        </div>

        <div class="field">
            <label for="description">Description (optional)</label>
            <textarea id="description" name="description" rows="3" maxlength="2000">{{ old('description', $course->description ?? '') }}</textarea>
        </div>

        <label class="perm" style="margin-bottom: 14px;">
            <input type="checkbox" name="is_active" value="1" @checked($active)>
            <span>Active (students can only open active courses)</span>
        </label>

        <h2>Chapters in this course</h2>
        <p class="muted small">The subjects of the course follow from the chapters you tick.</p>
        @foreach ($subjects as $subject)
            <fieldset class="perm-group">
                <legend>Class {{ $subject->class_level }} - {{ $subject->name }}</legend>
                @if ($subject->chapters->isEmpty())
                    <span class="muted small">No chapters yet.</span>
                @else
                    <label class="perm"><input type="checkbox" class="check-all" data-group="s{{ $subject->id }}"> <strong>Select all</strong></label>
                    @foreach ($subject->chapters as $chapter)
                        <label class="perm">
                            <input type="checkbox" name="chapter_ids[]" value="{{ $chapter->id }}" data-group="s{{ $subject->id }}" @checked(in_array($chapter->id, $chosen, true))>
                            <span>{{ $chapter->name }}</span>
                        </label>
                    @endforeach
                @endif
            </fieldset>
        @endforeach

        @can('admin.full')
            <h2>Moderators who manage this course</h2>
            <p class="muted small">This only limits moderators that are set to "limit to selected courses" on their own page.</p>
            <fieldset class="perm-group">
                <legend>Moderators</legend>
                @forelse ($moderators as $moderator)
                    <label class="perm">
                        <input type="checkbox" name="moderator_ids[]" value="{{ $moderator->id }}" @checked(in_array($moderator->id, $chosenMods, true))>
                        <span>{{ $moderator->name }} ({{ $moderator->email }})</span>
                    </label>
                @empty
                    <span class="muted small">No moderators yet.</span>
                @endforelse
            </fieldset>
        @endcan

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">{{ $course ? 'Save changes' : 'Create course' }}</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.check-all').forEach(function (all) {
        var boxes = document.querySelectorAll('input[name="chapter_ids[]"][data-group="' + all.getAttribute('data-group') + '"]');

        function sync() {
            var ticked = 0;
            boxes.forEach(function (b) { if (b.checked) { ticked++; } });
            all.checked = boxes.length > 0 && ticked === boxes.length;
        }

        all.addEventListener('change', function () { boxes.forEach(function (b) { b.checked = all.checked; }); });
        boxes.forEach(function (b) { b.addEventListener('change', sync); });
        sync();
    });
</script>
@endpush