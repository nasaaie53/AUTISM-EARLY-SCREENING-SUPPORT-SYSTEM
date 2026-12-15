@extends('layouts.appointments-dashboard')

@section('title', 'My Appointments')
@section('heading', 'My Appointments')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">My Appointments</li>
@endsection

@section('ap_content')
    <ul class="nav tn-tabs">
        @foreach (['upcoming' => 'Upcoming', 'past' => 'Past', 'cancelled' => 'Cancelled / Declined'] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('appointments.parent.appointments.index', ['tab' => $key]) }}">
                    {{ $label }} <span class="badge bg-light text-dark ms-1">{{ $counts[$key] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @forelse ($appointments as $appointment)
        @include('appointments.partials.appointment-card', ['appointment' => $appointment, 'viewer' => 'parent'])
    @empty
        <div class="tn-card">
            <div class="empty-state">
                <i class="fa-regular fa-calendar"></i>
                <p class="mb-2">Nothing here yet.</p>
                @if ($tab === 'upcoming')
                    <a href="{{ route('appointments.parent.booking.index') }}" class="btn btn-tn btn-sm">Book an appointment</a>
                @endif
            </div>
        </div>
    @endforelse
@endsection
