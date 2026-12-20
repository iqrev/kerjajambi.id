<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'ai_enabled', 'value' => '0', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'cv_enabled', 'value' => '0', 'group' => 'features', 'type' => 'boolean'],
            ['key' => 'cv_price', 'value' => (string) config('kerjajambi.cv.price', 15000), 'group' => 'pricing', 'type' => 'integer'],
            ['key' => 'cv_download_expiry', 'value' => (string) config('kerjajambi.cv.download_expiry_hours', 24), 'group' => 'pricing', 'type' => 'integer'],
            ['key' => 'seo_site_title', 'value' => 'KerjaJambi | Lowongan Kerja Provinsi Jambi Terbaru & Terpercaya', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'seo_meta_description', 'value' => 'Temukan informasi lowongan kerja Kota Jambi dan 11 Kabupaten/Kota di Provinsi Jambi yang terstruktur, terkurasi, serta langsung terhubung ke kontak resmi perusahaan.', 'group' => 'seo', 'type' => 'string'],
            ['key' => 'contact_email', 'value' => 'halo@kerjajambi.com', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'contact_whatsapp', 'value' => '6281270001234', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'contact_address', 'value' => 'Kota Jambi, Provinsi Jambi', 'group' => 'contact', 'type' => 'string'],
            ['key' => 'ecosystem_websitejambi_url', 'value' => config('kerjajambi.ecosystem.websitejambi_url'), 'group' => 'ecosystem', 'type' => 'string'],
            ['key' => 'ecosystem_websitejambi_whatsapp', 'value' => '', 'group' => 'ecosystem', 'type' => 'string'],
            ['key' => 'ecosystem_promo_enabled', 'value' => '1', 'group' => 'ecosystem', 'type' => 'boolean'],
            ['key' => 'ecosystem_amerta_url', 'value' => config('kerjajambi.ecosystem.amerta_url'), 'group' => 'ecosystem', 'type' => 'string'],
            ['key' => 'ecosystem_manokos_url', 'value' => config('kerjajambi.ecosystem.manokos_url'), 'group' => 'ecosystem', 'type' => 'string'],
        ];

        foreach ($settings as $item) {
            Setting::setValue($item['key'], $item['value'], $item['group'], $item['type']);
        }
    }
}
