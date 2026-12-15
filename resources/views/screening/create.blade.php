@extends('layouts.app')

@section('title', 'New M-CHAT-R Screening — AutismCare Portal')

@section('content')
<section class="hero-banner hero-parent">
    <div>
        <span class="hero-tag">M-CHAT-R · 20-Item Parent Questionnaire</span>
        <h1>Autism Early Screening Form</h1>
        <p>Answer all 20 questions based on how your child usually behaves. If the behavior is rare (seen only once or twice), answer as if the child does not do it.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('screening.index') }}" class="btn btn-outline">← Back to History</a>
    </div>
</section>

<form action="{{ route('screening.store') }}" method="POST" class="crud-form">
    @csrf

    <section class="card">
        <div class="card-head">
            <div>
                <h2>1. Child Information</h2>
                <p>Enter the child's particulars before completing the 20 M-CHAT-R questions.</p>
            </div>
            <span class="badge badge-info">Step 1 of 2</span>
        </div>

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
                <label for="child_age_months">Child Age (in Months)</label>
                <input id="child_age_months" name="child_age_months" type="number" min="12" max="144" required placeholder="e.g. 24" value="{{ old('child_age_months', 24) }}">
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
            <label for="developmental_notes">Developmental & Caregiver Notes (Optional)</label>
            <textarea id="developmental_notes" name="developmental_notes" rows="2" placeholder="Any speech, eye contact, or sensory behaviors noticed...">{{ old('developmental_notes') }}</textarea>
        </div>
    </section>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>2. M-CHAT-R Behavioral Questions (All 20 Required)</h2>
                <p>Select <strong>Yes</strong> or <strong>No</strong> for every question below.</p>
            </div>
            <span class="badge badge-info">20 Questions</span>
        </div>

        <div style="display:flex; flex-direction:column; gap:0.85rem;">
            @foreach ($questions as $number => $q)
                @php
                    $oldAnswer = old("answers.{$number}");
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
                            <input type="radio" name="answers[{{ $number }}]" value="yes" required @checked($oldAnswer === 'yes')>
                            Yes
                        </label>
                        <label style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.45rem 0.95rem; border:1px solid var(--border); border-radius:999px; background:var(--white); cursor:pointer; font-weight:700; color:var(--navy);">
                            <input type="radio" name="answers[{{ $number }}]" value="no" required @checked($oldAnswer === 'no')>
                            No
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="crud-actions" style="margin-top:1.35rem; justify-content:flex-end;">
            <a href="{{ route('screening.index') }}" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">Calculate M-CHAT-R Score & Save</button>
        </div>
    </section>
</form>
@endsection