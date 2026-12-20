<?php

namespace Database\Seeders;

use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $byRegion = [
            'Kota Jambi' => [
                ['name' => 'Alam Barajo', 'slug' => 'alam-barajo'],
                ['name' => 'Danau Sipin', 'slug' => 'danau-sipin'],
                ['name' => 'Danau Teluk', 'slug' => 'danau-teluk'],
                ['name' => 'Jambi Selatan', 'slug' => 'jambi-selatan'],
                ['name' => 'Jambi Timur', 'slug' => 'jambi-timur'],
                ['name' => 'Jelutung', 'slug' => 'jelutung'],
                ['name' => 'Kota Baru', 'slug' => 'kota-baru'],
                ['name' => 'Paal Merah', 'slug' => 'paal-merah'],
                ['name' => 'Pasar Jambi', 'slug' => 'pasar-jambi'],
                ['name' => 'Pelayangan', 'slug' => 'pelayangan'],
                ['name' => 'Telanaipura', 'slug' => 'telanaipura'],
            ],
            'Kota Sungai Penuh' => [
                ['name' => 'Hamparan Rawang'],
                ['name' => 'Koto Baru'],
                ['name' => 'Kumun Debai'],
                ['name' => 'Pesisir Bukit'],
                ['name' => 'Pondok Tinggi'],
                ['name' => 'Sungai Bungkal'],
                ['name' => 'Sungai Penuh'],
                ['name' => 'Tanah Kampung'],
            ],
            'Kabupaten Muaro Jambi' => [
                ['name' => 'Bahar Selatan'],
                ['name' => 'Bahar Utara'],
                ['name' => 'Mendalo / Jambi Luar Kota', 'slug' => 'mendalo-jambi-luar-kota'],
                ['name' => 'Kumpeh'],
                ['name' => 'Kasang / Kumpeh Ulu', 'slug' => 'kasang-kumpeh-ulu'],
                ['name' => 'Maro Sebo'],
                ['name' => 'Mestong', 'slug' => 'mestong'],
                ['name' => 'Sekernan'],
                ['name' => 'Sungai Bahar'],
                ['name' => 'Sungai Gelam', 'slug' => 'sungai-gelam'],
                ['name' => 'Taman Rajo'],
            ],
            'Kabupaten Batanghari' => [
                ['name' => 'Bajubang'],
                ['name' => 'Batin XXIV'],
                ['name' => 'Maro Sebo Ilir'],
                ['name' => 'Maro Sebo Ulu'],
                ['name' => 'Mersam'],
                ['name' => 'Muara Bulian'],
                ['name' => 'Muara Tembesi'],
                ['name' => 'Pemayung'],
            ],
            'Kabupaten Tanjung Jabung Barat' => [
                ['name' => 'Batang Asam'],
                ['name' => 'Betara'],
                ['name' => 'Bram Itam'],
                ['name' => 'Kuala Betara'],
                ['name' => 'Merlung'],
                ['name' => 'Muara Papalik'],
                ['name' => 'Pengabuan'],
                ['name' => 'Renah Mendaluh'],
                ['name' => 'Seberang Kota'],
                ['name' => 'Senyerang'],
                ['name' => 'Tebing Tinggi'],
                ['name' => 'Tungkal Ilir (Kuala Tungkal)', 'slug' => 'tungkal-ilir'],
                ['name' => 'Tungkal Ulu'],
            ],
            'Kabupaten Tanjung Jabung Timur' => [
                ['name' => 'Berbak'],
                ['name' => 'Dendang'],
                ['name' => 'Geragai'],
                ['name' => 'Kuala Jambi'],
                ['name' => 'Mendahara'],
                ['name' => 'Mendahara Ulu'],
                ['name' => 'Muara Sabak Barat'],
                ['name' => 'Muara Sabak Timur'],
                ['name' => 'Nipah Panjang'],
                ['name' => 'Rantau Rasau'],
                ['name' => 'Sadu'],
            ],
            'Kabupaten Bungo' => [
                ['name' => 'Bathin II Babeko'],
                ['name' => 'Bathin II Pelayang'],
                ['name' => 'Bathin III'],
                ['name' => 'Bathin III Ulu'],
                ['name' => 'Bungo Dani'],
                ['name' => 'Jujuhan'],
                ['name' => 'Jujuhan Ilir'],
                ['name' => 'Limbur Lubuk Mengkuang'],
                ['name' => 'Muko-Muko Bathin VII'],
                ['name' => 'Pasar Muara Bungo'],
                ['name' => 'Pelepat'],
                ['name' => 'Pelepat Ilir'],
                ['name' => 'Rantau Pandan'],
                ['name' => 'Rimbo Tengah'],
                ['name' => 'Tanah Sepenggal'],
                ['name' => 'Tanah Sepenggal Lintas'],
                ['name' => 'Tanah Tumbuh'],
            ],
            'Kabupaten Tebo' => [
                ['name' => 'Muara Tabir'],
                ['name' => 'Rimbo Bujang'],
                ['name' => 'Rimbo Ilir'],
                ['name' => 'Rimbo Ulu'],
                ['name' => 'Serai Serumpun'],
                ['name' => 'Sumay'],
                ['name' => 'Tebo Ilir'],
                ['name' => 'Tebo Tengah (Muara Tebo)', 'slug' => 'tebo-tengah'],
                ['name' => 'Tebo Ulu'],
                ['name' => 'Tengah Ilir'],
                ['name' => 'VII Koto'],
                ['name' => 'VII Koto Ilir'],
            ],
            'Kabupaten Sarolangun' => [
                ['name' => 'Air Hitam'],
                ['name' => 'Batang Asai'],
                ['name' => 'Bathin VIII'],
                ['name' => 'Cermin Nan Gedang'],
                ['name' => 'Limun'],
                ['name' => 'Mandiangin'],
                ['name' => 'Mandiangin Timur'],
                ['name' => 'Pauh'],
                ['name' => 'Pelawan'],
                ['name' => 'Sarolangun'],
                ['name' => 'Singkut'],
            ],
            'Kabupaten Merangin' => [
                ['name' => 'Bangko'],
                ['name' => 'Bangko Barat'],
                ['name' => 'Batang Masumai'],
                ['name' => 'Jangkat'],
                ['name' => 'Jangkat Timur'],
                ['name' => 'Lembah Masurai'],
                ['name' => 'Margo Tabir'],
                ['name' => 'Muara Siau'],
                ['name' => 'Nalo Tantan'],
                ['name' => 'Pamenang'],
                ['name' => 'Pamenang Barat'],
                ['name' => 'Pamenang Selatan'],
                ['name' => 'Pangkalan Jambu'],
                ['name' => 'Renah Pamenang'],
                ['name' => 'Renah Pembarap'],
                ['name' => 'Sungai Manau'],
                ['name' => 'Tabir'],
                ['name' => 'Tabir Barat'],
                ['name' => 'Tabir Ilir'],
                ['name' => 'Tabir Lintas'],
                ['name' => 'Tabir Selatan'],
                ['name' => 'Tabir Timur'],
                ['name' => 'Tabir Ulu'],
                ['name' => 'Tiang Pumpung'],
            ],
            'Kabupaten Kerinci' => [
                ['name' => 'Air Hangat'],
                ['name' => 'Air Hangat Barat'],
                ['name' => 'Air Hangat Timur'],
                ['name' => 'Batang Merangin'],
                ['name' => 'Bukit Kerman'],
                ['name' => 'Danau Kerinci'],
                ['name' => 'Danau Kerinci Barat'],
                ['name' => 'Depati Tujuh'],
                ['name' => 'Gunung Kerinci'],
                ['name' => 'Gunung Raya'],
                ['name' => 'Gunung Tujuh'],
                ['name' => 'Kayu Aro'],
                ['name' => 'Kayu Aro Barat'],
                ['name' => 'Keliling Danau'],
                ['name' => 'Sitinjau Laut'],
                ['name' => 'Siulak'],
                ['name' => 'Siulak Mukai'],
                ['name' => 'Tanah Cogok'],
            ],
        ];

        foreach ($byRegion as $city => $districts) {
            $citySlug = Str::slug($city);

            foreach ($districts as $district) {
                $slug = $district['slug'] ?? Str::slug($district['name']);

                District::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $district['name'],
                        'city' => $city,
                        'city_slug' => $citySlug,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
