<?php

namespace Tests\Feature\Public;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaticPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_six_static_pages_return_200_without_em_or_en_dashes(): void
    {
        $routes = [
            '/tentang-kami',
            '/panduan-melamar',
            '/tips-karier',
            '/kebijakan-privasi',
            '/syarat-ketentuan',
            '/faq',
            '/kontak',
            '/post-job',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertOk();

            $content = $response->getContent();
            $this->assertStringNotContainsString('—', (string) $content, "Em dash ditemukan di {$uri}");
            $this->assertStringNotContainsString('–', (string) $content, "En dash ditemukan di {$uri}");
        }
    }

    public function test_privacy_policy_explicitly_covers_24_hour_cv_retention_and_uu_pdp(): void
    {
        $this->get('/kebijakan-privasi')
            ->assertOk()
            ->assertSee('UU PDP')
            ->assertSee('24 jam');
    }
}
