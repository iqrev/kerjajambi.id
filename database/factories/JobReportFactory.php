<?php

namespace Database\Factories;

use App\Enums\JobReportCategory;
use App\Enums\JobReportStatus;
use App\Models\Job;
use App\Models\JobReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobReport>
 */
class JobReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_id' => Job::factory(),
            'category' => JobReportCategory::Closed,
            'description' => 'Lowongan ini sudah ditutup saat saya menghubungi kontak HRD.',
            'reporter_contact' => null,
            'reporter_ip_hash' => hash('sha256', '127.0.0.1'),
            'status' => JobReportStatus::Open,
            'admin_notes' => null,
            'resolved_at' => null,
        ];
    }
}
