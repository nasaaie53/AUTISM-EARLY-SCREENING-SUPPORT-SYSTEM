@extends('layouts.app')
@section('title', $centre->centreName)
@section('content')
    <section class="hero-banner">
        <div>
            <span class="hero-tag">Special Education Centre</span>
            <h1>{{ $centre->centreName }}</h1>
            <span class="badge badge-info">
                {{ $centre->centreType }}
            </span>
        </div>
        <div class="hero-actions">
            <a href="{{ route('centre.index') }}"
               class="btn btn-outline">
                Back to Centres
            </a>
        </div>
    </section>
    <div class="charts-grid equal-grid">
        <div class="card">
            <div class="card-head">
                <h2>Centre Information</h2>
            </div>
            <p>
                <strong>Centre Name:</strong><br>
                {{ $centre->centreName }}
            </p>
            <p>
                <strong>Centre Type:</strong><br>
                {{ $centre->centreType }}
            </p>
            <p>
                <strong>Address:</strong><br>
                {{ $centre->centreAddress }}
            </p>
            <p>
                <strong>Contact Number:</strong><br>
                {{ $centre->contactNumber }}
            </p>
            <p>
                <strong>Email Address:</strong><br>
                {{ $centre->emailAddress }}
            </p>
        </div>
        <div class="card">
            <div class="card-head">
                <h2>Services Provided</h2>
            </div>
            <p style="white-space: pre-line;">{{ $centre->services }}</p>
        </div>
    </div>
@endsection