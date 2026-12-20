<?php

namespace Database\Factories;

use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<JobCategory>
 */
class JobCategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'icon' => 'briefcase',
            'seo_title' => 'Lowongan Kerja '.$name.' di Jambi Terbaru',
            'seo_description' => 'Temukan daftar lowongan kerja '.$name.' terbaru di Kota Jambi dan area penyangga.',
            'intro_content' => 'Informasi lowongan kerja bidang '.$name.' yang tersedia di wilayah Kota Jambi dan sekitarnya.',
            'sort_order' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
