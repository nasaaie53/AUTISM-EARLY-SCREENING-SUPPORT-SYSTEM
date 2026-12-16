<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $table = 'children';

    protected $fillable = [
        'parent_id',
        'name',
        'date_of_birth',
        'gender',
        'notes',
        'age',
        'guardian_name',
        'support_level',
        'risk_status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(AnalyticsReport::class);
    }

    public function behaviorLogs(): HasMany
    {
        return $this->hasMany(BehaviorLog::class);
    }

    /** e.g. "2 yrs 4 mo" – months matter for early screening. */
    public function getAgeLabelAttribute(): string
    {
        $diff = $this->date_of_birth->diff(now());
        $parts = [];

        if ($diff->y > 0) {
            $parts[] = $diff->y . ' yr' . ($diff->y > 1 ? 's' : '');
        }

        $parts[] = $diff->m . ' mo';

        return implode(' ', $parts);
    }
}
