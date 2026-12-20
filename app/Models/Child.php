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
        return $this->hasMany(Appointment::class, 'child_id', 'id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(AnalyticsReport::class, 'child_id', 'id');
    }

    // Reporting & Analytics
    public function behaviorLogs(): HasMany
    {
        return $this->hasMany(BehaviorLog::class, 'child_id', 'id');
    }

    // Behaviour Monitoring
    public function behaviourLogs(): HasMany
    {
        return $this->hasMany(BehaviourLog::class, 'childID', 'id');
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
        if (! $this->date_of_birth) {
            return 'Age unavailable';
        }

        $diff = $this->date_of_birth->diff(now());

        $parts = [];

        if ($diff->y > 0) {
            $parts[] = $diff->y . ' yr' . ($diff->y > 1 ? 's' : '');
        }

Appointment-Schedulling
        $parts[] = $diff->m . ' mo';

        if ($diff->m > 0) {
            $parts[] = $diff->m.' mo';
        }

        if (empty($parts)) {
            $parts[] = 'Under 1 mo';
        }
 main

        return implode(' ', $parts);
    }
}
