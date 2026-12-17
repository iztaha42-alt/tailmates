<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'kind', 'city', 'address', 'phone', 'website', 'opening_hours', 'about'])]
class ShelterProfile extends Model
{
    public const KINDS = ['shelter' => 'Shelter', 'rescue' => 'Rescue'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The animals this shelter has listed (they belong to the shelter's user account). */
    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class, 'user_id', 'user_id');
    }
}
