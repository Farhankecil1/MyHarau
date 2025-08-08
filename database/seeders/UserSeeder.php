<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role_id' => 1,
            ],
            [
                'name' => 'Pengelola User',
                'email' => 'pengelola@example.com',
                'password' => Hash::make('password'),
                'role_id' => 2,
            ],
            [
                'name' => 'Polsek User',
                'email' => 'polsek@example.com',
                'password' => Hash::make('password'),
                'role_id' => 3,
            ],
            [
                'name' => 'Puskesmas User',
                'email' => 'puskesmas@example.com',
                'password' => Hash::make('password'),
                'role_id' => 4,
            ],
            [
                'name' => 'Pemadam User',
                'email' => 'pemadam@example.com',
                'password' => Hash::make('password'),
                'role_id' => 5,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
