@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Create Course</h1>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <div>
            <label for="code">Code</label>
            <input type="text" id="code" name="code" value="{{ old('code') }}">
        </div>
        <br>
        <div>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
        </div>
        <br>
        <div>
            <label for="credits">Credits</label>
            <input type="number" id="credits" name="credits" value="{{ old('credits') }}">
        </div>
        <br>
        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>
        <br>
        <button type="submit">Create Course</button>
    </form>

    <br>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection