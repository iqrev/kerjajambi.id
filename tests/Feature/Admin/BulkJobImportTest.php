<?php

namespace Tests\Feature\Admin;

use App\Enums\ApplyMethod;
use App\Enums\JobStatus;
use App\Models\Job;
use App\Services\Job\BulkJobImportService;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\JobCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class BulkJobImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DistrictSeeder::class,
            JobCategorySeeder::class,
        ]);
    }

    public function test_bulk_import_parses_csv_and_json_and_maps_fields_safely(): void
    {
        $service = app(BulkJobImportService::class);

        $csv = "\xEF\xBB\xBFcompany_name,title,category,regency_name,district_name,education,job_type,apply_method,apply_contact,salary_min,salary_max\n"
            ."\"Toko Maju\",\"Kasir Toko\",\"Retail\",\"Kota Jambi\",\"Pasar Jambi\",\"SMA/SMK, D3\",\"full_time\",\"whatsapp\",\"081234567890\",2500000,3000000\n";

        $csvRows = $service->parseCsvContent($csv);
        $result = $service->importRows($csvRows, JobStatus::Published, null, false);

        $this->assertSame(1, $result['imported']);
        $this->assertDatabaseHas('jobs', [
            'title' => 'Kasir Toko',
            'status' => JobStatus::Published->value,
            'apply_method' => ApplyMethod::Whatsapp->value,
            'apply_contact' => '081234567890',
            'salary_disclosed' => true,
        ]);

        $json = json_encode([[
            'company_name' => 'PT Sinar Jambi',
            'title' => 'Admin Gudang',
            'category' => 'Administrasi & Perkantoran',
            'regency_name' => 'Bungo',
            'apply_method' => 'email',
            'apply_contact' => 'hrd@sinarjambi.test',
            'company_logo_url' => 'http://127.0.0.1/secret.png',
        ]], JSON_THROW_ON_ERROR);

        $jsonRows = $service->parseJsonContent($json);
        $result2 = $service->importRows($jsonRows, JobStatus::PendingReview, null, true);

        $this->assertSame(1, $result2['imported']);
        $this->assertSame(0, $result2['logos_saved']);

        $adminJob = Job::query()->where('title', 'Admin Gudang')->firstOrFail();
        $this->assertSame(JobStatus::PendingReview, $adminJob->status);
        $this->assertSame('Admin', $adminJob->category->name);
    }

    public function test_bulk_import_rejects_malformed_json(): void
    {
        $this->expectException(InvalidArgumentException::class);
        app(BulkJobImportService::class)->parseJsonContent('{not valid json');
    }
}
