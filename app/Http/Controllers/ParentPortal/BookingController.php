<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\User;
use App\Services\AppointmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private AppointmentService $appointments) {}

    /** Browse NGOs and their open slots (Doccure-style "search & book"). */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'ngo_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date'],
            'mode' => ['nullable', Rule::in(array_keys(AvailabilitySlot::MODES))],
        ]);

        $slots = AvailabilitySlot::with('ngo')
            ->open()
            ->upcoming()
            ->when(! empty($filters['ngo_id']), fn ($q) => $q->where('ngo_id', $filters['ngo_id']))
            ->when(! empty($filters['date']), fn ($q) => $q->where('slot_date', date('Y-m-d', strtotime($filters['date']))))
            ->when(! empty($filters['mode']), fn ($q) => $q->where('mode', $filters['mode']))
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        return view('appointments.parent.booking.index', [
            'ngos' => User::where('role', 'ngo')->orderBy('organization')->orderBy('name')->get(),
            'slotsByNgo' => $slots->groupBy('ngo_id'),
            'filters' => $filters,
        ]);
    }

    /** Booking form for one chosen slot. */
    public function create(Request $request, AvailabilitySlot $slot): View|RedirectResponse
    {
        if ($slot->status !== AvailabilitySlot::STATUS_OPEN || ! $slot->starts_at->isFuture()) {
            return redirect()->route('appointments.parent.booking.index')
                ->with('error', 'That time slot is no longer available. Please choose another one.');
        }

        $children = $request->user()->children()->orderBy('child_name')->get();

        if ($children->isEmpty()) {
            return redirect()->route('appointments.parent.children.create')
                ->with('error', 'Please add your child first, then book an appointment.');
        }

        $slot->load('ngo');

        return view('appointments.parent.booking.create', compact('slot', 'children'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slot_id' => ['required', 'integer', 'exists:availability_slots,id'],
            'child_id' => [
                'required',
                Rule::exists('child_profiles', 'id')->where('user_id', $request->user()->id),
            ],
            'type' => ['required', Rule::in(array_keys(Appointment::TYPES))],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment = $this->appointments->book($request->user(), $data);

        return redirect()->route('appointments.parent.appointments.show', $appointment)
            ->with('success', 'Appointment requested! The NGO will confirm it shortly.');
    }
}
