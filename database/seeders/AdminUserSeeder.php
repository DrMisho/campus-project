<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@eduverity.in'],
            [
                'name' => 'EduVerity Admin',
                'phone' => '+91 9800000001',
                'password' => Hash::make('Password@123'),
                'is_active' => true,
                'access_tier' => 'premium',
                'email_verified_at' => now(),
            ],
        );

        $admin->syncRoles(['admin']);
    }
}
