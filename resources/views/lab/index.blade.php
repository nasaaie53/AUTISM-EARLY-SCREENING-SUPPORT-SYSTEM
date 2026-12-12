@extends('lab.layout')
@section('title', 'Practice entries')
@section('content')
    <h1>Practice entries</h1>
    <ul>
        @forelse ($posts as $post)
            <li>
                <a href="{{ route('lab.posts.show', $post['id']) }}">
                    {{ $post['title'] }}
                </a>
            </li>
        @empty
        <li>No practice entries are available right now. Check back later or add a new entry in Lesson 4.</li>
            
        @endforelse
    </ul>
@endsection
