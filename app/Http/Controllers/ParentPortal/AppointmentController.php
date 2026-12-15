<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Services\AppointmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentService $appointments)
    {
    }

    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'upcoming');
        if (! in_array($tab, ['upcoming', 'past', 'cancelled'], true)) {
            $tab = 'upcoming';
        }

        $all = $request->user()->parentAppointments()->with(['slot', 'child', 'ngo'])->get();

        $filtered = $all->filter(function (Appointment $a) use ($tab) {
            return match ($tab) {
                'upcoming' => $a->isUpcoming(),
                'cancelled' => in_array($a->status, [Appointment::STATUS_CANCELLED, Appointment::STATUS_DECLINED], true),
                default => $a->status === Appointment::STATUS_COMPLETED
                    || ($a->isActive() && ! $a->slot->starts_at->isFuture()),
            };
        });

        // Upcoming: soonest first. Past / cancelled: most recent first.
        $appointments = $tab === 'upcoming'
            ? $filtered->sortBy(fn ($a) => $a->slot->starts_at)->values()
            : $filtered->sortByDesc(fn ($a) => $a->slot->starts_at)->values();

        $counts = [
            'upcoming' => $all->filter(fn ($a) => $a->isUpcoming())->count(),
            'past' => $all->filter(fn ($a) => $a->status === Appointment::STATUS_COMPLETED
                || ($a->isActive() && ! $a->slot->starts_at->isFuture()))->count(),
            'cancelled' => $all->whereIn('status', [Appointment::STATUS_CANCELLED, Appointment::STATUS_DECLINED])->count(),
        ];

        return view('appointments.parent.appointments.index', compact('appointments', 'tab', 'counts'));
    }

    public function show(Request $request, Appointment $appointment): View
    {
        $this->authorizeAppointment($request, $appointment);

        $appointment->load(['slot', 'child', 'ngo']);

        return view('appointments.parent.appointments.show', compact('appointment'));
    }

    public function reschedule(Request $request, Appointment $appointment): View|RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);
        $appointment->load(['slot', 'child', 'ngo']);

        if (! $appointment->isUpcoming()) {
            return redirect()->route('appointments.parent.appointments.show', $appointment)
                ->with('error', 'This appointment can no longer be rescheduled.');
        }

        $slotsByDate = AvailabilitySlot::open()
            ->upcoming()
            ->where('ngo_id', $appointment->ngo_id)
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($slot) => $slot->dateKey());

        return view('appointments.parent.appointments.reschedule', compact('appointment', 'slotsByDate'));
    }

    public function updateSchedule(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);

        $data = $request->validate([
            'slot_id' => ['required', 'integer', 'exists:availability_slots,id'],
        ]);

        $this->appointments->reschedule($appointment, (int) $data['slot_id']);

        return redirect()->route('appointments.parent.appointments.show', $appointment)
            ->with('success', 'Appointment rescheduled. The NGO needs to confirm the new time.');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);

        $data = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->appointments->cancel($appointment, 'parent', $data['cancel_reason'] ?? null);

        return redirect()->route('appointments.parent.appointments.index', ['tab' => 'cancelled'])
            ->with('success', 'Appointment cancelled.');
    }

    private function authorizeAppointment(Request $request, Appointment $appointment): void
    {
        abort_unless((int) $appointment->parent_id === (int) $request->user()->id, 403);
    }
}
