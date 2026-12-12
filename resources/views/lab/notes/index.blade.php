@extends('lab.layout')
@section('title', 'My notes')
@section('content')
    <h1>My notes</h1>
    <p><a href="{{ route('lab.notes.create') }}">Add a note</a></p>
    <ul>
        @forelse ($notes as $note)
            <li>
                <a href="{{ route('lab.notes.show', $note) }}">{{ $note->title }}</a>
            </li>
        @empty
            <li>No notes yet. Add your first one!</li>
        @endforelse
    </ul>
@endsection
