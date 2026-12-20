<?php

namespace Database\Factories;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sponsor>
 */
class SponsorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'logo' => null,
            'banner' => null,
            'destination_url' => 'https://example.com',
            'placement' => SponsorPlacement::Homepage,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(30),
            'price' => 500000,
            'status' => SponsorStatus::Active,
        ];
    }
}
