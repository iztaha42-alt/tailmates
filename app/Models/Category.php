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

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
