<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isNgo()) {
            return $this->ngoDashboard($user);
        }

        return $this->parentDashboard($user);
    }

    private function parentDashboard($user): View
    {
        $appointments = $user->parentAppointments()->with(['slot', 'child', 'ngo'])->get();

        $upcoming = $appointments
            ->filter(fn ($a) => $a->isUpcoming())
            ->sortBy(fn ($a) => $a->slot->starts_at)
            ->values();

        $stats = [
            'upcoming' => $upcoming->count(),
            'pending' => $appointments->where('status', 'pending')->count(),
            'completed' => $appointments->where('status', 'completed')->count(),
            'children' => $user->children()->count(),
        ];

        return view('appointments.dashboard.parent', [
            'stats' => $stats,
            'next' => $upcoming->first(),
            'upcoming' => $upcoming->take(5),
        ]);
    }

    private function ngoDashboard($user): View
    {
        $appointments = $user->ngoAppointments()->with(['slot', 'child', 'parent'])->get();
        $today = now()->toDateString();

        $pending = $appointments
            ->where('status', 'pending')
            ->sortBy(fn ($a) => $a->slot->starts_at)
            ->values();

        $todays = $appointments
            ->filter(fn ($a) => $a->isActive() && $a->slot->dateKey() === $today)
            ->sortBy(fn ($a) => $a->slot->starts_at)
            ->values();

        $stats = [
            'pending' => $pending->count(),
            'today' => $todays->count(),
            'open_slots' => $user->slots()->open()->upcoming()->count(),
            'completed' => $appointments->where('status', 'completed')->count(),
        ];

        return view('appointments.dashboard.ngo', [
            'stats' => $stats,
            'pending' => $pending->take(5),
            'todays' => $todays,
        ]);
    }
}
