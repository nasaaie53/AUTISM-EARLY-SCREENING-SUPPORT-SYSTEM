@extends('layouts.app')

@section('title', 'Special Education Centre')

@section('content')

    <section class="hero-banner">
        <div>
            <span class="hero-tag">Special Education Centre</span>

            @if (auth()->check() && auth()->user()->isNgo())
                <h1>Manage Special Education Centres</h1>

                <p>
                    Manage special education centre records and provide
                    updated information about available support services.
                </p>
            @else
                <h1>Find Special Education Centres</h1>

                <p>
                    Explore special education centres and find suitable
                    support services for your child.
                </p>
            @endif
        </div>

        @auth
            @if (auth()->user()->isNgo())
                <div class="hero-actions">
                    <a href="{{ route('centre.create') }}"
                       class="btn btn-primary">
                        Add Centre
                    </a>
                </div>
            @endif
        @endauth

    </section>

    <div class="filter-card">

        <form action="{{ route('centre.index') }}" method="GET"
              class="filter-form">

            <div class="field">
                <label for="search">Search Centre</label>

                <input type="text"
                       id="search"
                       name="search"
                       placeholder="Centre name or location"
                       value="{{ request('search') }}">
            </div>

            <div class="field">
                <label for="centreType">Centre Type</label>

                <select id="centreType" name="centreType">

                    <option value="">All Types</option>

                    <option value="Public"
                        {{ request('centreType') == 'Public' ? 'selected' : '' }}>
                        Public
                    </option>

                    <option value="Private"
                        {{ request('centreType') == 'Private' ? 'selected' : '' }}>
                        Private
                    </option>

                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="{{ route('centre.index') }}"
               class="btn btn-outline">
                Reset
            </a>

        </form>

    </div>

    <section class="section-block">

        <div class="section-heading">
            @if (auth()->check() && auth()->user()->isNgo())
                <h2>Centre Records</h2>
            @else
                <h2>Available Centres</h2>
            @endif

            <p>{{ $centres->count() }} centre(s) found</p>
        </div>

        @if ($centres->isEmpty())

            <div class="empty-module">
                <h1>No Centres Found</h1>

                <p>
                    No special education centres match your search.
                </p>

                <a href="{{ route('centre.index') }}"
                   class="btn btn-outline">
                    View All Centres
                </a>
            </div>

        @else

            <div class="insight-grid">

                @foreach ($centres as $centre)

                    <div class="card">

                        <div class="card-head">
                            <h2>{{ $centre->centreName }}</h2>
                        </div>

                        <span class="badge badge-info">
                            {{ $centre->centreType }}
                        </span>

                        <p>
                            <strong>Address:</strong><br>
                            {{ $centre->centreAddress }}
                        </p>

                        <p>
                            <strong>Contact Number:</strong><br>
                            {{ $centre->contactNumber }}
                        </p>

                        <div class="crud-actions">

                            <a href="{{ route('centre.show', $centre->centreID) }}"
                               class="btn btn-primary">
                                View Details
                            </a>

                            @auth
                                @if (auth()->user()->isNgo() && $centre->ngoID == auth()->id())

                                    <a href="{{ route('centre.edit', $centre->centreID) }}"
                                       class="btn btn-outline">
                                        Edit
                                    </a>

                                    <form action="{{ route('centre.destroy', $centre->centreID) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this centre?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-mini btn-mini-delete">
                                            Delete
                                        </button>

                                    </form>

                                @endif
                            @endauth

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </section>

@endsection