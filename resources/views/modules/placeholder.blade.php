@extends('layouts.app')

@section('title', $moduleTitle . ' — AutismCare Portal')

@section('content')
<section class="empty-module">
    <h1>{{ $moduleTitle }}</h1>
    <p>This module page is currently empty.</p>
    <a class="btn btn-primary" href="{{ route('reporting.index') }}">
        Back to Reporting &amp; Analytics
    </a>
</section>
@endsection