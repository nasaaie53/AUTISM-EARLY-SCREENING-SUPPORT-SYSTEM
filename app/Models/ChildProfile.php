<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable([
    'user_id',
    'child_code',
    'child_name',
    'my_kid_no',
    'date_of_birth',
    'gender',
    'support_level',
    'developmental_notes',
    'is_primary',
])]
class ChildProfile extends Model
{
    use HasFactory;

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

    public function getAgeDisplayAttribute(): string
    {
        if (! $this->date_of_birth) {
            return 'N/A';
        }

        $years = (int) $this->date_of_birth->diffInYears(Carbon::now());
        $months = (int) $this->date_of_birth->copy()->addYears($years)->diffInMonths(Carbon::now());

        if ($years < 2) {
            $totalMonths = (int) $this->date_of_birth->diffInMonths(Carbon::now());

            return "{$totalMonths} months old";
        }

        return $months > 0 ? "{$years} yrs {$months} mos" : "{$years} years old";
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->child_name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'CH';
    }
}
