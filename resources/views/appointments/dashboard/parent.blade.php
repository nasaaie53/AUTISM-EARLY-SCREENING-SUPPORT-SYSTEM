@extends('layouts.appointments-dashboard')

@section('title', 'Dashboard')
@section('heading', 'Parent Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('ap_content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i1"><i class="fa-regular fa-calendar-check"></i></div>
                <div><div class="num">{{ $stats['upcoming'] }}</div><div class="lbl">Upcoming</div></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i2"><i class="fa-regular fa-hourglass-half"></i></div>
                <div><div class="num">{{ $stats['pending'] }}</div><div class="lbl">Awaiting NGO</div></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i3"><i class="fa-solid fa-circle-check"></i></div>
                <div><div class="num">{{ $stats['completed'] }}</div><div class="lbl">Completed</div></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tn-card stat-tile">
                <div class="stat-icon i4"><i class="fa-solid fa-children"></i></div>
                <div><div class="num">{{ $stats['children'] }}</div><div class="lbl">Children</div></div>
            </div>
        </div>
    </div>

    <div class="tn-card mb-4">
        <div class="tn-card-header d-flex justify-content-between align-items-center">
            <span>Next appointment</span>
            <a href="{{ route('appointments.parent.booking.index') }}" class="btn btn-tn btn-sm"><i class="fa-solid fa-plus me-1"></i>Book new</a>
        </div>
        <div class="tn-card-body">
            @if ($next)
                @include('appointments.partials.appointment-card', ['appointment' => $next, 'viewer' => 'parent'])
            @else
                <div class="empty-state">
                    <i class="fa-regular fa-calendar"></i>
                    <p class="mb-2">You have no upcoming appointments.</p>
                    <a href="{{ route('appointments.parent.booking.index') }}" class="btn btn-outline-tn btn-sm px-3">Find a time slot</a>
                </div>
            @endif
        </div>
    </div>

    @if ($upcoming->count() > 1)
        <div class="tn-card">
            <div class="tn-card-header d-flex justify-content-between align-items-center">
                <span>Coming up</span>
                <a href="{{ route('appointments.parent.appointments.index') }}" class="small">View all</a>
            </div>
            <div class="tn-card-body pb-1">
                @foreach ($upcoming->skip(1) as $appointment)
                    @include('appointments.partials.appointment-card', ['appointment' => $appointment, 'viewer' => 'parent'])
                @endforeach
            </div>
        </div>
    @endif
@endsection
