<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'screening_code',
    'child_name',
    'my_kid_no',
    'child_age_months',
    'gender',
    'total_score',
    'risk_level',
    'developmental_notes',
    'screening_date',
])]
class Screening extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'child_age_months' => 'integer',
            'total_score' => 'integer',
            'screening_date' => 'datetime',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ScreeningAnswer::class)->orderBy('question_number');
    }

    public function getRiskBadgeClassAttribute(): string
    {
        return match ($this->risk_level) {
            'High Risk' => 'badge-danger',
            'Medium Risk' => 'badge-warning',
            default => 'badge-success',
        };
    }

    public function getRecommendationAttribute(): string
    {
        return match ($this->risk_level) {
            'High Risk' => 'Score 8–20 indicates high likelihood of autism spectrum disorder or developmental delay. Immediate referral to a developmental pediatrician or special education centre for diagnostic evaluation and early intervention is strongly recommended.',
            'Medium Risk' => 'Score 3–7 indicates moderate risk. Conduct the M-CHAT-R Follow-Up interview with a therapist or clinician; if the follow-up score remains 2 or higher, refer for full diagnostic evaluation.',
            default => 'Score 0–2 indicates low risk. No immediate clinical referral is required unless caregiver concerns persist; re-screen at 24 months if the child is currently younger than 2 years old.',
        };
    }
}
