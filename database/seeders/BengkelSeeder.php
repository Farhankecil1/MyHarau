<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bengkel;

class BengkelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bengkels = [
            [
                'name' => 'Bengkel Prima Motor',
                'address' => 'Jl. Harau No. 23, Harau',
                'phone' => '081234567890',
                'latitude' => '-0.1026',
                'longitude' => '100.6686',
                'rating' => 5,
                'specialization' => 'mesin, transmisi, umum',
                'opening_hours' => '08:00 - 17:00',
                'image' => 'bengkel1.jpg'
            ],
            [
                'name' => 'Bengkel Andalan Utama',
                'address' => 'Jl. Pasar Baru No. 45, Harau',
                'phone' => '082345678901',
                'latitude' => '-0.1046',
                'longitude' => '100.6656',
                'rating' => 4,
                'specialization' => 'kelistrikan, ac, umum',
                'opening_hours' => '08:00 - 18:00',
                'image' => 'bengkel2.jpg'
            ],
            [
                'name' => 'Bengkel Jaya Mobil',
                'address' => 'Jl. Raya Harau No. 78, Harau',
                'phone' => '083456789012',
                'latitude' => '-0.1006',
                'longitude' => '100.6726',
                'rating' => 4,
                'specialization' => 'mesin, pendingin, umum',
                'opening_hours' => '07:30 - 16:30',
                'image' => 'bengkel3.jpg'
            ],
            [
                'name' => 'Bengkel Sejahtera',
                'address' => 'Jl. Bukittinggi-Payakumbuh Km. 5, Harau',
                'phone' => '084567890123',
                'latitude' => '-0.0996',
                'longitude' => '100.6636',
                'rating' => 3,
                'specialization' => 'ban, rem, umum',
                'opening_hours' => '08:00 - 17:00',
                'image' => 'bengkel4.jpg'
            ],
            [
                'name' => 'Bengkel Best Service',
                'address' => 'Jl. Lembah Harau No. 12, Harau',
                'phone' => '085678901234',
                'latitude' => '-0.1036',
                'longitude' => '100.6716',
                'rating' => 5,
                'specialization' => 'transmisi, kelistrikan, umum',
                'opening_hours' => '08:00 - 16:00',
                'image' => 'bengkel5.jpg'
            ],
        ];

        foreach ($bengkels as $bengkel) {
            Bengkel::create($bengkel);
        }
    }
}