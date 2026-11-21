@extends('layouts.student')
@section('title', $course->title)
@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $course->title }}</h1>
            @if ($course->description)
                <div class="muted">{{ $course->description }}</div>
            @endif
        </div>
        <a class="btn" href="{{ route('student.dashboard') }}">Back to dashboard</a>
    </div>

    @forelse ($grouped as $chapters)
        <div class="card" style="padding: 0;">
            <div style="padding: 16px 18px 6px;"><h2>Class {{ $chapters->first()->subject->class_level }} - {{ $chapters->first()->subject->name }}</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Chapter</th><th>MCQ</th><th>CQ</th><th>SQ</th></tr></thead>
                    <tbody>
                        @foreach ($chapters as $chapter)
                            @php $s = $stats->get($chapter->id); @endphp
                            <tr>
                                <td>{{ $chapter->name }}</td>
                                <td>{{ (int) ($s->mcq ?? 0) }}</td>
                                <td>{{ (int) ($s->cq ?? 0) }}</td>
                                <td>{{ (int) ($s->sq ?? 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card empty">This course has no chapters yet.</div>
    @endforelse

    <p class="muted small">Browsing and practising the questions of this course arrives in the next phase.</p>
@endsection