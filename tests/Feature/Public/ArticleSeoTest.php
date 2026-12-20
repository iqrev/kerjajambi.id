<?php

namespace Tests\Feature\Public;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\District;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_article_renders_jsonld_internal_links_and_appears_in_sitemap_while_draft_404s(): void
    {
        District::factory()->create([
            'name' => 'Telanaipura',
            'slug' => 'telanaipura',
            'city' => 'Kota Jambi',
            'city_slug' => 'kota-jambi',
        ]);

        $published = Article::query()->create([
            'title' => 'Panduan Kartu Kuning AK1 Jambi',
            'slug' => 'panduan-kartu-kuning-ak1-jambi',
            'category' => ArticleCategory::InfoJambi,
            'excerpt' => 'Syarat dokumen AK1 di Provinsi Jambi.',
            'content' => 'Langkah lengkap membuat kartu kuning di Dinas Tenaga Kerja Jambi.',
            'status' => ArticleStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $draft = Article::query()->create([
            'title' => 'Artikel Draf Rahasia',
            'slug' => 'artikel-draf-rahasia',
            'category' => ArticleCategory::TipsKarier,
            'content' => 'Belum siap tayang.',
            'status' => ArticleStatus::Draft,
        ]);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Panduan Kartu Kuning AK1 Jambi')
            ->assertDontSee('Artikel Draf Rahasia');

        $html = (string) $this->get('/artikel/'.$published->slug)
            ->assertOk()
            ->assertSee('Panduan Kartu Kuning AK1 Jambi')
            ->assertSee('/loker/wilayah/kota-jambi', false)
            ->getContent();

        $this->assertStringContainsString('"@type":"Article"', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);

        $this->get('/artikel/'.$draft->slug)->assertNotFound();

        $sitemap = (string) $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/artikel/panduan-kartu-kuning-ak1-jambi', $sitemap);
        $this->assertStringNotContainsString('/artikel/artikel-draf-rahasia', $sitemap);

        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();
        $this->actingAs($admin)->get('/admin/articles')->assertOk();
        $this->actingAs($moderator)->get('/admin/articles')->assertForbidden();
    }
}
