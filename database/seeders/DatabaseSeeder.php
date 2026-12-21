<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DistrictSeeder::class,
            JobCategorySeeder::class,
            PackageSeeder::class,
            SettingSeeder::class,
            AdminUserSeeder::class,
            ArticleSeeder::class,
            DemoDataSeeder::class,
            ProductionContentSeeder::class,
        ]);
    }
}
