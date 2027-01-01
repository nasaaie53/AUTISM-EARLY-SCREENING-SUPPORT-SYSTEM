@extends('layouts.appointments-dashboard')

@section('title', 'My Availability')
@section('heading', 'My Availability')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">My Availability</li>
@endsection

@section('ap_content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Upcoming time slots</h5>
        <a href="{{ route('appointments.ngo.slots.create') }}" class="btn btn-tn btn-sm"><i class="fa-solid fa-plus me-1"></i>Add slots</a>
    </div>

    @forelse ($slotsByDate as $dateKey => $slots)
        <div class="tn-card mb-3">
            <div class="tn-card-header">
                <i class="fa-regular fa-calendar me-1" style="color: var(--tn-primary)"></i>
                {{ \Carbon\Carbon::parse($dateKey)->format('l, d M Y') }}
                <span class="badge bg-light text-dark ms-2">{{ $slots->count() }} slot(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Booked by</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($slots as $slot)
                            @php $booking = $slot->appointments->first(); @endphp
                            <tr>
                                <td class="fw-medium">{{ $slot->time_range }}</td>
                                <td>
                                    <i class="fa-solid {{ $slot->mode === 'online' ? 'fa-video' : 'fa-location-dot' }} me-1 text-muted"></i>{{ $slot->mode_label }}
                                </td>
                                <td>
                                    @if ($slot->status === 'open')
                                        <span class="status-badge status-confirmed">open</span>
                                    @else
                                        <span class="status-badge status-pending">booked</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($booking)
                                        <a href="{{ route('appointments.ngo.appointments.show', $booking) }}">{{ $booking->child->child_name }}</a>
                                        <small class="text-muted">({{ $booking->status }})</small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($slot->status === 'open')
                                        <form method="POST" action="{{ route('appointments.ngo.slots.destroy', $slot) }}"
                                              onsubmit="return confirm('Delete this slot?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="tn-card">
            <div class="empty-state">
                <i class="fa-regular fa-clock"></i>
                <p class="mb-2">You have not published any time slots yet.</p>
                <a href="{{ route('appointments.ngo.slots.create') }}" class="btn btn-tn btn-sm">Add your first slots</a>
            </div>
        </div>
    @endforelse
@endsection
