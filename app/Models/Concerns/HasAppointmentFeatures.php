<?php

namespace App\Models\Concerns;

use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\Child;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Add to the existing User model:   use HasAppointmentFeatures;
 * (inside the class, next to HasFactory / Notifiable), and add the five new column names
 * (role, phone, organization, specialization, bio) to its #[Fillable([...])] list.
 *
 * It gives the User the appointment-module role helpers and relations,
 * so the team's User.php does not need to be replaced.
 */
trait HasAppointmentFeatures
{
    /** Eloquent calls initialize{TraitName}() automatically – this makes the new columns mass-assignable. */
    public function initializeHasAppointmentFeatures(): void
    {
        $this->mergeFillable(['role', 'phone', 'organization', 'specialization', 'bio']);
    }

    /** Anyone who is not an NGO account is treated as a parent (e.g. users registered before roles existed). */
    public function isParent(): bool
    {
        return ($this->role ?? 'parent') === 'parent';
    }

    public function isNgo(): bool
    {
        return $this->role === 'ngo';
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim((string) $this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    // ---- Parent relations
    public function children(): HasMany
    {
        return $this->hasMany(Child::class, 'parent_id');
    }

    public function parentAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'parent_id');
    }

    // ---- NGO relations
    public function slots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class, 'ngo_id');
    }

    public function ngoAppointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'ngo_id');
    }
}
