<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if doesn't exist
        $adminUser = User::where('email', 'admin@skerisip.com')->first();
        
        if (!$adminUser) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@skerisip.com',
                'password' => Hash::make('admin123'),
                'status' => 'admin',
                'email_verified_at' => now(),
            ]);
            
            echo "Admin user created successfully!\n";
            echo "Email: admin@skerisip.com\n";
            echo "Password: admin123\n";
        } else {
            echo "Admin user already exists!\n";
        }

        // Create sample penyedia jasa users
        $penyediaUsers = [
            [
                'name' => 'Bengkel Motor Jaya',
                'email' => 'bengkel@example.com',
                'password' => Hash::make('password123'),
                'status' => 'penyedia_jasa',
                'phone' => '081234567890',
            ],
            [
                'name' => 'Service AC Professional',
                'email' => 'serviceac@example.com', 
                'password' => Hash::make('password123'),
                'status' => 'penyedia_jasa',
                'phone' => '081234567891',
            ],
            [
                'name' => 'Tukang Ledeng Handal',
                'email' => 'ledeng@example.com',
                'password' => Hash::make('password123'),
                'status' => 'penyedia_jasa', 
                'phone' => '081234567892',
            ]
        ];

        foreach ($penyediaUsers as $userData) {
            $existingUser = User::where('email', $userData['email'])->first();
            if (!$existingUser) {
                User::create($userData);
                echo "Created penyedia jasa: {$userData['name']}\n";
            }
        }

        // Create sample regular users
        $regularUsers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password123'),
                'status' => 'user',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password123'),
                'status' => 'user',
            ]
        ];

        foreach ($regularUsers as $userData) {
            $existingUser = User::where('email', $userData['email'])->first();
            if (!$existingUser) {
                User::create($userData);
                echo "Created regular user: {$userData['name']}\n";
            }
        }
    }
}
