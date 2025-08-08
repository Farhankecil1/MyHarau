<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AkomodasiSubmission;
use App\Models\User;

class TestAkomodasiSubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            // Create test submissions
            AkomodasiSubmission::create([
                'user_id' => $user->id,
                'nama' => 'Hotel Test Submission',
                'tipe' => 'Penginapan',
                'deskripsi' => 'Hotel modern dengan fasilitas lengkap untuk test approval system',
                'alamat' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'harga' => 250000,
                'kapasitas' => 4,
                'telepon' => '081234567890',
                'fasilitas' => 'AC, WiFi, TV LED, Kamar Mandi Dalam, Breakfast',
                'foto' => 'akomodasi/test-hotel.jpg',
                'jenis_penginapan' => 'Hotel',
                'kamar_tersedia' => 15,
                'status' => 'pending'
            ]);

            AkomodasiSubmission::create([
                'user_id' => $user->id,
                'nama' => 'Rental Mobil Avanza',
                'tipe' => 'Kendaraan',
                'deskripsi' => 'Mobil Avanza 2020 dalam kondisi prima, cocok untuk keluarga',
                'alamat' => 'Jl. Ahmad Yani No. 456, Bandung',
                'harga' => 300000,
                'kapasitas' => 7,
                'telepon' => '082345678901',
                'fasilitas' => 'AC, Audio System, Full Tank',
                'foto' => 'akomodasi/test-car.jpg',
                'jenis_kendaraan' => 'Mobil',
                'unit_tersedia' => 3,
                'status' => 'pending'
            ]);
        }
    }
}
