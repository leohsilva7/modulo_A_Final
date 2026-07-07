<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Animal extends Model
{
    protected $table = 'animals';

    protected $guarded = [];

    public $timestamps = false;

    public function extinctionRisk(): BelongsTo
    {
        return $this->belongsTo(ExtinctionRisk::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function feedClass(): BelongsTo
    {
        return $this->belongsTo(FeedClass::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function pictures(): HasMany
    {
        return $this->hasMany(AnimalPicture::class);
    }

    public function getSlug(): string
    {
        return Str::slug($this->name);
    }

    public function getExtinctionRiskColor(): string
    {
        $extinctionRisk = $this->extinctionRisk()->firstOrFail();
        $colors = [
            '1' => 'green',
            '2' => 'yellow',
            '3' => 'orange',
            '4' => 'red',
        ];

        return $colors[$extinctionRisk->id];
    }

    public function getNextAvailableImageIndex(): int
    {
        $maxNumber = $this->pictures()
            ->get()
            ->map(fn (AnimalPicture $picture) => pathinfo($picture->filepath, PATHINFO_FILENAME))
            ->max();

        return ($maxNumber ?? 0) + 1;
    }

    public function incrementVisit(): void
    {
        $this->increment('visits');
    }
}
