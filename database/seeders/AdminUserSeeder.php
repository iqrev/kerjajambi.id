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
            $email = env('INITIAL_ADMIN_EMAIL');
            $password = env('INITIAL_ADMIN_PASSWORD');

            if (blank($email) || blank($password)) {
                $this->command?->warn('Admin production dilewati. Isi INITIAL_ADMIN_EMAIL dan INITIAL_ADMIN_PASSWORD di environment server untuk membuat akun awal.');

                return;
            }

            User::query()->firstOrCreate(
                ['email' => $email],
                [
                    'name' => env('INITIAL_ADMIN_NAME', 'Admin KerjaJambi'),
                    'password' => Hash::make($password),
                    'role' => UserRole::Admin,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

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
