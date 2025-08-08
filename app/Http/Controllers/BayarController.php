<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Akomodasi;
use App\Models\Pembayaran;
use Midtrans\Snap;
use Midtrans\Config;

class BayarController extends Controller
{
    public function form($id)
    {
        $akomodasi = Akomodasi::findOrFail($id);
        return view('pembayaran.form', compact('akomodasi'));
    }

    public function proses(Request $request, $id)
    {
        $akomodasi = Akomodasi::findOrFail($id);

        // Hitung total
        $durasi = 1;
        if ($akomodasi->tipe == 'Penginapan') {
            $durasi = $request->jumlah_malam;
        } elseif ($akomodasi->tipe == 'Kendaraan') {
            $durasi = $request->jumlah_hari;
        }
        $total = $durasi * $akomodasi->harga;

        // Simpan transaksi
        $pembayaran = Pembayaran::create([
            'akomodasi_id' => $id,
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'jumlah_malam' => $request->jumlah_malam,
            'jumlah_hari' => $request->jumlah_hari,
            'total' => $total,
        ]);

        // Midtrans config
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'TRX-' . $pembayaran->id . '-' . time(),
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $request->nama,
                'email' => $request->email,
                'phone' => $request->telepon,
            ]
        ];

        $snapToken = Snap::getSnapToken($params);
        $pembayaran->update(['snap_token' => $snapToken]);

        return view('pembayaran.bayar', compact('snapToken', 'pembayaran'));
    }
    
    // Tambahan method untuk handle callback/status
    public function sukses(Request $request)
    {
        $orderId = $request->query('order_id');
        $pembayaran = null;
        
        if ($orderId) {
            // Extract ID pembayaran dari order_id (format: TRX-{id}-{timestamp})
            $parts = explode('-', $orderId);
            if (count($parts) > 1) {
                $pembayaranId = $parts[1];
                $pembayaran = Pembayaran::find($pembayaranId);
                
                if ($pembayaran) {
                    // Update status pembayaran
                    $pembayaran->update([
                        'status' => 'sukses',
                        'tanggal_bayar' => now()
                    ]);
                }
            }
        }
        
        return view('pembayaran.sukses', compact('pembayaran'));
    }
    
    public function pending(Request $request)
    {
        $orderId = $request->query('order_id');
        $pembayaran = null;
        
        if ($orderId) {
            // Extract ID pembayaran dari order_id
            $parts = explode('-', $orderId);
            if (count($parts) > 1) {
                $pembayaranId = $parts[1];
                $pembayaran = Pembayaran::find($pembayaranId);
                
                if ($pembayaran) {
                    // Update status pembayaran
                    $pembayaran->update([
                        'status' => 'pending'
                    ]);
                }
            }
        }
        
        return view('pembayaran.pending', compact('pembayaran'));
    }
    
    public function gagal(Request $request)
    {
        $orderId = $request->query('order_id');
        $pembayaran = null;
        
        if ($orderId) {
            // Extract ID pembayaran dari order_id
            $parts = explode('-', $orderId);
            if (count($parts) > 1) {
                $pembayaranId = $parts[1];
                $pembayaran = Pembayaran::find($pembayaranId);
                
                if ($pembayaran) {
                    // Update status pembayaran
                    $pembayaran->update([
                        'status' => 'gagal'
                    ]);
                }
            }
        }
        
        return view('pembayaran.gagal', compact('pembayaran'));
    }
}