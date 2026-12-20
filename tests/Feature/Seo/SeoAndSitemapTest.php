<?php

namespace Tests\Feature\Seo;

use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_seo_jsonld_city_links_and_all_jobs_funnel(): void
    {
        $kotaDistrict = District::factory()->create([
            'name' => 'Telanaipura',
            'slug' => 'telanaipura',
            'city' => 'Kota Jambi',
            'city_slug' => 'kota-jambi',
        ]);
        $bungoDistrict = District::factory()->create([
            'name' => 'Pasar Muara Bungo',
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);

        $category = JobCategory::factory()->create([
            'name' => 'Retail & Kasir',
            'slug' => 'retail-kasir',
        ]);
        $company = Company::factory()->create(['district_id' => $kotaDistrict->id]);

        Job::factory()->published()->featured()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $kotaDistrict->id,
            'title' => 'Kasir Utama Kota Jambi',
            'slug' => 'kasir-utama-kota-jambi',
        ]);

        Job::factory()->published()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $bungoDistrict->id,
            'title' => 'Admin Gudang Bungo',
            'slug' => 'admin-gudang-bungo',
        ]);

        Model::preventLazyLoading();

        try {
            $response = $this->get('/');
            $response->assertOk();

            $html = (string) $response->getContent();
            $this->assertStringContainsString('"@type":"WebSite"', $html);
            $this->assertStringContainsString('"SearchAction"', $html);
            $this->assertStringContainsString('"@type":"Organization"', $html);
            $this->assertStringContainsString('"@type":"ItemList"', $html);
            $this->assertStringContainsString('"@type":"FAQPage"', $html);
            $this->assertStringContainsString('Lihat Semua Lowongan Kerja', $html);
            $this->assertStringContainsString('/loker/wilayah/kabupaten-bungo', $html);
            $this->assertStringContainsString('<details', $html);
            $this->assertStringContainsString('<summary', $html);
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_regional_city_landing_page_filters_jobs_and_renders_breadcrumbs_and_404_for_unknown(): void
    {
        $bungoDistrict = District::factory()->create([
            'name' => 'Pasar Muara Bungo',
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $kotaDistrict = District::factory()->create([
            'name' => 'Telanaipura',
            'slug' => 'telanaipura',
            'city' => 'Kota Jambi',
            'city_slug' => 'kota-jambi',
        ]);
        $category = JobCategory::factory()->create(['slug' => 'admin']);
        $company = Company::factory()->create(['district_id' => $bungoDistrict->id]);

        Job::factory()->published()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $bungoDistrict->id,
            'title' => 'Staff Toko Muara Bungo',
        ]);

        Job::factory()->published()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $kotaDistrict->id,
            'title' => 'Staff Admin Kota Jambi',
        ]);

        $response = $this->get('/loker/wilayah/kabupaten-bungo');
        $response->assertOk()
            ->assertSee('Lowongan Kerja Kabupaten Bungo')
            ->assertSee('Staff Toko Muara Bungo')
            ->assertDontSee('Staff Admin Kota Jambi');

        $this->assertStringContainsString('"@type":"BreadcrumbList"', (string) $response->getContent());

        $this->get('/loker/wilayah/wilayah-tidak-ada')->assertNotFound();
    }

    public function test_active_job_renders_job_posting_jsonld_with_salary_only_when_disclosed(): void
    {
        $withSalary = Job::factory()->published()->withSalary(3000000, 4000000)->create([
            'slug' => 'loker-jsonld-gaji',
        ]);

        $withoutSalary = Job::factory()->published()->withoutSalary()->create([
            'slug' => 'loker-jsonld-tanpa-gaji',
            'salary_min' => 5000000,
        ]);

        $htmlWith = (string) $this->get('/loker/'.$withSalary->slug)->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"JobPosting"', $htmlWith);
        $this->assertStringContainsString('"baseSalary"', $htmlWith);
        $this->assertStringContainsString('"minValue":3000000', $htmlWith);

        $htmlWithout = (string) $this->get('/loker/'.$withoutSalary->slug)->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"JobPosting"', $htmlWithout);
        $this->assertStringNotContainsString('"baseSalary"', $htmlWithout);
    }

    public function test_expired_job_omits_job_posting_jsonld(): void
    {
        $expired = Job::factory()->expired()->create(['slug' => 'loker-expired-seo']);

        $html = (string) $this->get('/loker/'.$expired->slug)->assertOk()->getContent();

        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
        $this->assertStringNotContainsString('"@type":"JobPosting"', $html);
    }

    public function test_sitemap_returns_valid_xml_containing_only_active_jobs(): void
    {
        District::factory()->create([
            'name' => 'Pasar Muara Bungo',
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $category = JobCategory::factory()->create(['slug' => 'admin']);
        $activeJob = Job::factory()->published()->create(['slug' => 'loker-aktif-sitemap', 'category_id' => $category->id]);
        $expiredJob = Job::factory()->expired()->create(['slug' => 'loker-expired-sitemap', 'category_id' => $category->id]);
        $pendingJob = Job::factory()->pendingReview()->create(['slug' => 'loker-pending-sitemap', 'category_id' => $category->id]);

        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xmlString = (string) $response->getContent();
        $parsed = @simplexml_load_string($xmlString);
        $this->assertNotFalse($parsed);

        $this->assertStringContainsString($activeJob->slug, $xmlString);
        $this->assertStringContainsString('/loker/kategori/admin', $xmlString);
        $this->assertStringContainsString('/loker/wilayah/kota-jambi', $xmlString);
        $this->assertStringContainsString('/loker/wilayah/kabupaten-bungo', $xmlString);
        $this->assertStringNotContainsString($expiredJob->slug, $xmlString);
        $this->assertStringNotContainsString($pendingJob->slug, $xmlString);
    }

    public function test_robots_txt_disallows_sensitive_paths_and_lists_sitemap(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertOk();
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));

        $body = (string) $response->getContent();
        $this->assertStringContainsString('Disallow: /admin', $body);
        $this->assertStringContainsString('Disallow: /tracking/', $body);
        $this->assertStringContainsString('Disallow: /cek-cv/status/', $body);
        $this->assertStringContainsString('Disallow: /webhooks/', $body);
        $this->assertStringContainsString('Sitemap:', $body);
        $this->assertStringContainsString('/sitemap.xml', $body);
    }
}
