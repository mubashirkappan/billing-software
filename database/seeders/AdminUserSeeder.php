<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // Check if this email exists
            [
                'name' => 'System Admin',
                'mobile' => 7736844794,
                'password' => Hash::make('password123'), // Default password
                'is_admin' => true,
                // If you added an 'is_admin' column to your migration, add it here:
                // 'is_admin' => true,
            ]
        );

        $this->command->info('Admin user created: admin@example.com / password123');
    }
}
