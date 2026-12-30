<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (AdminUser::count() > 0) {
            return; // Never overwrite an existing admin account or password.
        }
        $password = (string) env('ADMIN_INITIAL_PASSWORD');
        if (strlen($password) < 12) {
            $password = bin2hex(random_bytes(16));
        }
        AdminUser::create([
            'name' => 'Newsbrige Administrator',
            'email' => (string) (env('ADMIN_INITIAL_EMAIL') ?: 'admin@newsbrige.com'),
            'password' => Hash::make($password),
            'status' => 'ACTIVE',
        ]);
        // Credentials are written by the deployment script to a root-only file, never to the repo or logs.
    }
}
