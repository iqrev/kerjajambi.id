<?php

namespace Database\Factories;

use App\Enums\ModerationStatus;
use App\Enums\PaymentStatus;
use App\Models\Company;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployerOrder>
 */
class EmployerOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tracking_code' => 'KJ-2026-'.fake()->unique()->numerify('#####'),
            'invoice_number' => 'INV-KJ-2026-'.fake()->unique()->numerify('#####'),
            'company_id' => Company::factory(),
            'job_id' => Job::factory()->pendingReview(),
            'package_id' => Package::factory(),
            'contact_name' => fake()->name(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => '0812'.fake()->numerify('########'),
            'total_amount' => 50000,
            'payment_status' => PaymentStatus::Pending,
            'moderation_status' => ModerationStatus::PendingReview,
            'admin_notes' => null,
            'paid_at' => null,
        ];
    }
}
