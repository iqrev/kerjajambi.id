<?php

namespace App\Services\Promo;

use App\Models\EmployerOrder;
use App\Models\Setting;

class EcosystemPromoService
{
    public function isEnabled(): bool
    {
        return filter_var(
            Setting::getValue('ecosystem_promo_enabled', true),
            FILTER_VALIDATE_BOOLEAN
        );
    }

    public function baseWebsiteUrl(): string
    {
        $url = trim((string) Setting::getValue(
            'ecosystem_websitejambi_url',
            config('kerjajambi.ecosystem.websitejambi_url', 'https://websitejambi.com')
        ));

        return $url !== '' ? $url : 'https://websitejambi.com';
    }

    public function buildWebsiteUrl(string $placement, string $campaign = 'websitejambi_promo'): string
    {
        return $this->appendUtmParams($this->baseWebsiteUrl(), $placement, $campaign);
    }

    public function appendUtmParams(string $url, string $placement, string $campaign = 'websitejambi_promo'): string
    {
        $parsed = parse_url($url);
        if (! is_array($parsed) || empty($parsed['host'])) {
            return $url;
        }

        $query = [];
        if (! empty($parsed['query'])) {
            parse_str($parsed['query'], $query);
        }

        $query = array_merge($query, [
            'utm_source' => 'kerjajambi',
            'utm_medium' => 'internal_promo',
            'utm_campaign' => $campaign,
            'utm_content' => $placement,
        ]);

        $scheme = $parsed['scheme'] ?? 'https';
        $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';
        $path = $parsed['path'] ?? '';
        $fragment = isset($parsed['fragment']) ? '#'.$parsed['fragment'] : '';

        return "{$scheme}://{$parsed['host']}{$port}{$path}?".http_build_query($query).$fragment;
    }

    public function buildConsultationWhatsappUrl(string $placement, ?EmployerOrder $order = null): string
    {
        $customWa = trim((string) Setting::getValue('ecosystem_websitejambi_whatsapp', ''));
        $rawWa = $customWa !== ''
            ? $customWa
            : (string) Setting::getValue('contact_whatsapp', '6281270001234');

        $digits = preg_replace('/[^0-9]/', '', $rawWa) ?: '6281270001234';

        if ($order !== null) {
            $order->loadMissing('company');
            $companyName = $order->company?->name ?? 'perusahaan kami';

            if ((int) $order->total_amount > 0) {
                $message = "Halo tim WebsiteJambi, saya dari {$companyName} (Ref: {$order->invoice_number}, sumber: {$placement}). Saya ingin konsultasi pembuatan website dengan potongan biaya pasang loker KerjaJambi.";
            } else {
                $message = "Halo tim WebsiteJambi, saya dari {$companyName} (sumber: {$placement}). Saya ingin konsultasi pembuatan website perusahaan.";
            }
        } else {
            $message = "Halo tim WebsiteJambi, saya melihat layanan di KerjaJambi ({$placement}) dan ingin konsultasi pembuatan website.";
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }

    /**
     * @return array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     voucher_note: ?string,
     *     has_website: bool,
     *     is_paid_package: bool,
     *     website_url: string,
     *     whatsapp_url: string
     * }
     */
    public function resolveEmployerOffer(EmployerOrder $order, string $placement): array
    {
        $order->loadMissing(['company', 'package']);

        $hasWebsite = filled($order->company?->website);
        $amount = (int) $order->total_amount;
        $isPaidPackage = $amount > 0;

        $title = $hasWebsite
            ? 'Butuh Pembaruan Website atau Sistem Usaha?'
            : 'Perusahaan Belum Punya Website Resmi?';

        $description = $hasWebsite
            ? 'Tingkatkan tampilan website resmi atau bangun sistem operasional seperti kasir, absensi, dan HR custom bersama PT Swarnatech Solutions Indonesia.'
            : 'Buat website profil perusahaan dan halaman karir resmi agar kandidat di Jambi lebih yakin saat melamar kerja.';

        $voucherNote = $isPaidPackage
            ? 'Bonus klien KerjaJambi: biaya pasang loker Rp'.number_format($amount, 0, ',', '.')." pada invoice {$order->invoice_number} bisa dipakai sebagai potongan pembuatan website."
            : null;

        return [
            'badge' => 'Layanan WebsiteJambi',
            'title' => $title,
            'description' => $description,
            'voucher_note' => $voucherNote,
            'has_website' => $hasWebsite,
            'is_paid_package' => $isPaidPackage,
            'website_url' => $this->buildWebsiteUrl($placement),
            'whatsapp_url' => $this->buildConsultationWhatsappUrl($placement, $order),
        ];
    }

    /**
     * @return array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     voucher_note: ?string,
     *     has_website: bool,
     *     is_paid_package: bool,
     *     website_url: string,
     *     whatsapp_url: string
     * }
     */
    public function buildDefaultOffer(string $placement): array
    {
        return [
            'badge' => 'Layanan WebsiteJambi',
            'title' => 'WebsiteJambi',
            'description' => 'Butuh website resmi perusahaan atau sistem usaha di Jambi agar pelamar dan pelanggan lebih percaya?',
            'voucher_note' => 'Biaya pasang loker berbayar di KerjaJambi dapat dipakai sebagai potongan harga pembuatan website.',
            'has_website' => false,
            'is_paid_package' => false,
            'website_url' => $this->buildWebsiteUrl($placement),
            'whatsapp_url' => $this->buildConsultationWhatsappUrl($placement),
        ];
    }
}
