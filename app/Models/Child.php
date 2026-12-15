<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $table = 'children';
    protected $primaryKey = 'childID';
    protected $fillable = ['parentID', 'childName'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parentID');
    }

    public function behaviourLogs(): HasMany
    {
        return $this->hasMany(BehaviourLog::class, 'childID', 'childID');
    }
}
