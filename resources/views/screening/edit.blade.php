@extends('layouts.app')

@section('title', 'Edit M-CHAT-R Screening — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">M-CHAT-R · Update Screening Record ({{ $screening->screening_code }})</span>
        <h1>Edit Autism Screening Assessment</h1>
        <p>Update child details, caregiver observations, or revise any of the 20 M-CHAT-R answers. Your total score and clinical risk tier will automatically recalculate upon saving.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('screening.show', $screening) }}" class="btn btn-outline">← Back to Report</a>
    </div>
</section>

<form action="{{ route('screening.update', $screening) }}" method="POST" class="crud-form">
    @csrf
    @method('PUT')

    <section class="card">
        <div class="card-head">
            <div>
                <h2>1. Child Information</h2>
                <p>Review or update the child's details for record <strong>{{ $screening->screening_code }}</strong>.</p>
            </div>
            <span class="badge badge-info">Step 1 of 2</span>
        </div>

        <div class="crud-row-2">
            <div class="field">
                <label for="child_name">Child Full Name</label>
                <input id="child_name" name="child_name" type="text" required value="{{ old('child_name', $screening->child_name) }}">
            </div>

            <div class="field">
                <label for="my_kid_no">MyKid Number (Optional)</label>
                <input id="my_kid_no" name="my_kid_no" type="text" value="{{ old('my_kid_no', $screening->my_kid_no) }}">
            </div>
        </div>

        <div class="crud-row-2">
            <div class="field">
                <label for="child_age_months">Child Age (in Months)</label>
                <input id="child_age_months" name="child_age_months" type="number" min="12" max="144" required value="{{ old('child_age_months', $screening->child_age_months) }}">
            </div>

            <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="Male" @selected(old('gender', $screening->gender) === 'Male')>Male</option>
                    <option value="Female" @selected(old('gender', $screening->gender) === 'Female')>Female</option>
                </select>
            </div>
        </div>

        <div class="field">
            <label for="developmental_notes">Developmental & Caregiver Notes (Optional)</label>
            <textarea id="developmental_notes" name="developmental_notes" rows="2">{{ old('developmental_notes', $screening->developmental_notes) }}</textarea>
        </div>
    </section>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>2. M-CHAT-R Behavioral Questions (All 20 Required)</h2>
                <p>Previous responses are pre-selected below. Adjust any answer and click update to recalculate.</p>
            </div>
            <span class="badge badge-info">20 Questions</span>
        </div>

        <div style="display:flex; flex-direction:column; gap:0.85rem;">
            @foreach ($questions as $number => $q)
                @php
                    $selectedAnswer = old("answers.{$number}", $existingAnswers[$number] ?? null);
                @endphp
                <div class="comment-item" style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
                    <div style="flex:1; min-width:260px;">
                        <div style="margin-bottom:0.25rem;">
                            <strong style="color:var(--primary);">Q{{ $number }}.</strong>
                            <span class="badge badge-info" style="margin-left:0.35rem;">{{ $q['domain'] }}</span>
                        </div>
                        <div style="color:var(--navy); font-weight:500; font-size:0.93rem;">
                            {{ $q['text'] }}
                        </div>
                    </div>

                    <div style="display:flex; gap:0.65rem; flex-shrink:0;">
                        <label style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.45rem 0.95rem; border:1px solid var(--border); border-radius:999px; background:var(--white); cursor:pointer; font-weight:700; color:var(--navy);">
                            <input type="radio" name="answers[{{ $number }}]" value="yes" required @checked($selectedAnswer === 'yes')>
                            Yes
                        </label>
                        <label style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.45rem 0.95rem; border:1px solid var(--border); border-radius:999px; background:var(--white); cursor:pointer; font-weight:700; color:var(--navy);">
                            <input type="radio" name="answers[{{ $number }}]" value="no" required @checked($selectedAnswer === 'no')>
                            No
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="crud-actions" style="margin-top:1.35rem; justify-content:flex-end;">
            <a href="{{ route('screening.show', $screening) }}" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">Update & Recalculate Score</button>
        </div>
    </section>
</form>
@endsection