<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChildProfile extends Model
{
    protected $fillable = [
        'user_id',
        'child_code',
        'child_name',
        'my_kid_no',
        'birth_cert_no',
        'oku_reg_no',
        'date_of_birth',
        'gender',
        'support_level',
        'oku_subcategory',
        'func_mobility',
        'func_daily_living',
        'func_communication',
        'func_behavior',
        'school_placement',
        'school_name',
        'developmental_notes',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_primary' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'child_id');
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim((string) $this->child_name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    /** e.g. "2 yrs 4 mo" – months matter for early screening. */
    public function getAgeLabelAttribute(): string
    {
        if (! $this->date_of_birth) {
            return 'Age unavailable';
        }

        $diff = $this->date_of_birth->diff(now());

        $parts = [];

        if ($diff->y > 0) {
            $parts[] = $diff->y.' yr'.($diff->y > 1 ? 's' : '');
        }

        if ($diff->m > 0) {
            $parts[] = $diff->m.' mo';
        }

        if (empty($parts)) {
            $parts[] = 'Under 1 mo';
        }

        return implode(' ', $parts);
    }
}
