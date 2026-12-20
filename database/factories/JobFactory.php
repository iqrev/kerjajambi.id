<?php

namespace Database\Factories;

use App\Enums\ApplyMethod;
use App\Enums\EducationLevel;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\WorkSystem;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->jobTitle();

        return [
            'company_id' => Company::factory(),
            'category_id' => JobCategory::factory(),
            'district_id' => District::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('#####'),
            'description' => fake()->paragraphs(2, true),
            'responsibilities' => "- Menjalankan tugas harian sesuai SOP\n- Melaporkan progres kerja ke koordinator",
            'requirements' => "- Minimal pendidikan SMA/SMK sederajat\n- Domisili Jambi dan sekitarnya",
            'education' => EducationLevel::SmaSmk,
            'job_type' => JobType::FullTime,
            'work_system' => WorkSystem::Onsite,
            'working_hours' => 'Senin sampai Sabtu, 08:00 sampai 17:00 WIB',
            'salary_min' => 2800000,
            'salary_max' => 3500000,
            'salary_disclosed' => true,
            'address' => 'Jl. Jenderal Sudirman, Kota Jambi',
            'vacancies' => 1,
            'apply_method' => ApplyMethod::Whatsapp,
            'apply_contact' => '081234567890',
            'apply_url' => null,
            'apply_instructions' => 'Kirim CV dan lamaran singkat melalui WhatsApp.',
            'source_url' => null,
            'source_type' => JobSourceType::Manual,
            'source_hash' => null,
            'status' => JobStatus::Published,
            'rejection_reason' => null,
            'scam_risk_score' => 5,
            'scam_risk_notes' => null,
            'is_verified' => true,
            'is_featured' => false,
            'featured_until' => null,
            'is_urgent' => false,
            'published_at' => now()->subDays(2),
            'expires_at' => now()->addDays(28),
            'verified_at' => now()->subDays(2),
            'views_count' => 0,
            'apply_clicks' => 0,
            'created_by' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Published,
            'published_at' => now()->subDay(),
            'expires_at' => now()->addDays(29),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
            'featured_until' => now()->addDays(15),
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_verified' => true,
            'verified_at' => now()->subDay(),
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_urgent' => true,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Expired,
            'is_featured' => false,
            'featured_until' => null,
            'published_at' => now()->subDays(35),
            'expires_at' => now()->subDays(5),
        ]);
    }

    public function pendingReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::PendingReview,
            'published_at' => null,
            'expires_at' => now()->addDays(30),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Rejected,
            'rejection_reason' => 'Informasi kontak perusahaan tidak dapat diverifikasi.',
            'published_at' => null,
        ]);
    }

    public function withSalary(int $min = 3000000, int $max = 4500000): static
    {
        return $this->state(fn (array $attributes) => [
            'salary_min' => $min,
            'salary_max' => $max,
            'salary_disclosed' => true,
        ]);
    }

    public function withoutSalary(): static
    {
        return $this->state(fn (array $attributes) => [
            'salary_min' => null,
            'salary_max' => null,
            'salary_disclosed' => false,
        ]);
    }
}
