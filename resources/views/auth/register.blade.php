@extends('layouts.app')

@section('title', 'Sign Up — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">AutismCare Portal · Registration</span>
        <h1>Create Your Account</h1>
        <p>Register as a <strong>Parent / Caregiver</strong> to manage your child’s profile and screenings, or as an <strong>NGO Organization</strong> to publish special education and community support.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('auth.login') }}" class="btn btn-outline">Already Registered? Log In</a>
    </div>
</section>

<section class="card" style="max-width:760px; margin:0 auto;">
    <div class="card-head">
        <div>
            <h2>Account Registration</h2>
            <p>Select your role below to enter your personal or organization information.</p>
        </div>
        <span class="badge badge-info">Parent / NGO</span>
    </div>

    @php
        $selectedRole = old('user_role', 'parent');
    @endphp

    <form action="{{ route('auth.store') }}" method="POST" class="crud-form">
        @csrf

        <div class="field">
            <label for="user_role">Register As (Account Role)</label>
            <select id="user_role" name="user_role" required onchange="toggleRoleFields()">
                <option value="parent" @selected($selectedRole === 'parent')>Parent / Caregiver</option>
                <option value="ngo" @selected($selectedRole === 'ngo')>NGO / Support Organization</option>
            </select>
        </div>

        <div class="crud-row-2">
            <div class="field">
                <label for="name" id="name_label">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="120" required placeholder="e.g. Puan Nurul Huda">
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
            </div>
        </div>

        <div class="crud-row-2">
            <div class="field">
                <label for="phone">Phone Number</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="+60 12-345 6789">
            </div>

            <div class="field">
                <label for="city">City / State</label>
                <input id="city" type="text" name="city" value="{{ old('city') }}" required placeholder="e.g. Johor Bahru, Johor">
            </div>
        </div>

        {{-- Parent-Only Fields --}}
        <div id="parent_fields">
            <div class="field">
                <label for="relationship">Relationship to Child</label>
                <select id="relationship" name="relationship">
                    @foreach (['Mother', 'Father', 'Legal Guardian', 'Grandparent'] as $rel)
                        <option value="{{ $rel }}" @selected(old('relationship', 'Mother') === $rel)>{{ $rel }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- NGO-Only Fields --}}
        <div id="ngo_fields" style="display:none; flex-direction:column; gap:0.9rem;">
            <div class="crud-row-2">
                <div class="field">
                    <label for="ngo_name">NGO / Organization Name</label>
                    <input id="ngo_name" type="text" name="ngo_name" value="{{ old('ngo_name') }}" placeholder="e.g. Johor Autism Support Society">
                </div>

                <div class="field">
                    <label for="registration_no">NGO Registration No. (ROS / SSM)</label>
                    <input id="registration_no" type="text" name="registration_no" value="{{ old('registration_no') }}" placeholder="e.g. PPM-012-01-14052020">
                </div>
            </div>

            <div class="field">
                <label for="address">Organization Street Address</label>
                <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="No. 18, Jalan Pendidikan, Taman Universiti">
            </div>

            <div class="field">
                <label for="services_description">Services & Support Description (Optional)</label>
                <textarea id="services_description" name="services_description" rows="3" placeholder="Describe early intervention programs, parent support groups, or therapy services offered...">{{ old('services_description') }}</textarea>
            </div>
        </div>

        <div class="crud-row-2">
            <div class="field">
                <label for="password">Password (Min. 8 Characters)</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
        </div>

        <div class="crud-actions">
            <button class="btn btn-primary" type="submit" style="width:100%;">Create Account</button>
        </div>
    </form>

    <p style="margin-top:1rem; text-align:center; font-size:0.88rem; color:var(--muted);">
        Already have an account? <a href="{{ route('auth.login') }}" style="color:var(--primary); font-weight:700;">Log in here</a>
    </p>
</section>

<script>
    function toggleRoleFields() {
        const role = document.getElementById('user_role').value;
        const parentBox = document.getElementById('parent_fields');
        const ngoBox = document.getElementById('ngo_fields');
        const nameLabel = document.getElementById('name_label');

        if (role === 'ngo') {
            parentBox.style.display = 'none';
            ngoBox.style.display = 'flex';
            nameLabel.textContent = 'Representative / PIC Full Name';
        } else {
            parentBox.style.display = 'block';
            ngoBox.style.display = 'none';
            nameLabel.textContent = 'Parent / Caregiver Full Name';
        }
    }
    document.addEventListener('DOMContentLoaded', toggleRoleFields);
</script>
@endsection