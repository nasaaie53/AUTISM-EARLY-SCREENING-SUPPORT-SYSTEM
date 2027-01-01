@extends('layouts.appointments-dashboard')

@php $editing = (bool) $child; @endphp

@section('title', $editing ? 'Edit Child' : 'Add Child')
@section('heading', $editing ? 'Edit Child' : 'Add Child')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('appointments.parent.children.index') }}">My Children</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? 'Edit' : 'Add' }}</li>
@endsection

@section('ap_content')
    <div class="tn-card">
        <div class="tn-card-header">Child details</div>
        <div class="tn-card-body">
            <form method="POST" action="{{ $editing ? route('appointments.parent.children.update', $child) : route('appointments.parent.children.store') }}">
                @csrf
                @if ($editing) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="child_name" class="form-label">Child's name</label>
                        <input type="text" id="child_name" name="child_name" value="{{ old('child_name', $child?->child_name) }}"
                               class="form-control @error('child_name') is-invalid @enderror" required>
                        @error('child_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="date_of_birth" class="form-label">Date of birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth"
                               value="{{ old('date_of_birth', $child?->date_of_birth?->format('Y-m-d')) }}"
                               max="{{ now()->toDateString() }}"
                               class="form-control @error('date_of_birth') is-invalid @enderror" required>
                        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select…</option>
                            <option value="male" @selected(old('gender', $child?->gender) === 'male')>Male</option>
                            <option value="female" @selected(old('gender', $child?->gender) === 'female')>Female</option>
                        </select>
                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="developmental_notes" class="form-label">Notes / concerns <small class="text-muted">(optional)</small></label>
                        <textarea id="developmental_notes" name="developmental_notes" rows="3"
                                  class="form-control @error('developmental_notes') is-invalid @enderror"
                                  placeholder="Anything the NGO team should know before meeting your child">{{ old('developmental_notes', $child?->developmental_notes) }}</textarea>
                        @error('developmental_notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-tn">{{ $editing ? 'Save changes' : 'Add child' }}</button>
                    <a href="{{ route('appointments.parent.children.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
