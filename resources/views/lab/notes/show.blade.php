@extends('lab.layout')
@section('title', $note->title)
@section('content')
    <h1>{{ $note->title }}</h1>
    <p>{{ $note->body }}</p>
    <p>Note ID: {{ $note->id }}</p>

    <p><a href="{{ route('lab.notes.edit', $note) }}">Edit this note</a></p>

    <form method="POST" action="{{ route('lab.notes.destroy', $note) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete this note</button>
    </form>

    <p><a href="{{ route('lab.notes.index') }}">Back to my notes</a></p>
@endsection
