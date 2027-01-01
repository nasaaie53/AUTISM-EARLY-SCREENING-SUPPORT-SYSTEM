<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * All appointment state changes live here so that the parent and NGO controllers
 * share one set of rules (and slots are always locked inside a transaction).
 */
class AppointmentService
{
    /** Parent books an open slot for one of their children. Starts as "pending". */
    public function book(User $parent, array $data): Appointment
    {
        return DB::transaction(function () use ($parent, $data) {
            $slot = AvailabilitySlot::whereKey($data['slot_id'])->lockForUpdate()->firstOrFail();
            $this->assertBookable($slot);

            $child = ChildProfile::where('user_id', $parent->id)->findOrFail($data['child_id']);

            $alreadyThatDay = Appointment::active()
                ->where('child_id', $child->id)
                ->whereHas('slot', fn ($q) => $q->where('slot_date', $slot->dateKey()))
                ->exists();

            if ($alreadyThatDay) {
                throw ValidationException::withMessages([
                    'child_id' => "{$child->child_name} already has an appointment booked on that day.",
                ]);
            }

            $slot->update(['status' => AvailabilitySlot::STATUS_BOOKED]);

            return Appointment::create([
                'parent_id' => $parent->id,
                'child_id' => $child->id,
                'ngo_id' => $slot->ngo_id,
                'slot_id' => $slot->id,
                'type' => $data['type'],
                'reason' => $data['reason'] ?? null,
                'status' => Appointment::STATUS_PENDING,
            ]);
        });
    }

    /** Parent moves an appointment to another open slot of the same NGO. Goes back to "pending". */
    public function reschedule(Appointment $appointment, int $newSlotId): Appointment
    {
        return DB::transaction(function () use ($appointment, $newSlotId) {
            $appointment = $this->lock($appointment);
            $this->assertStatus($appointment, [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED],
                'Only pending or confirmed appointments can be rescheduled.');

            if ($newSlotId === (int) $appointment->slot_id) {
                throw ValidationException::withMessages(['slot_id' => 'Please choose a different time slot.']);
            }

            $newSlot = AvailabilitySlot::whereKey($newSlotId)->lockForUpdate()->firstOrFail();

            if ((int) $newSlot->ngo_id !== (int) $appointment->ngo_id) {
                throw ValidationException::withMessages(['slot_id' => 'That slot belongs to a different NGO.']);
            }

            $this->assertBookable($newSlot);

            $this->releaseSlot($appointment->slot_id);
            $newSlot->update(['status' => AvailabilitySlot::STATUS_BOOKED]);

            $appointment->update([
                'slot_id' => $newSlot->id,
                'status' => Appointment::STATUS_PENDING, // NGO has to re-confirm the new time
            ]);

            return $appointment;
        });
    }

    /** Cancel by either side. $by is "parent" or "ngo". Frees the slot. */
    public function cancel(Appointment $appointment, string $by, ?string $reason = null): Appointment
    {
        return DB::transaction(function () use ($appointment, $by, $reason) {
            $appointment = $this->lock($appointment);
            $this->assertStatus($appointment, [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED],
                'Only pending or confirmed appointments can be cancelled.');

            $appointment->update([
                'status' => Appointment::STATUS_CANCELLED,
                'cancelled_by' => $by,
                'cancel_reason' => $reason,
            ]);

            $this->releaseSlot($appointment->slot_id);

            return $appointment;
        });
    }

    public function confirm(Appointment $appointment, ?string $note = null): Appointment
    {
        return DB::transaction(function () use ($appointment, $note) {
            $appointment = $this->lock($appointment);
            $this->assertStatus($appointment, [Appointment::STATUS_PENDING], 'Only pending requests can be confirmed.');

            $appointment->update([
                'status' => Appointment::STATUS_CONFIRMED,
                'ngo_note' => $note,
            ]);

            return $appointment;
        });
    }

    public function decline(Appointment $appointment, string $reason): Appointment
    {
        return DB::transaction(function () use ($appointment, $reason) {
            $appointment = $this->lock($appointment);
            $this->assertStatus($appointment, [Appointment::STATUS_PENDING], 'Only pending requests can be declined.');

            $appointment->update([
                'status' => Appointment::STATUS_DECLINED,
                'ngo_note' => $reason,
            ]);

            $this->releaseSlot($appointment->slot_id);

            return $appointment;
        });
    }

    public function complete(Appointment $appointment, ?string $note = null): Appointment
    {
        return DB::transaction(function () use ($appointment, $note) {
            $appointment = $this->lock($appointment);
            $this->assertStatus($appointment, [Appointment::STATUS_CONFIRMED], 'Only confirmed appointments can be marked as completed.');

            $appointment->update([
                'status' => Appointment::STATUS_COMPLETED,
                'ngo_note' => $note ?: $appointment->ngo_note,
            ]);

            return $appointment;
        });
    }

    // ------------------------------------------------------------------

    private function lock(Appointment $appointment): Appointment
    {
        return Appointment::whereKey($appointment->id)->lockForUpdate()->firstOrFail();
    }

    private function assertStatus(Appointment $appointment, array $allowed, string $message): void
    {
        if (! in_array($appointment->status, $allowed, true)) {
            throw ValidationException::withMessages(['status' => $message]);
        }
    }

    private function assertBookable(AvailabilitySlot $slot): void
    {
        if ($slot->status !== AvailabilitySlot::STATUS_OPEN || ! $slot->starts_at->isFuture()) {
            throw ValidationException::withMessages([
                'slot_id' => 'Sorry, that time slot is no longer available. Please pick another one.',
            ]);
        }
    }

    private function releaseSlot(int|string $slotId): void
    {
        AvailabilitySlot::whereKey($slotId)->update(['status' => AvailabilitySlot::STATUS_OPEN]);
    }
}
