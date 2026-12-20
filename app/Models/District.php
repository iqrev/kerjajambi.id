<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'city',
        'city_slug',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::saving(function (District $district): void {
            if (filled($district->city) && (blank($district->city_slug) || $district->isDirty('city'))) {
                $district->city_slug = Str::slug($district->city);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return array<string, string>
     */
    public static function cityOptions(): array
    {
        $rows = static::query()
            ->active()
            ->whereNotNull('city')
            ->get(['city', 'city_slug'])
            ->unique(fn (District $d): string => $d->city_slug ?: Str::slug($d->city))
            ->sortBy(fn (District $d): string => self::citySortKey($d->city));

        $options = [];
        foreach ($rows as $row) {
            $slug = $row->city_slug ?: Str::slug($row->city);
            $options[$slug] = $row->city;
        }

        return $options;
    }

    /**
     * @return Collection<string, Collection<int, District>>
     */
    public static function groupedActiveByCity(): Collection
    {
        return static::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'city', 'city_slug'])
            ->sortBy(fn (District $d): string => self::citySortKey($d->city).'|'.$d->name)
            ->groupBy('city');
    }

    public static function citySortKey(string $city): string
    {
        return match ($city) {
            'Kota Jambi' => '00_'.$city,
            'Kota Sungai Penuh' => '01_'.$city,
            default => '02_'.$city,
        };
    }
}
