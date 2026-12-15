@extends('layouts.appointments-dashboard')

@section('title', 'My Children')
@section('heading', 'My Children')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">My Children</li>
@endsection

@section('ap_content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Registered children</h5>
        <a href="{{ route('appointments.parent.children.create') }}" class="btn btn-tn btn-sm"><i class="fa-solid fa-plus me-1"></i>Add child</a>
    </div>

    @forelse ($children as $child)
        <div class="appt-card">
            <div class="tn-avatar sm">{{$child->initials }}</div>
            <div class="appt-body">
                <h6 class="mb-1">{{ $child->child_name }}</h6>
                <div class="appt-meta">
                    <span><i class="fa-solid fa-cake-candles"></i>{{ $child->date_of_birth->format('d M Y') }} ({{ $child->age_label }})</span>
                    <span><i class="fa-solid fa-venus-mars"></i>{{ ucfirst($child->gender) }}</span>
                </div>
                @if ($child->developmental_notes)
                    <small class="text-muted d-block mt-1">{{ \Illuminate\Support\Str::limit($child->developmental_notes, 120) }}</small>
                @endif
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('appointments.parent.children.edit', $child) }}" class="btn btn-outline-tn btn-sm px-3">Edit</a>
                <form method="POST" action="{{ route('appointments.parent.children.destroy', $child) }}"
                      onsubmit="return confirm('Remove {{ addslashes($child->child_name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Remove</button>
                </form>
            </div>
        </div>
    @empty
        <div class="tn-card">
            <div class="empty-state">
                <i class="fa-solid fa-children"></i>
                <p class="mb-2">You have not added any children yet.</p>
                <a href="{{ route('appointments.parent.children.create') }}" class="btn btn-tn btn-sm">Add your first child</a>
            </div>
        </div>
    @endforelse
@endsection
