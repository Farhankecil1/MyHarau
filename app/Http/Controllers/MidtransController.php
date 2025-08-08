<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false; // Ubah ke true saat produksi
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Nonaktifkan SSL verifikasi khusus untuk lokal
        if (app()->environment('local')) {
            Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = false;
        }
    }

    public function createSnapToken(Request $request)
    {
        // Contoh data transaksi
        $transactionDetails = [
            'order_id' => rand(),
            'gross_amount' => 100000, // Total pembayaran
        ];

        $customerDetails = [
            'first_name' => 'Nama',
            'email' => 'email@example.com',
            'phone' => '08123456789',
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
