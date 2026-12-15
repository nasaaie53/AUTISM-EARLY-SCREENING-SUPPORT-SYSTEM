<?php

namespace App\Models;

use App\Models\Concerns\HasAppointmentFeatures;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'user_role',
    'phone',
    'organization',
    'city',
    'relationship',
    'ngo_name',
    'registration_no',
    'address',
    'services_description',
    // BPPOKU Header
    'bppoku_state',
    'bppoku_district',
    'bppoku_reg_no',
    'bppoku_reg_type',
    'bppoku_old_reg_no',
    'bppoku_reg_date',
    // Bahagian A: Maklumat Peribadi
    'mykad_no',
    'army_ic_no',
    'marital_status',
    'children_count',
    'home_phone',
    'office_phone',
    'mailing_address',
    'mailing_city',
    'mailing_postcode',
    'mailing_state',
    // Bahagian A: Maklumat Pendidikan
    'education_level',
    'education_other',
    'field_of_study',
    'institution_name',
    // Bahagian A: Maklumat Pekerjaan
    'employment_sector',
    'employment_status',
    'occupation',
    'employer_name',
    'employer_phone',
    'employer_address',
    'employer_city',
    'employer_postcode',
    'employer_state',
    'monthly_income',
    'other_income_source',
    'seeking_job',
    // Bahagian A: Maklumat Waris Terdekat
    'nok_mykad_no',
    'nok_passport_no',
    'nok_full_name',
    'nok_nationality_type',
    'nok_nationality_other',
    'nok_relationship',
    'nok_relationship_other',
    'nok_occupation',
    'nok_monthly_income',
    'nok_permanent_address',
    'nok_permanent_postcode',
    'nok_permanent_city',
    'nok_permanent_state',
    'nok_home_phone',
    'nok_office_phone',
    'nok_mobile_phone',
    'nok_email',
    'nok_mailing_address',
    'nok_mailing_postcode',
    'nok_mailing_city',
    'nok_mailing_state',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasAppointmentFeatures, HasFactory, Notifiable;

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function childProfiles(): HasMany
    {
        return $this->hasMany(ChildProfile::class);
    }

    public function isParent(): bool
    {
        return ($this->user_role ?? 'parent') === 'parent';
    }

    public function isNgo(): bool
    {
        return $this->user_role === 'ngo';
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->isNgo() ? 'NGO Organization' : 'Parent / Caregiver';
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'bppoku_reg_date' => 'date',
        ];
    }
}
