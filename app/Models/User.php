<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'city', 'phone'])]
#[Hidden(['password', 'remember_token', 'google_id'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_MEMBER = 'member';

    public const ROLE_VET = 'vet';

    public const ROLE_SHELTER = 'shelter';

    /** The roles someone can pick when joining, with the label shown on the sign-up page. */
    public const ROLES = [
        self::ROLE_MEMBER => ['Adopter or lister', 'Find an animal, or rehome one.'],
        self::ROLE_SHELTER => ['Shelter or rescue', 'List your animals under your organisation.'],
        self::ROLE_VET => ['Vet or clinic', 'Offer services and take bookings.'],
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isVet(): bool
    {
        return $this->role === self::ROLE_VET;
    }

    public function isShelter(): bool
    {
        return $this->role === self::ROLE_SHELTER;
    }

    public function shelterProfile(): HasOne
    {
        return $this->hasOne(ShelterProfile::class);
    }

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function adoptionRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function vetProfile(): HasOne
    {
        return $this->hasOne(VetProfile::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
