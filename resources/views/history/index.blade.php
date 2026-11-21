@extends('layouts.app')
@section('title', 'History')
@section('content')
    <div class="page-head">
        <h1>Paper history <span class="badge">{{ $papers->count() }}</span></h1>
        <a class="btn btn-primary" href="{{ url('/paper') }}"><svg class="ic"><use href="#i-zap"/></svg> Generate paper</a>
    </div>

    @if ($papers->isEmpty())
        <div class="card empty">No papers generated yet. Generate your first paper and it will appear here.</div>
    @else
        <div class="card" style="padding:0;">
            <div class="table-wrap">
                <table class="table stack">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Paper</th>
                            <th>Subject</th>
                            <th>Type</th>
                            <th>Chapters</th>
                            <th>Questions</th>
                            <th>Generated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($papers as $paper)
                            <tr>
                                <td data-label="#">{{ $paper->id }}</td>
                                <td data-label="Paper">
                                    <a href="{{ url('/papers/' . $paper->id) }}">{{ $paper->exam_title ?: $paper->title }}</a>
                                </td>
                                <td data-label="Subject">Class {{ $paper->subject->class_level }} - {{ $paper->subject->name }}</td>
                                <td data-label="Type"><span class="badge badge-{{ $paper->type }}">{{ strtoupper($paper->type) }}</span></td>
                                <td data-label="Chapters">{{ $paper->chapters->pluck('name')->implode(', ') }}</td>
                                <td data-label="Questions">{{ $paper->questions_count }} of {{ $paper->requested_count }}</td>
                                <td data-label="Generated">{{ \App\Support\DateFmt::stamp($paper->created_at) }}</td>
                                <td data-label="Actions">
                                    <div class="row-actions">
                                        <a class="btn btn-sm" href="{{ url('/papers/' . $paper->id) }}"><svg class="ic"><use href="#i-eye"/></svg> Open</a>
                                        <a class="btn btn-sm" @cannot('papers.download') hidden @endcannot href="{{ url('/papers/' . $paper->id . '/pdf') }}" target="_blank"><svg class="ic"><use href="#i-download"/></svg> PDF</a>
                                        <a class="btn btn-sm" @cannot('papers.download') hidden @endcannot href="{{ url('/papers/' . $paper->id . '/docx') }}"><svg class="ic"><use href="#i-download"/></svg> DOCX</a>
                                        @if (in_array($paper->type, ['mcq', 'sq'], true))
                                            <a class="btn btn-sm" href="{{ url('/papers/' . $paper->id . '/answers') }}"><svg class="ic"><use href="#i-check"/></svg> Answer sheet</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection