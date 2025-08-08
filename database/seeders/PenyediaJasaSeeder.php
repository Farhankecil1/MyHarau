<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PenyediaJasaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test users with different status
        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'status' => 'admin',
            'role_id' => 1,
            'phone_number' => '081234567890',
            'address' => 'Alamat Admin Test',
        ]);

        User::create([
            'name' => 'User Test',
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
            'status' => 'user',
            'role_id' => 1,
            'phone_number' => '081234567891',
            'address' => 'Alamat User Test',
        ]);

        User::create([
            'name' => 'Penyedia Jasa Test',
            'email' => 'penyedia@test.com',
            'password' => Hash::make('password123'),
            'status' => 'penyedia_jasa',
            'role_id' => 1,
            'phone_number' => '081234567892',
            'address' => 'Alamat Penyedia Jasa Test',
        ]);

        // Update existing users with default status
        User::whereNull('status')->update(['status' => 'user']);
    }
}
