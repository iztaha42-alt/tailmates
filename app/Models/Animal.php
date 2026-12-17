<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Photos;

#[Fillable([
    'category_id', 'name', 'breed', 'sex', 'age_months', 'size', 'city', 'description', 'fee',
    'vaccinated', 'neutered', 'good_with_kids', 'good_with_pets', 'photo_path', 'photo_credit', 'status',
])]
class Animal extends Model
{
    use HasFactory;

    public const SEXES = ['female' => 'Female', 'male' => 'Male'];

    public const SIZES = ['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large'];

    public const AGES = [
        'young' => ['label' => 'Under 1 year', 'min' => 0, 'max' => 11],
        'adult' => ['label' => '1 to 7 years', 'min' => 12, 'max' => 95],
        'senior' => ['label' => '8 years and over', 'min' => 96, 'max' => 10000],
    ];

    public const STATUSES = ['available' => 'Available', 'reserved' => 'Reserved', 'adopted' => 'Adopted'];

    protected function casts(): array
    {
        return [
            'vaccinated' => 'boolean',
            'neutered' => 'boolean',
            'good_with_kids' => 'boolean',
            'good_with_pets' => 'boolean',
            'age_months' => 'integer',
            'fee' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function adoptionRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function scopeAvailable(Builder $query): void
    {
        $query->where('status', 'available');
    }

    public function photoUrl(): ?string
    {
        return Photos::url($this->photo_path);
    }

    public function ageLabel(bool $short = false): string
    {
        $m = $this->age_months;
        if ($m < 12) {
            return $short ? "{$m} mo" : $m.' '.str('month')->plural($m);
        }
        $y = intdiv($m, 12);

        return $short ? "{$y} yr".($y > 1 ? 's' : '') : $y.' '.str('year')->plural($y);
    }

    public function feeLabel(): string
    {
        return $this->fee > 0 ? config('tailmates.currency').number_format($this->fee) : 'No fee';
    }

    /** The animal's show entry number, e.g. "Entry 024". */
    public function entryNumber(): string
    {
        return 'Entry '.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    /** One record line: breed (or class), sex and age, e.g. "Beagle · Male · 2 years". */
    public function recordLine(): string
    {
        return implode(' · ', [
            $this->breed ?: str($this->category->name)->singular(),
            self::SEXES[$this->sex] ?? ucfirst($this->sex),
            $this->ageLabel(),
        ]);
    }

    /** The classified lede: the facts an adopter scans for, packed into one line. */
    public function lede(): string
    {
        $parts = [$this->breed ?: str($this->category->name)->singular()];
        $parts[] = $this->sex === 'female' ? 'F' : 'M';
        $parts[] = $this->ageLabel(true);
        $extras = array_filter([
            $this->neutered ? ($this->sex === 'female' ? 'spayed' : 'neutered') : null,
            $this->vaccinated ? 'vaccinated' : null,
        ]);

        return $this->name.' — '.implode(', ', $parts).'.'.($extras ? ' '.ucfirst(implode(', ', $extras)).'.' : '');
    }
}
