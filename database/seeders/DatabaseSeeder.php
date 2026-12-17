<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Creates the first super admin from SUPERADMIN_EMAIL / SUPERADMIN_PASSWORD when no admin exists yet. */
    public function run(): void
    {
        $email = config('menumaker.superadmin_email');
        $pw = config('menumaker.superadmin_password');
        if ($email && $pw && !AdminUser::query()->exists()) {
            AdminUser::create(['email' => strtolower($email), 'password' => Hash::make($pw)]);
        }
    }
}
