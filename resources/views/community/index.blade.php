@extends('layouts.app')
@section('title', 'Community Group')
@section('content')
    <section class="hero-banner hero-parent">
        <div>
            <span class="hero-tag">Community Group</span>
            <h1>Connect with the Community</h1>
            <p>
                Find support, share experiences and connect
                with other parents and caregivers.
            </p>
        </div>
    </section>
    <div class="filter-card">
        <form action="{{ route('community.index') }}"
              method="GET" class="crud-form">
            <div class="field">
                <label for="search">Search Community Groups</label>
                <input type="text"
                       id="search"
                       name="search"
                       placeholder="Search community groups..."
                       value="{{ request('search') }}">
            </div>
            <input type="hidden"
                   name="category"
                   value="{{ request('category') }}">
            <div class="crud-actions">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>
                <a href="{{ route('community.index') }}"
                   class="btn btn-outline">
                    Reset
                </a>
            </div>
        </form>
        <div class="crud-actions" style="margin-top: 20px;">
            <a href="{{ route('community.index', ['search' => request('search')]) }}"
               class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline' }}">
                All
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('community.index', [
                    'category' => $category,
                    'search' => request('search')
                ]) }}"
                   class="btn {{ request('category') == $category ? 'btn-primary' : 'btn-outline' }}">
                    {{ $category }}
                </a>
            @endforeach
        </div>
    </div>
    <section class="section-block">
        <div class="section-heading">
            <h2>Available Community Groups</h2>
            <p>{{ $groups->count() }} group(s) found</p>
        </div>
        @if ($groups->isEmpty())
            <div class="empty-module">
                <h2>No Groups Found</h2>
                <p>No community groups match your search.</p>
                <a href="{{ route('community.index') }}"
                   class="btn btn-outline">
                    View All Groups
                </a>
            </div>
        @else
            <div class="insight-grid">
                @foreach ($groups as $group)
                    <div class="card">
                        <div class="card-head">
                            <h2>{{ $group->groupName }}</h2>
                        </div>
                        <span class="badge badge-info">
                            {{ $group->category }}
                        </span>
                        <p>{{ $group->groupDescription }}</p>
                        <p>
                            <strong>Members:</strong>
                            {{ $group->parents_count }}
                        </p>
                        @auth
                            @if (!auth()->user()->is_admin)
                                @if (in_array($group->groupID, $joinedGroupIDs))
                                    <span class="badge badge-success">
                                        Joined
                                    </span>
                                    <div class="crud-actions" style="margin-top: 12px;">
                                        <a href="{{ route('community.show', $group->groupID) }}"
                                           class="btn btn-primary">
                                            Chat Now
                                        </a>
                                        <form action="{{ route('community.leave', $group->groupID) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to leave this group?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-outline">
                                                Leave Group
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <form action="{{ route('community.join', $group->groupID) }}"
                                          method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-primary">
                                            Join Group
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="btn btn-primary">
                                Log In to Join
                            </a>
                        @endauth
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection