@extends('lab.layout')
@section('title', 'Add a note')
@section('content')
    <h1>Add a note</h1>
    <form method="POST" action="{{ route('lab.notes.store') }}" novalidate>
        @csrf
        <label for="title">Title</label>
        <input id="title" name="title" value="{{ old('title') }}" maxlength="100" required>
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label for="body">Note</label>
        <textarea id="body" name="body" rows="5" required>{{ old('body') }}</textarea>
        @error('body') <p class="error">{{ $message }}</p> @enderror

        <p><button type="submit">Save note</button></p>
    </form>
    <a href="{{ route('lab.notes.index') }}">Back to my notes</a>
@endsection
