<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'price' => 50000,
                'duration_days' => 30,
                'is_featured' => false,
                'priority_level' => 1,
                'social_promo' => 'Tidak termasuk promosi media sosial',
                'features' => [
                    'Tayang di direktori KerjaJambi selama 30 hari',
                    'Verifikasi dan kurasi tim moderasi',
                    'Kode tracking pengajuan dan invoice PDF',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'price' => 70000,
                'duration_days' => 30,
                'is_featured' => true,
                'priority_level' => 2,
                'social_promo' => 'Opsional sesuai jadwal kurasi',
                'features' => [
                    'Tayang selama 30 hari dengan status Unggulan (Featured)',
                    'Prioritas tampil lebih atas di halaman daftar loker',
                    'Tampil di bagian Lowongan Pilihan beranda',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 150000,
                'duration_days' => 30,
                'is_featured' => true,
                'priority_level' => 3,
                'social_promo' => 'Termasuk promosi kanal media sosial resmi KerjaJambi',
                'features' => [
                    'Tayang selama 30 hari dengan status Unggulan (Featured)',
                    'Prioritas tampil tertinggi di direktori dan kategori',
                    'Promosi ke kanal media sosial KerjaJambi sesuai konfigurasi',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::query()->updateOrCreate(
                ['slug' => $package['slug']],
                $package
            );
        }
    }
}
