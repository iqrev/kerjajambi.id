<?php

namespace App\Models;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sponsor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'logo',
        'banner',
        'destination_url',
        'placement',
        'start_at',
        'end_at',
        'price',
        'impressions_count',
        'clicks_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'placement' => SponsorPlacement::class,
            'status' => SponsorStatus::class,
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'price' => 'integer',
            'impressions_count' => 'integer',
            'clicks_count' => 'integer',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(SponsorEvent::class);
    }

    public function ctrPercentage(): string
    {
        if ($this->impressions_count <= 0) {
            return '0%';
        }

        return number_format(($this->clicks_count / $this->impressions_count) * 100, 1).'%';
    }

    public function scopeActiveForPlacement(Builder $query, SponsorPlacement|string $placement): Builder
    {
        $value = $placement instanceof SponsorPlacement ? $placement->value : $placement;

        return $query->where('placement', $value)
            ->where('status', SponsorStatus::Active)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->orderByDesc('start_at');
    }
}
