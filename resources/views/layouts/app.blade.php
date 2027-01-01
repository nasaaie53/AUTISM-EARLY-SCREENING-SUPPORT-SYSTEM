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

<div class="portal-shell" id="portalShell">
    <aside class="portal-sidebar" aria-label="Main Navigation">
        <a class="sidebar-brand" href="{{ $isNgoRoute ? route('reporting.ngo') : route('reporting.parent') }}">
            <span class="brand-badge">AC</span>
            <span class="sidebar-brand-text">AUTISM<span>CARE</span></span>
        </a>

        <nav class="module-nav">
            <a class="nav-pill {{ request()->routeIs('screening.*') ? 'active' : '' }}" href="{{ route('screening.index') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                <span>Screening</span>
            </a>

            <a class="nav-pill {{ request()->routeIs('behavior.*') ? 'active' : '' }}" href="{{ route('behavior.index') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                <span>Behavior Monitoring</span>
            </a>

            <a class="nav-pill {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/></svg>
                <span>Profile Management</span>
            </a>

            <a class="nav-pill {{ request()->routeIs('centre.*') ? 'active' : '' }}" href="{{ route('centre.index') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                <span>Special Education Centre</span>
            </a>

            <a class="nav-pill {{ request()->routeIs('appointments.*') ? 'active' : '' }}" href="{{ route('appointments.index') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>Appointment Scheduling</span>
            </a>

            <a class="nav-pill {{ request()->routeIs('community.*') ? 'active' : '' }}" href="{{ route('community.index') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Community Group</span>
            </a>

            <a class="nav-pill {{ request()->routeIs('reporting.*') ? 'active' : '' }}"
               href="{{ $isNgoRoute ? route('reporting.ngo') : route('reporting.parent') }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                <span>Reporting &amp; Analytics</span>
            </a>

            @auth
                <div class="sidebar-bottom">
                    <form method="POST" action="{{ route('auth.logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="nav-pill nav-logout">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 21h4a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2h-4"/><polyline points="8 17 3 12 8 7"/><line x1="3" y1="12" x2="15" y2="12"/></svg>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            @endauth
        </nav>
    </aside>

    <div class="portal-content-area">
        <header class="doccure-header">
            <div class="header-inner">
                <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle sidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
                </button>

                <div class="header-right">
                    <div class="role-switcher" role="group" aria-label="Interface Role Switcher">
                        <a href="{{ route('reporting.parent') }}" class="role-pill {{ $isParentRoute ? 'active' : '' }}">
                            Parent / Caregiver
                        </a>
                        <a href="{{ route('reporting.ngo') }}" class="role-pill {{ $isNgoRoute ? 'active' : '' }}">
                            NGO Dashboard
                        </a>
                    </div>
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
    </div>
</div>

<script>
document.getElementById('sidebarToggleBtn')?.addEventListener('click', function () {
    document.getElementById('portalShell')?.classList.toggle('sidebar-collapsed');
});
</script>
@stack('scripts')
</body>
</html>
