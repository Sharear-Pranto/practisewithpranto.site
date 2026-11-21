@extends('layouts.app')
@section('title', 'Add CQ')
@section('content')
    <div class="page-head"><h1>Add question</h1></div>
    <div class="segmented">
        <a href="{{ url('/questions/create') }}">MCQ</a>
        <a class="active" href="{{ url('/questions/create-cq') }}">CQ</a>
        <a href="{{ url('/questions/create-sq') }}">SQ</a>
    </div>
    @include('questions._form', ['type' => 'cq', 'action' => url('/questions/cq'), 'question' => null])
@endsection
