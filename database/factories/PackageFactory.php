<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('##'),
            'price' => 50000,
            'duration_days' => 30,
            'is_featured' => false,
            'priority_level' => 1,
            'social_promo' => null,
            'features' => ['Tayang 30 hari', 'Moderasi prioritas standar'],
            'is_active' => true,
        ];
    }
}
