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
}
