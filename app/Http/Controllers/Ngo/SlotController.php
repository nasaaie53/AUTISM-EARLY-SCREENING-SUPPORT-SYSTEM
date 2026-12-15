<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use App\Models\AvailabilitySlot;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SlotController extends Controller
{
    public function index(Request $request): View
    {
        $slotsByDate = $request->user()->slots()
            ->with(['appointments' => fn ($q) => $q->active()->with('child')])
            ->where('slot_date', '>=', Carbon::today()->toDateString())
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($slot) => $slot->dateKey());

        return view('appointments.ngo.slots.index', compact('slotsByDate'));
    }

    public function create(): View
    {
        return view('appointments.ngo.slots.create');
    }

    /** Creates one slot, or a whole range of slots (e.g. every 30 min between 9am–12pm for 5 days). */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date_from' => ['required', 'date', 'after_or_equal:today'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'duration' => ['required', 'integer', 'in:15,30,45,60,90'],
            'mode' => ['required', Rule::in(array_keys(AvailabilitySlot::MODES))],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $from = Carbon::parse($data['date_from'])->startOfDay();
        $to = Carbon::parse($data['date_to'] ?? $data['date_from'])->startOfDay();

        if ((int) $from->diffInDays($to) > 30) {
            return back()->withInput()->withErrors(['date_to' => 'Please create at most 31 days at a time.']);
        }

        $skipWeekends = $request->boolean('skip_weekends') && ! $from->isSameDay($to);
        $duration = (int) $data['duration'];
        $ngoId = $request->user()->id;

        $created = 0;
        $skipped = 0;

        for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
            if ($skipWeekends && $day->isWeekend()) {
                continue;
            }

            $dateString = $day->toDateString();
            $cursor = Carbon::parse($dateString . ' ' . $data['start_time']);
            $limit = Carbon::parse($dateString . ' ' . $data['end_time']);

            while ($cursor->copy()->addMinutes($duration)->lte($limit)) {
                if ($cursor->isPast()) {
                    $skipped++;
                } else {
                    $slot = AvailabilitySlot::firstOrCreate(
                        [
                            'ngo_id' => $ngoId,
                            'slot_date' => $dateString,
                            'start_time' => $cursor->format('H:i:s'),
                        ],
                        [
                            'end_time' => $cursor->copy()->addMinutes($duration)->format('H:i:s'),
                            'mode' => $data['mode'],
                            'location' => $data['location'] ?? null,
                            'status' => AvailabilitySlot::STATUS_OPEN,
                        ]
                    );

                    $slot->wasRecentlyCreated ? $created++ : $skipped++;
                }

                $cursor->addMinutes($duration);
            }
        }

        $message = "{$created} slot(s) created.";
        if ($skipped > 0) {
            $message .= " {$skipped} skipped (already exist or in the past).";
        }

        return redirect()->route('appointments.ngo.slots.index')->with($created > 0 ? 'success' : 'error', $message);
    }

    public function destroy(Request $request, AvailabilitySlot $slot): RedirectResponse
    {
        abort_unless((int) $slot->ngo_id === (int) $request->user()->id, 403);

        if ($slot->status !== AvailabilitySlot::STATUS_OPEN || $slot->appointments()->exists()) {
            return back()->with('error', 'Only unused slots can be deleted. Slots with appointments (or history) are kept.');
        }

        $slot->delete();

        return back()->with('success', 'Slot deleted.');
    }
}
