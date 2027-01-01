{{-- Expects: $appointment (with slot, child, ngo, parent loaded) and $viewer ('parent' | 'ngo') --}}
@php
    $slot = $appointment->slot;
    $url = $viewer === 'parent'
        ? route('appointments.parent.appointments.show', $appointment)
        : route('appointments.ngo.appointments.show', $appointment);
@endphp

<div class="appt-card">
    <div class="appt-date">
        <span class="d">{{ $slot->starts_at->format('d') }}</span>
        <span class="m">{{ $slot->starts_at->format('M') }}</span>
        <span class="y">{{ $slot->starts_at->format('Y') }}</span>
    </div>

    <div class="appt-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <h6 class="mb-1">
                @if ($viewer === 'parent')
                    {{ $appointment->ngo->name }}
                    <small class="text-muted fw-normal">· {{ $appointment->ngo->organization }}</small>
                @else
                    {{ $appointment->child->child_name }}
                    <small class="text-muted fw-normal">· parent: {{ $appointment->parent->name }}</small>
                @endif
            </h6>
            @include('appointments.partials.status-badge', ['status' => $appointment->status])
        </div>

        <div class="appt-meta">
            <span><i class="fa-regular fa-clock"></i>{{ $slot->time_range }}</span>
            <span><i class="fa-solid fa-clipboard-list"></i>{{ $appointment->type_label }}</span>
            <span><i class="fa-solid {{ $slot->mode === 'online' ? 'fa-video' : 'fa-location-dot' }}"></i>{{ $slot->mode_label }}</span>
            @if ($viewer === 'parent')
                <span><i class="fa-solid fa-child"></i>{{ $appointment->child->child_name }}</span>
            @endif
            <span><i class="fa-solid fa-hashtag"></i>{{ $appointment->reference }}</span>
        </div>
    </div>

    <div>
        <a href="{{ $url }}" class="btn btn-outline-tn btn-sm px-3">View Details</a>
    </div>
</div>
