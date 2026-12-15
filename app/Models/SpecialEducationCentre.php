<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecialEducationCentre extends Model
{
    protected $table = 'special_education_centres';

    protected $primaryKey = 'centreID';

    protected $fillable = [
        'centreName',
        'centreAddress',
        'contactNumber',
        'emailAddress',
        'centreType',
        'services',
        'ngoID',
    ];

    public function ngo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ngoID', 'id');
    }
}
