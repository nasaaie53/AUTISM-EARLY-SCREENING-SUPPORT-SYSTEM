<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AutismCare Portal')</title>
    <link rel="stylesheet" href="{{ asset('portal.css') }}">
    @stack('styles')
</head>
<body>
@php
    $isNgoRoute = request()->routeIs('reporting.ngo*') || request()->routeIs('reporting.comments.*');
    $isParentRoute = request()->routeIs('reporting.parent');
@endphp

<div class="top-strip">
    <div class="top-strip-inner">
        <span>Autism Support &amp; Monitoring Portal — Healthcare &amp; Therapy Analytics</span>
        <div class="role-switcher" role="group" aria-label="Interface Role Switcher">
            <span class="role-label">Active Interface:</span>
            <a href="{{ route('reporting.parent') }}" class="role-pill {{ $isParentRoute ? 'active' : '' }}">
                Parent / Caregiver
            </a>
            <a href="{{ route('reporting.ngo') }}" class="role-pill {{ $isNgoRoute ? 'active' : '' }}">
                NGO Dashboard
            </a>
        </div>
    </div>
</div>

<header class="doccure-header">
    <div class="header-inner">
        <a class="brand-logo" href="{{ $isNgoRoute ? route('reporting.ngo') : route('reporting.parent') }}">
            <span class="brand-badge">AC</span>
            <span>Autism<span class="accent">Care</span></span>
        </a>

        <nav class="module-nav" aria-label="Main Module Navigation">
            <a class="nav-pill {{ request()->routeIs('reporting.*') ? 'active' : '' }}"
               href="{{ $isNgoRoute ? route('reporting.ngo') : route('reporting.parent') }}">
                Reporting &amp; Analytics
            </a>
            <a class="nav-pill {{ request()->routeIs('screening.*') ? 'active' : '' }}" href="{{ route('screening.index') }}">
                Screening
            </a>
            <a class="nav-pill {{ request()->routeIs('behavior.*') ? 'active' : '' }}" href="{{ route('behavior.index') }}">
                Behavior Monitoring
            </a>
            <a class="nav-pill {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                Profile Management
            </a>
            <a class="nav-pill {{ request()->routeIs('centre.*') ? 'active' : '' }}" href="{{ route('centre.index') }}">
                Special Education Centre
            </a>
            <a class="nav-pill {{ request()->routeIs('appointments.*') ? 'active' : '' }}" href="{{ route('appointments.index') }}">
                Appointment Scheduling
            </a>
            <a class="nav-pill {{ request()->routeIs('community.*') ? 'active' : '' }}" href="{{ route('community.index') }}">
                Community Group
            </a>
        </nav>

        <div class="auth-actions">
            @auth
                <form action="{{ route('auth.logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button class="btn btn-outline" type="submit">Log Out</button>
                </form>
            @else
                <a class="btn btn-outline" href="{{ route('auth.login') }}">Log In</a>
                <a class="btn btn-primary" href="{{ route('auth.register') }}">Register</a>
            @endauth
        </div>
    </div>
</header>

<main class="portal-main">
    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="error-summary" role="alert">
            <strong>Please check your form:</strong>
            <ul style="margin:0.4rem 0 0 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="portal-footer">
    <div class="footer-inner">
        <span>&copy; {{ date('Y') }} AutismCare Portal. All rights reserved.</span>
        <span>Interface Mode: {{ $isNgoRoute ? 'NGO Analytics & Reporting' : 'Parent / Caregiver Portal' }}</span>
    </div>
</footer>

@stack('scripts')
</body>
</html>