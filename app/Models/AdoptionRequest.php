<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['animal_id', 'user_id', 'message', 'phone', 'status'])]
class AdoptionRequest extends Model
{
    public const STATUSES = ['pending' => 'Waiting for reply', 'approved' => 'Approved', 'declined' => 'Declined'];

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function adopter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
