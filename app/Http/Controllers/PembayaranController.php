<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;

class PembayaranController extends Controller
{
    public function __construct()
    {
        // Set Midtrans config
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false; // Ubah ke true jika production
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function proses(Request $request)
    {
        $order_id = uniqid('ORDER-');

        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => (int)$request->harga,
            ],
            'item_details' => [[
                'id' => $request->id,
                'price' => (int)$request->harga,
                'quantity' => 1,
                'name' => $request->nama,
            ]],
            'customer_details' => [
                'first_name' => 'User',
                'email' => 'user@example.com', // Ganti dengan data user kalau tersedia
            ],
        ];
 

        $snapToken = Snap::getSnapToken($params);

        return view('pembayaran.checkout', [
            'snapToken' => $snapToken,
            'order_id' => $order_id,
        ]);
    }
}
