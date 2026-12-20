<?php

namespace Database\Factories;

use App\Enums\AiIngestionInputType;
use App\Enums\ScamRiskLevel;
use App\Models\AiIngestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiIngestion>
 */
class AiIngestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'input_type' => AiIngestionInputType::Text,
            'original_text' => 'Dibutuhkan Kasir Kedai Kopi di Telanaipura Jambi.',
            'original_file_path' => null,
            'source_url' => null,
            'source_hash' => hash('sha256', fake()->unique()->sentence()),
            'extracted_data' => ['job_title' => 'Kasir'],
            'scam_risk_score' => 10,
            'scam_risk_level' => ScamRiskLevel::Low,
            'scam_risk_notes' => 'Tidak ditemukan indikasi pungutan biaya.',
            'processing_status' => 'pending_review',
            'duplicate_job_id' => null,
            'created_job_id' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ];
    }
}
