@extends('layouts.appointments-dashboard')

@section('title', 'Dashboard')
@section('heading', 'NGO Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('ap_content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i2"><i class="fa-regular fa-hourglass-half"></i></div>
                <div><div class="num">{{ $stats['pending'] }}</div><div class="lbl">Pending requests</div></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i1"><i class="fa-regular fa-calendar-check"></i></div>
                <div><div class="num">{{ $stats['today'] }}</div><div class="lbl">Today</div></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i3"><i class="fa-regular fa-clock"></i></div>
                <div><div class="num">{{ $stats['open_slots'] }}</div><div class="lbl">Open slots</div></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i4"><i class="fa-solid fa-circle-check"></i></div>
                <div><div class="num">{{ $stats['completed'] }}</div><div class="lbl">Completed</div></div>
            </div>
        </div>
    </div>

    <div class="tn-card mb-4">
        <div class="tn-card-header d-flex justify-content-between align-items-center">
            <span>Today's appointments</span>
            <a href="{{ route('appointments.ngo.slots.create') }}" class="btn btn-tn btn-sm"><i class="fa-solid fa-plus me-1"></i>Add slots</a>
        </div>
        <div class="tn-card-body">
            @forelse ($todays as $appointment)
                @include('appointments.partials.appointment-card', ['appointment' => $appointment, 'viewer' => 'ngo'])
            @empty
                <div class="empty-state">
                    <i class="fa-regular fa-calendar"></i>
                    <p class="mb-0">No appointments scheduled for today.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="tn-card">
        <div class="tn-card-header d-flex justify-content-between align-items-center">
            <span>Requests waiting for your reply</span>
            <a href="{{ route('appointments.ngo.appointments.index') }}" class="small">View all</a>
        </div>
        <div class="tn-card-body pb-1">
            @forelse ($pending as $appointment)
                @include('appointments.partials.appointment-card', ['appointment' => $appointment, 'viewer' => 'ngo'])
            @empty
                <div class="empty-state">
                    <i class="fa-regular fa-circle-check"></i>
                    <p class="mb-0">You are all caught up.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
