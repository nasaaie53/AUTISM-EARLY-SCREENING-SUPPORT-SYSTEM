<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $fillable = [
        'name',
        'age',
        'guardian_name',
        'support_level',
        'risk_status',
    ];

    public function reports(): HasMany
    {
        return $this->hasMany(AnalyticsReport::class);
    }

    public function behaviorLogs(): HasMany
    {
        return $this->hasMany(BehaviorLog::class);
    }
}