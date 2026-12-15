@extends('layouts.appointments-dashboard')

@section('title', 'Appointment Requests')
@section('heading', 'Appointment Requests')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Appointment Requests</li>
@endsection

@section('ap_content')
    <ul class="nav tn-tabs flex-wrap">
        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled / Declined', 'all' => 'All'] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('appointments.ngo.appointments.index', ['status' => $key]) }}">
                    {{ $label }} <span class="badge bg-light text-dark ms-1">{{ $counts[$key] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @forelse ($appointments as $appointment)
        @include('appointments.partials.appointment-card', ['appointment' => $appointment, 'viewer' => 'ngo'])
    @empty
        <div class="tn-card">
            <div class="empty-state">
                <i class="fa-regular fa-calendar"></i>
                <p class="mb-0">No appointments in this list.</p>
            </div>
        </div>
    @endforelse
@endsection
