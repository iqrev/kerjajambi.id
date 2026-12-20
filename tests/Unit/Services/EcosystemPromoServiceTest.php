<?php

namespace Tests\Unit\Services;

use App\Models\Company;
use App\Models\EmployerOrder;
use App\Models\Package;
use App\Models\Setting;
use App\Services\Promo\EcosystemPromoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcosystemPromoServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_build_website_url_appends_utm_parameters_and_preserves_existing_query(): void
    {
        Setting::setValue('ecosystem_websitejambi_url', 'https://websitejambi.com/layanan?ref=portal', 'ecosystem', 'string');

        $service = app(EcosystemPromoService::class);
        $url = $service->buildWebsiteUrl('employer_success');

        $this->assertStringContainsString('https://websitejambi.com/layanan?', $url);
        $this->assertStringContainsString('ref=portal', $url);
        $this->assertStringContainsString('utm_source=kerjajambi', $url);
        $this->assertStringContainsString('utm_medium=internal_promo', $url);
        $this->assertStringContainsString('utm_campaign=websitejambi_promo', $url);
        $this->assertStringContainsString('utm_content=employer_success', $url);
    }

    public function test_resolve_employer_offer_adapts_to_company_website_and_paid_package(): void
    {
        $service = app(EcosystemPromoService::class);

        $companyWithoutWebsite = new Company(['name' => 'Warung Kopi Jambi', 'website' => null]);
        $paidOrder = new EmployerOrder([
            'invoice_number' => 'INV-KJ-2026-001',
            'total_amount' => 70000,
        ]);
        $paidOrder->setRelation('company', $companyWithoutWebsite);
        $paidOrder->setRelation('package', new Package(['name' => 'Featured']));

        $offerNoWeb = $service->resolveEmployerOffer($paidOrder, 'employer_success');
        $this->assertFalse($offerNoWeb['has_website']);
        $this->assertTrue($offerNoWeb['is_paid_package']);
        $this->assertStringContainsString('Belum Punya Website', $offerNoWeb['title']);
        $this->assertNotNull($offerNoWeb['voucher_note']);
        $this->assertStringContainsString('Rp70.000', $offerNoWeb['voucher_note']);
        $this->assertStringContainsString('INV-KJ-2026-001', $offerNoWeb['voucher_note']);

        $companyWithWebsite = new Company(['name' => 'PT Maju Jambi', 'website' => 'https://majujambi.co.id']);
        $freeOrder = new EmployerOrder([
            'invoice_number' => 'INV-KJ-2026-002',
            'total_amount' => 0,
        ]);
        $freeOrder->setRelation('company', $companyWithWebsite);
        $freeOrder->setRelation('package', new Package(['name' => 'Reguler']));

        $offerWithWeb = $service->resolveEmployerOffer($freeOrder, 'employer_tracking');
        $this->assertTrue($offerWithWeb['has_website']);
        $this->assertFalse($offerWithWeb['is_paid_package']);
        $this->assertStringContainsString('Pembaruan Website', $offerWithWeb['title']);
        $this->assertNull($offerWithWeb['voucher_note']);
    }

    public function test_consultation_whatsapp_url_falls_back_to_contact_whatsapp_and_excludes_pii(): void
    {
        Setting::setValue('contact_whatsapp', '6281270009999', 'contact', 'string');
        Setting::setValue('ecosystem_websitejambi_whatsapp', '', 'ecosystem', 'string');

        $company = new Company(['name' => 'CV Sinar Jambi']);
        $order = new EmployerOrder([
            'invoice_number' => 'INV-KJ-2026-009',
            'total_amount' => 50000,
            'contact_name' => 'Rahasia Pengirim',
            'contact_email' => 'rahasia@example.com',
            'contact_phone' => '081200001111',
        ]);
        $order->setRelation('company', $company);

        $waUrl = app(EcosystemPromoService::class)->buildConsultationWhatsappUrl('employer_tracking', $order);

        $this->assertStringStartsWith('https://wa.me/6281270009999?text=', $waUrl);
        $this->assertStringContainsString('INV-KJ-2026-009', urldecode($waUrl));
        $this->assertStringNotContainsString('Rahasia Pengirim', urldecode($waUrl));
        $this->assertStringNotContainsString('rahasia@example.com', urldecode($waUrl));
        $this->assertStringNotContainsString('081200001111', urldecode($waUrl));
    }
}
