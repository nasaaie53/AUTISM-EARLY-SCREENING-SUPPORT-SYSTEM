@extends('layouts.app')

@section('title', 'Log In — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">AutismCare Portal · Account Access</span>
        <h1>Sign In to Your Account</h1>
        <p>Log in as a <strong>Parent / Caregiver</strong>, <strong>NGO Organization</strong>, or <strong>Healthcare Admin</strong> to manage profiles, screenings, and support resources.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('auth.register') }}" class="btn btn-primary">Create New Account</a>
    </div>
</section>

<section class="card" style="max-width:540px; margin:0 auto;">
    <div class="card-head">
        <div>
            <h2>Member Log In</h2>
            <p>For registered Parents, NGO partners, and Healthcare Admins (children do not require login accounts).</p>
        </div>
        <span class="badge badge-info">Parent / NGO / Healthcare Admin</span>
    </div>

    <form action="{{ route('auth.authenticate') }}" method="POST" class="crud-form">
        @csrf

        <div class="field">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" autocomplete="username" value="{{ old('email') }}" required placeholder="name@example.com">
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required placeholder="Enter your password">
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem;">
            <label style="display:inline-flex; align-items:center; gap:0.45rem; font-size:0.86rem; color:var(--navy); font-weight:600; cursor:pointer;">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>
            <a href="{{ route('password.request') }}" style="font-size:0.85rem; color:var(--primary); font-weight:600;">Forgot password?</a>
        </div>

        <div class="crud-actions">
            <button class="btn btn-primary" type="submit" style="width:100%;">Log In</button>
        </div>
    </form>

    <p style="margin-top:1rem; text-align:center; font-size:0.88rem; color:var(--muted);">
        Don’t have an account yet? <a href="{{ route('auth.register') }}" style="color:var(--primary); font-weight:700;">Register as Parent, NGO, or Healthcare Admin</a>
    </p>
</section>
@endsection