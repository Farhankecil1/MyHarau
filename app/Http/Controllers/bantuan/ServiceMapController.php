<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceMapController extends Controller
{
    public function index()
    {
        // Service locations data
        // You would typically fetch this from a database
        $serviceLocations = [
            [
                'type' => 'bengkel',
                'name' => 'Bengkel Abadi Motor',
                'address' => 'Jl. Raya Harau No. 45',
                'phone' => '081234567890',
                'lat' => -0.102694, 
                'lng' => 100.666461
            ],
            [
                'type' => 'bengkel',
                'name' => 'Bengkel Sinar Jaya',
                'address' => 'Jl. Lembah Harau Km. 3',
                'phone' => '082345678901',
                'lat' => -0.111804, 
                'lng' => 100.671738
            ],
            [
                'type' => 'puskesmas',
                'name' => 'Puskesmas Harau',
                'address' => 'Jl. Raya Payakumbuh - Harau',
                'phone' => '0752123456',
                'lat' => -0.115278, 
                'lng' => 100.659722
            ],
            [
                'type' => 'spbu',
                'name' => 'SPBU Pertamina 14.257.701',
                'address' => 'Jl. Raya Bukittinggi - Payakumbuh',
                'phone' => '0752987654',
                'lat' => -0.092526, 
                'lng' => 100.654892
            ],
            [
                'type' => 'minimarket',
                'name' => 'Indomaret Harau',
                'address' => 'Jl. Raya Harau No. 12',
                'phone' => '0752456789',
                'lat' => -0.108435, 
                'lng' => 100.663217
            ],
            [
                'type' => 'atm',
                'name' => 'ATM BNI',
                'address' => 'Kompleks Pasar Harau',
                'phone' => '-',
                'lat' => -0.103764, 
                'lng' => 100.662355
            ],
            [
                'type' => 'restoran',
                'name' => 'Rumah Makan Padang Sederhana',
                'address' => 'Jl. Lembah Harau No. 23',
                'phone' => '085678901234',
                'lat' => -0.105639, 
                'lng' => 100.668123
            ]
        ];

        // Data service categories for filtering
        $serviceCategories = [
            'bengkel' => 'Bengkel',
            'puskesmas' => 'Puskesmas/Klinik',
            'spbu' => 'SPBU',
            'minimarket' => 'Minimarket',
            'atm' => 'ATM',
            'restoran' => 'Restoran',
        ];

        return view('bantuan.peta-layanan', compact('serviceLocations', 'serviceCategories'));
    }
}