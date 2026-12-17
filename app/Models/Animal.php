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
    'category_id', 'name', 'breed', 'sex', 'age_months', 'size', 'city', 'description',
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

    /** The age in words, in the current language, e.g. "2 years" or "سنتان". */
    public function ageLabel(bool $short = false): string
    {
        $m = $this->age_months;
        if ($m < 12) {
            return $short ? __(':count mo', ['count' => $m]) : trans_choice(':count months', $m);
        }
        $y = intdiv($m, 12);

        return $short ? trans_choice(':count yrs', $y) : trans_choice(':count years', $y);
    }

    /** The animal's show entry number, e.g. "Entry 024". */
    public function entryNumber(): string
    {
        return __('Entry :number', ['number' => str_pad((string) $this->id, 3, '0', STR_PAD_LEFT)]);
    }

    /** One record line: breed (or class), sex and age, e.g. "Beagle · Male · 2 years". */
    public function recordLine(): string
    {
        return implode(' · ', [
            $this->breed ?: __(str($this->category->name)->singular()->toString()),
            __(self::SEXES[$this->sex] ?? ucfirst($this->sex)),
            $this->ageLabel(),
        ]);
    }

    /** The classified lede: the facts an adopter scans for, packed into one line. */
    public function lede(): string
    {
        $parts = [$this->breed ?: __(str($this->category->name)->singular()->toString())];
        $parts[] = $this->sex === 'female' ? __('F') : __('M');
        $parts[] = $this->ageLabel(true);
        $extras = array_filter([
            $this->neutered ? ($this->sex === 'female' ? __('spayed') : __('neutered')) : null,
            $this->vaccinated ? __('vaccinated') : null,
        ]);

        return $this->name.' — '.implode(', ', $parts).'.'.($extras ? ' '.ucfirst(implode(', ', $extras)).'.' : '');
    }
}
