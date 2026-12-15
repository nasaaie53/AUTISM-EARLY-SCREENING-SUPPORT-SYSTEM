@extends('layouts.app')

@section('title', 'Edit Child Profile — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">Profile Management · Edit Child Record</span>
        <h1>Edit Child Profile: {{ $child->child_name }}</h1>
        <p>Child ID: <strong>{{ $child->child_code }}</strong> · {{ $child->age_display }}</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('profile.index') }}" class="btn btn-outline">← Back to Profile</a>
    </div>
</section>

<section class="card" style="max-width:760px; margin:0 auto;">
    <div class="card-head">
        <div>
            <h2>Update Child Particulars</h2>
            <p>Modify your child’s MyKid number, support level, or developmental notes.</p>
        </div>
        <span class="badge badge-info">{{ $child->child_code }}</span>
    </div>

    <form action="{{ route('profile.children.update', $child) }}" method="POST" class="crud-form">
        @csrf
        @method('PUT')

        <div class="crud-row-2">
            <div class="field">
                <label for="child_name">Child Full Name</label>
                <input id="child_name" name="child_name" type="text" required value="{{ old('child_name', $child->child_name) }}">
            </div>
            <div class="field">
                <label for="my_kid_no">MyKid Number (Optional)</label>
                <input id="my_kid_no" name="my_kid_no" type="text" value="{{ old('my_kid_no', $child->my_kid_no) }}">
            </div>
        </div>

        <div class="crud-row-2">
            <div class="field">
                <label for="date_of_birth">Date of Birth</label>
                <input id="date_of_birth" name="date_of_birth" type="date" max="{{ now()->toDateString() }}" required value="{{ old('date_of_birth', $child->date_of_birth->toDateString()) }}">
            </div>
            <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="Male" @selected(old('gender', $child->gender) === 'Male')>Male</option>
                    <option value="Female" @selected(old('gender', $child->gender) === 'Female')>Female</option>
                </select>
            </div>
        </div>

        <div class="field">
            <label for="support_level">Diagnosis / Support Level</label>
            <select id="support_level" name="support_level" required>
                @foreach ([
                    'Not Yet Diagnosed',
                    'Level 1 — Mild Support',
                    'Level 2 — Substantial Support',
                    'Level 3 — Very Substantial Support',
                ] as $level)
                    <option value="{{ $level }}" @selected(old('support_level', $child->support_level) === $level)>{{ $level }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="developmental_notes">Developmental Notes</label>
            <textarea id="developmental_notes" name="developmental_notes" rows="4">{{ old('developmental_notes', $child->developmental_notes) }}</textarea>
        </div>

        <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.86rem; font-weight:600; color:var(--navy); cursor:pointer;">
            <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary', $child->is_primary))>
            Set as active child profile
        </label>

        <div class="crud-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('profile.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</section>
@endsection