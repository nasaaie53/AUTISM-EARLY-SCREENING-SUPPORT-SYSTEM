<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AvailabilitySlot extends Model
{
    public const STATUS_OPEN = 'open';
    public const STATUS_BOOKED = 'booked';

    public const MODES = [
        'in_person' => 'In person',
        'online' => 'Online',
    ];

    protected $fillable = [
        'ngo_id',
        'slot_date',
        'start_time',
        'end_time',
        'mode',
        'location',
        'status',
    ];

    // NOTE: slot_date is deliberately NOT cast to a date, so it is always a plain 'Y-m-d' string.

    public function ngo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'slot_id');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    /** Slots that start in the future (today's slots only if the start time has not passed). */
    public function scopeUpcoming(Builder $query): Builder
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->format('H:i:s');

        return $query->where(function (Builder $outer) use ($today, $now) {
            $outer->where('slot_date', '>', $today)
                ->orWhere(function (Builder $inner) use ($today, $now) {
                    $inner->where('slot_date', $today)->where('start_time', '>', $now);
                });
        });
    }

    public function dateKey(): string
    {
        return substr((string) $this->slot_date, 0, 10);
    }

    public function getStartsAtAttribute(): Carbon
    {
        return Carbon::parse($this->dateKey() . ' ' . $this->start_time);
    }

    public function getEndsAtAttribute(): Carbon
    {
        return Carbon::parse($this->dateKey() . ' ' . $this->end_time);
    }

    public function getTimeRangeAttribute(): string
    {
        return $this->starts_at->format('g:i A') . ' – ' . $this->ends_at->format('g:i A');
    }

    public function getModeLabelAttribute(): string
    {
        return self::MODES[$this->mode] ?? ucfirst((string) $this->mode);
    }
}
