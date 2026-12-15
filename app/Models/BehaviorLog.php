<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BehaviorLog extends Model
{
    protected $fillable = [
        'child_id',
        'month_label',
        'communication_score',
        'social_score',
        'sensory_incidents',
        'dominant_trigger',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
