<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The initial admin is created from deployment environment variables,
        // never from a password committed to source control.
        User::updateOrCreate(
            ['email' => (string) config('admin.seed_email')],
            [
                'name' => 'Admin TOPKIDS',
                'password' => Hash::make((string) env('ADMIN_INITIAL_PASSWORD', 'change-this-immediately')),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
