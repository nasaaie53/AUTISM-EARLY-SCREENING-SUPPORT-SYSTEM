<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObservationLog extends Model
{
    protected $table = 'observation_logs';

    protected $primaryKey = 'observationID';

    protected $fillable = ['developmentArea', 'observedBehaviour', 'environmentalAntecedent', 'durationMinutes', 'intensityLevel', 'reaction', 'evidenceFile', 'logID'];

    protected function casts(): array
    {
        return [
            'durationMinutes' => 'integer',
            'evidenceFile' => 'array',
            'observedBehaviour' => 'array',
            'environmentalAntecedent' => 'array',
            'reaction' => 'array',
        ];
    }

    public function behaviourLog(): BelongsTo
    {
        return $this->belongsTo(BehaviourLog::class, 'logID', 'logID');
    }
}
