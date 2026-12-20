<?php

namespace Database\Factories;

use App\Enums\CvInputMode;
use App\Enums\CvProcessingStatus;
use App\Enums\PaymentStatus;
use App\Models\CvGeneration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CvGeneration>
 */
class CvGenerationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tracking_code' => 'CV-2026-'.Str::upper(Str::random(6)),
            'job_id' => null,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => '0812'.fake()->numerify('########'),
            'input_mode' => CvInputMode::Manual,
            'original_file_path' => null,
            'manual_input_payload' => [
                'name' => fake()->name(),
                'education' => 'S1 Manajemen',
                'experience' => 'Staff Admin 2 tahun',
                'skills' => 'Microsoft Excel, Administrasi',
            ],
            'output_file_path' => null,
            'amount' => 15000,
            'payment_status' => PaymentStatus::Pending,
            'processing_status' => CvProcessingStatus::WaitingPayment,
            'ai_provider' => null,
            'error_message' => null,
            'privacy_consent_at' => now(),
            'processed_at' => null,
            'download_expires_at' => null,
            'data_expires_at' => null,
        ];
    }
}
