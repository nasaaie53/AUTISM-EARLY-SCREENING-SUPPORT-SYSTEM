<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Appointment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_DECLINED = 'declined';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_COMPLETED = 'completed';

    public const TYPES = [
        'screening' => 'Early Screening',
        'consultation' => 'Consultation',
        'follow_up' => 'Follow-up',
    ];

    protected $fillable = [
        'parent_id',
        'child_id',
        'ngo_id',
        'slot_id',
        'type',
        'reason',
        'status',
        'ngo_note',
        'cancelled_by',
        'cancel_reason',
    ];

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if (empty($appointment->reference)) {
                do {
                    $reference = 'APT-'.strtoupper(Str::random(6));
                } while (static::where('reference', $reference)->exists());

                $appointment->reference = $reference;
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function ngo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class,'child_id');
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(AvailabilitySlot::class, 'slot_id');
    }

    /** Pending or confirmed – i.e. still holding a slot. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function isActive(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true);
    }

    public function isUpcoming(): bool
    {
        return $this->isActive() && $this->slot->starts_at->isFuture();
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst(str_replace('_', ' ', (string) $this->type));
    }
}
