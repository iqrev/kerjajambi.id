<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'duration_days',
        'is_featured',
        'priority_level',
        'social_promo',
        'features',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'duration_days' => 'integer',
            'is_featured' => 'boolean',
            'priority_level' => 'integer',
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function employerOrders(): HasMany
    {
        return $this->hasMany(EmployerOrder::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('priority_level');
    }
}
