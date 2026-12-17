<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'code', 'blurb'])]
class Category extends Model
{
    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    /** The icon drawn on this class's tile. */
    public function icon(): string
    {
        return match ($this->slug) {
            'dogs' => 'dog', 'cats' => 'cat', 'rabbits' => 'rabbit', 'birds' => 'bird',
            'small-pets' => 'rat', 'reptiles' => 'turtle', default => 'heart',
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
