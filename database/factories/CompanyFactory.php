<?php

namespace Database\Factories;

use App\Enums\CompanyVerificationStatus;
use App\Models\Company;
use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'logo' => null,
            'description' => fake()->paragraph(2),
            'address' => fake()->streetAddress().', Kota Jambi',
            'district_id' => District::factory(),
            'phone' => '0812'.fake()->numerify('########'),
            'email' => fake()->companyEmail(),
            'website' => 'https://example.com',
            'instagram' => '@'.Str::slug($name, '_'),
            'verification_status' => CompanyVerificationStatus::Verified,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => CompanyVerificationStatus::Verified,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => CompanyVerificationStatus::Unverified,
        ]);
    }
}
