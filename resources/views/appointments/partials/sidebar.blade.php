@php $user = auth()->user(); @endphp

<div class="tn-card overflow-hidden">
    <div class="text-center p-4 border-bottom">
        <div class="tn-avatar mb-2">{{ $user->initials }}</div>
        <h6 class="mb-0">{{ $user->name }}</h6>
        <small class="text-muted">
            @if ($user->isNgo())
                {{ $user->organization ?: 'NGO' }}
            @else
                Parent / Guardian
            @endif
        </small>
    </div>

    <div class="tn-side-menu py-2">
        <a href="{{ route('appointments.home') }}" class="{{ request()->routeIs('appointments.home') ? 'active' : '' }}">
            <i class="fa-solid fa-table-columns"></i> Dashboard
        </a>

        @if ($user->isParent())
            <a href="{{ route('appointments.parent.booking.index') }}" class="{{ request()->routeIs('appointments.parent.booking.*') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar-plus"></i> Book Appointment
            </a>
            <a href="{{ route('appointments.parent.appointments.index') }}" class="{{ request()->routeIs('appointments.parent.appointments.*') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar-check"></i> My Appointments
            </a>
            <a href="{{ route('appointments.parent.children.index') }}" class="{{ request()->routeIs('appointments.parent.children.*') ? 'active' : '' }}">
                <i class="fa-solid fa-children"></i> My Children
            </a>
        @else
            <a href="{{ route('appointments.ngo.appointments.index') }}" class="{{ request()->routeIs('appointments.ngo.appointments.*') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar-check"></i> Appointment Requests
            </a>
            <a href="{{ route('appointments.ngo.slots.index') }}" class="{{ request()->routeIs('appointments.ngo.slots.*') ? 'active' : '' }}">
                <i class="fa-regular fa-clock"></i> My Availability
            </a>
        @endif

    </div>
</div>
