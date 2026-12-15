@extends('layouts.app')

@section('title', 'Profile Management — AutismCare Portal')

@section('content')
<section class="hero-banner {{ $user->isNgo() ? 'hero-therapist' : 'hero-parent' }}">
    <div>
        <span class="hero-tag">Module 4 · {{ $user->role_label }}</span>
        <h1>
            {{ $user->isNgo() ? ($user->ngo_name ?: $user->name) : $user->name }}
        </h1>
        <p>View, update, or manage your {{ $user->isNgo() ? 'NGO organization profile' : 'personal profile and registered child records' }}.</p>
    </div>
    <div class="hero-actions">
        @if ($user->isParent())
            <a href="{{ route('screening.index') }}" class="btn btn-primary">Autism Screening</a>
        @else
            <a href="{{ route('centre.index') }}" class="btn btn-primary">Special Education Centres</a>
        @endif
        <form action="{{ route('auth.logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-outline">Log Out</button>
        </form>
    </div>
</section>

{{-- Profile Summary Card (View) --}}
<section class="card child-profile-card" aria-label="Account Overview">
    <div class="child-avatar">
        {{ mb_strtoupper(mb_substr($user->isNgo() ? ($user->ngo_name ?: $user->name) : $user->name, 0, 2)) }}
    </div>
    <div class="child-meta-grid">
        <div>
            <span class="meta-label">{{ $user->isNgo() ? 'NGO & Representative' : 'Parent / Caregiver' }}</span>
            <strong>{{ $user->isNgo() ? $user->ngo_name : $user->name }}</strong>
            <span class="meta-sub">
                {{ $user->isNgo() ? 'PIC: ' . $user->name . ' · Reg: ' . ($user->registration_no ?: 'N/A') : 'Role: ' . ($user->relationship ?: 'Parent') }}
            </span>
        </div>
        <div>
            <span class="meta-label">Contact Information</span>
            <strong>{{ $user->email }}</strong>
            <span class="meta-sub">{{ $user->phone ?: 'No phone' }} · {{ $user->city ?: 'No city' }}</span>
        </div>
        <div>
            <span class="meta-label">{{ $user->isNgo() ? 'Organization Address' : 'Active Child Profile' }}</span>
            @if ($user->isNgo())
                <strong>{{ $user->address ?: 'Address not provided' }}</strong>
                <span class="meta-sub">Verified NGO Partner</span>
            @else
                <strong>{{ $primaryChild ? $primaryChild->child_name . ' (' . $primaryChild->child_code . ')' : 'No child added yet' }}</strong>
                <span class="meta-sub">{{ $primaryChild ? $primaryChild->age_display . ' · ' . $primaryChild->support_level : 'Add your child profile below' }}</span>
            @endif
        </div>
    </div>
</section>

<div class="{{ $user->isParent() ? 'export-layout' : '' }}">
    {{-- Update Account Profile (Parent or NGO) --}}
    <section class="card">
        <div class="card-head">
            <div>
                <h2>Update {{ $user->isNgo() ? 'NGO Organization' : 'Personal' }} Profile</h2>
                <p>Edit your contact details, role information, or account password.</p>
            </div>
            <span class="badge badge-info">{{ $user->role_label }}</span>
        </div>

        <form action="{{ route('profile.account.update') }}" method="POST" class="crud-form">
            @csrf
            @method('PUT')

            @if ($user->isNgo())
                <div class="crud-row-2">
                    <div class="field">
                        <label for="ngo_name">NGO / Organization Name</label>
                        <input id="ngo_name" name="ngo_name" type="text" required value="{{ old('ngo_name', $user->ngo_name) }}">
                    </div>
                    <div class="field">
                        <label for="registration_no">Registration No. (ROS / SSM)</label>
                        <input id="registration_no" name="registration_no" type="text" required value="{{ old('registration_no', $user->registration_no) }}">
                    </div>
                </div>
            @endif

            <div class="crud-row-2">
                <div class="field">
                    <label for="name">{{ $user->isNgo() ? 'Representative / PIC Name' : 'Full Name' }}</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}">
                </div>
                <div class="field">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}">
                </div>
            </div>

            <div class="crud-row-2">
                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" name="phone" type="text" required value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="field">
                    <label for="city">City / State</label>
                    <input id="city" name="city" type="text" required value="{{ old('city', $user->city) }}">
                </div>
            </div>

            @if ($user->isParent())
                <div class="field">
                    <label for="relationship">Relationship to Child</label>
                    <select id="relationship" name="relationship" required>
                        @foreach (['Mother', 'Father', 'Legal Guardian', 'Grandparent'] as $rel)
                            <option value="{{ $rel }}" @selected(old('relationship', $user->relationship) === $rel)>{{ $rel }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="field">
                    <label for="address">Street Address</label>
                    <input id="address" name="address" type="text" required value="{{ old('address', $user->address) }}">
                </div>

                <div class="field">
                    <label for="services_description">Services & Support Description</label>
                    <textarea id="services_description" name="services_description" rows="3">{{ old('services_description', $user->services_description) }}</textarea>
                </div>
            @endif

            <div class="crud-row-2">
                <div class="field">
                    <label for="password">New Password (Optional)</label>
                    <input id="password" name="password" type="password" placeholder="Leave blank to keep current">
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repeat new password">
                </div>
            </div>

            <div class="crud-actions" style="justify-content:space-between;">
                <button type="submit" class="btn btn-primary">Save Profile Changes</button>
            </div>
        </form>

        {{-- Delete Account --}}
        <div style="margin-top:1.5rem; padding-top:1rem; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
            <div>
                <strong style="color:var(--danger); font-size:0.88rem;">Delete Account</strong>
                <div style="font-size:0.8rem; color:var(--muted);">Permanently remove your account and profile records.</div>
            </div>
            <form action="{{ route('profile.account.destroy') }}" method="POST" style="margin:0;" onsubmit="return confirm('Are you sure you want to permanently delete your account? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-mini btn-mini-delete">Delete My Account</button>
            </form>
        </div>
    </section>

    {{-- Parent Only: Register New Child Profile --}}
    @if ($user->isParent())
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>Add Child Profile</h2>
                    <p>Children do not log in; register your child’s particulars here for screening and tracking.</p>
                </div>
                <span class="badge badge-success">{{ $children->count() }} {{ Str::plural('Child', $children->count()) }}</span>
            </div>

            <form action="{{ route('profile.children.store') }}" method="POST" class="crud-form">
                @csrf

                <div class="crud-row-2">
                    <div class="field">
                        <label for="child_name">Child Full Name</label>
                        <input id="child_name" name="child_name" type="text" required placeholder="e.g. Aiman Hakim" value="{{ old('child_name') }}">
                    </div>
                    <div class="field">
                        <label for="my_kid_no">MyKid Number (Optional)</label>
                        <input id="my_kid_no" name="my_kid_no" type="text" placeholder="e.g. 230514-01-1234" value="{{ old('my_kid_no') }}">
                    </div>
                </div>

                <div class="crud-row-2">
                    <div class="field">
                        <label for="date_of_birth">Date of Birth</label>
                        <input id="date_of_birth" name="date_of_birth" type="date" max="{{ now()->toDateString() }}" required value="{{ old('date_of_birth') }}">
                    </div>
                    <div class="field">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                            <option value="Female" @selected(old('gender') === 'Female')>Female</option>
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
                            <option value="{{ $level }}" @selected(old('support_level') === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="developmental_notes">Developmental Notes</label>
                    <textarea id="developmental_notes" name="developmental_notes" rows="3" placeholder="Communication style, sensory sensitivities, or behavioral notes...">{{ old('developmental_notes') }}</textarea>
                </div>

                <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.86rem; font-weight:600; color:var(--navy); cursor:pointer;">
                    <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary'))>
                    Set as active child profile
                </label>

                <div class="crud-actions">
                    <button type="submit" class="btn btn-primary">+ Add Child Profile</button>
                </div>
            </form>
        </section>
    @endif
</div>

{{-- Parent Only: Child Profiles Table (View, Update, Delete) --}}
@if ($user->isParent())
    <section class="card" style="margin-top:1.5rem;">
        <div class="card-head">
            <div>
                <h2>Registered Child Profiles</h2>
                <p>View, update, or delete your child profiles.</p>
            </div>
        </div>

        @if ($children->isEmpty())
            <div class="empty-comment-box">
                No child profiles added yet. Use the <strong>Add Child Profile</strong> form above to register your child.
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Child ID</th>
                            <th>Child Name & MyKid</th>
                            <th>Age & Gender</th>
                            <th>Support Level</th>
                            <th>Developmental Notes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($children as $child)
                            <tr>
                                <td><strong>{{ $child->child_code }}</strong></td>
                                <td>
                                    <strong>{{ $child->child_name }}</strong>
                                    @if ($child->my_kid_no)
                                        <div style="font-size:0.78rem; color:var(--muted);">MyKid: {{ $child->my_kid_no }}</div>
                                    @endif
                                </td>
                                <td>
                                    {{ $child->age_display }}<br>
                                    <span style="font-size:0.78rem; color:var(--muted);">{{ $child->gender }} · DOB {{ $child->date_of_birth->format('d M Y') }}</span>
                                </td>
                                <td><span class="badge badge-info">{{ $child->support_level }}</span></td>
                                <td style="max-width:240px; font-size:0.84rem; color:var(--muted);">
                                    {{ $child->developmental_notes ? Str::limit($child->developmental_notes, 70) : '—' }}
                                </td>
                                <td>
                                    @if ($child->is_primary)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <form action="{{ route('profile.children.primary', $child) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-mini btn-mini-edit">Set Active</button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    <div class="comment-crud-btns">
                                        <a href="{{ route('profile.children.edit', $child) }}" class="btn-mini btn-mini-edit">Edit</a>
                                        <form action="{{ route('profile.children.destroy', $child) }}" method="POST" style="margin:0;" onsubmit="return confirm('Delete profile for {{ addslashes($child->child_name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-mini btn-mini-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endif
@endsection