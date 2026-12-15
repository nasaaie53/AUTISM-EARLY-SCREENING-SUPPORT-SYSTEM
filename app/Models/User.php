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
    'specialization',
    'bio',
    'city',
    'relationship',
    'ngo_name',
    'registration_no',
    'address',
    'services_description',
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
        ];
    }
}
