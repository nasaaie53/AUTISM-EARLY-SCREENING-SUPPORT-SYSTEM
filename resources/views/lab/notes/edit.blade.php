@extends('lab.layout')
@section('title', 'Edit note')
@section('content')
    <h1>Edit note</h1>
    <form method="POST" action="{{ route('lab.notes.update', $note) }}" novalidate>
        @csrf
        @method('PUT')
        <label for="title">Title</label>
        <input id="title" name="title" value="{{ old('title', $note->title) }}" maxlength="100" required>
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label for="body">Note</label>
        <textarea id="body" name="body" rows="5" required>{{ old('body', $note->body) }}</textarea>
        @error('body') <p class="error">{{ $message }}</p> @enderror

        <p><button type="submit">Save changes</button></p>
    </form>
    <a href="{{ route('lab.notes.show', $note) }}">Cancel</a>
@endsection
