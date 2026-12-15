<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\AppointmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    private const FILTERS = ['pending', 'confirmed', 'completed', 'cancelled', 'all'];

    public function __construct(private AppointmentService $appointments)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        if (! in_array($status, self::FILTERS, true)) {
            $status = 'pending';
        }

        $all = $request->user()->ngoAppointments()->with(['slot', 'child', 'parent'])->get();

        $filtered = match ($status) {
            'all' => $all,
            'cancelled' => $all->whereIn('status', [Appointment::STATUS_CANCELLED, Appointment::STATUS_DECLINED]),
            default => $all->where('status', $status),
        };

        $appointments = in_array($status, ['pending', 'confirmed'], true)
            ? $filtered->sortBy(fn ($a) => $a->slot->starts_at)->values()
            : $filtered->sortByDesc(fn ($a) => $a->slot->starts_at)->values();

        $counts = [
            'pending' => $all->where('status', 'pending')->count(),
            'confirmed' => $all->where('status', 'confirmed')->count(),
            'completed' => $all->where('status', 'completed')->count(),
            'cancelled' => $all->whereIn('status', [Appointment::STATUS_CANCELLED, Appointment::STATUS_DECLINED])->count(),
            'all' => $all->count(),
        ];

        return view('appointments.ngo.appointments.index', compact('appointments', 'status', 'counts'));
    }

    public function show(Request $request, Appointment $appointment): View
    {
        $this->authorizeAppointment($request, $appointment);

        $appointment->load(['slot', 'child', 'parent']);

        return view('appointments.ngo.appointments.show', compact('appointment'));
    }

    public function confirm(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);

        $data = $request->validate(['ngo_note' => ['nullable', 'string', 'max:1000']]);

        $this->appointments->confirm($appointment, $data['ngo_note'] ?? null);

        return back()->with('success', 'Appointment confirmed.');
    }

    public function decline(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);

        $data = $request->validate(['ngo_note' => ['required', 'string', 'max:1000']]);

        $this->appointments->decline($appointment, $data['ngo_note']);

        return back()->with('success', 'Request declined. The slot is open again.');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);

        $data = $request->validate(['cancel_reason' => ['required', 'string', 'max:500']]);

        $this->appointments->cancel($appointment, 'ngo', $data['cancel_reason']);

        return back()->with('success', 'Appointment cancelled. The slot is open again.');
    }

    public function complete(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($request, $appointment);

        $data = $request->validate(['ngo_note' => ['nullable', 'string', 'max:2000']]);

        $this->appointments->complete($appointment, $data['ngo_note'] ?? null);

        return back()->with('success', 'Appointment marked as completed.');
    }

    private function authorizeAppointment(Request $request, Appointment $appointment): void
    {
        abort_unless((int) $appointment->ngo_id === (int) $request->user()->id, 403);
    }
}
