<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@kerjajambi.com'],
            [
                'name' => 'Admin KerjaJambi',
                'password' => Hash::make('AdminKerjaJambi2026!'),
                'role' => UserRole::Admin,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'moderator@kerjajambi.com'],
            [
                'name' => 'Moderator KerjaJambi',
                'password' => Hash::make('ModKerjaJambi2026!'),
                'role' => UserRole::Moderator,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
