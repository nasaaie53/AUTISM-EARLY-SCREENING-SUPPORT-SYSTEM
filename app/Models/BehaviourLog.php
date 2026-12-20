<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BehaviourLog extends Model
{
    protected $table = 'behaviour_logs';

    protected $primaryKey = 'logID';

    protected $fillable = [
        'logName',
        'logDate',
        'logTime',
        'logType',
        'moodRating',
        'notes',
        'parentID',
        'childID',
    ];

    protected function casts(): array
    {
        return [
            'logDate' => 'date',
            'moodRating' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parentID');
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class, 'childID', 'id');
    }

    public function observations(): HasMany
    {
        return $this->hasMany(
            ObservationLog::class,
            'logID',
            'logID'
        );
    }
}
