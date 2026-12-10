<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['vet_service_id', 'user_id', 'pet_name', 'pet_species', 'preferred_date', 'preferred_time', 'notes', 'status'])]
class Appointment extends Model
{
    public const STATUSES = ['pending' => 'Waiting for reply', 'accepted' => 'Accepted', 'declined' => 'Declined'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(VetService::class, 'vet_service_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
