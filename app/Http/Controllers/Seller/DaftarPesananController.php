<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ModelPayment;
use App\Models\ModelProduk;
use App\Models\User;
use App\Models\ShipmentTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\PesananDikonfirmasi;
use App\Mail\PesananDikirim;

class DaftarPesananController extends Controller 
{
    public function index()
    {
        $user = Auth::user();
        $pesanan = ModelPayment::with(['product', 'user'])
            ->whereHas('product', function ($query) use ($user) {
                $query->where('id_user', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('seller.daftarPesanan.daftarPesanan', compact('pesanan', 'user'));
    }

    public function updateStatus(Request $request, $id) 
    {
        $validatedData = $request->validate([
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        DB::beginTransaction();
        try {
            $pesanan = ModelPayment::with('user', 'product')->find($id);

            if (!$pesanan) {
                return redirect()->route('seller.daftarPesanan')->with('error', 'Pesanan tidak ditemukan.');
            }

            $oldStatus = $pesanan->status; // Simpan status awal

            // =================== COD Processing ===================
            if ($pesanan->payment_method == 'cod') {
                if ($pesanan->delivery_method == 'kirim_ke_alamat') {
                    // COD tapi dikirim ke alamat
                    if ($pesanan->status == 0) {
                        $pesanan->status = 1;
                        $pesanan->product->product_stock -= $pesanan->quantity;
                        $pesanan->product->sales += $pesanan->quantity;
                        $pesanan->product->save();

                        $message = 'Pesanan COD dikonfirmasi, akan segera dikirim.';
                    } elseif ($pesanan->status == 1) {
                        $pesanan->status = 2;

                        // Simpan koordinat jika tersedia
                        if ($request->filled('lat') && $request->filled('lng')) {
                            if ($pesanan->user) {
                                $pesanan->user->latitude = $request->lat;
                                $pesanan->user->longitude = $request->lng;
                                $pesanan->user->save();
                            }

                      
                        }

                        $message = 'Pesanan COD sedang dikirim ke pembeli.';
                    } elseif ($pesanan->status == 2) {
                        $pesanan->status = 3;
                        $message = 'Pesanan COD telah selesai.';
                    } else {
                        $message = 'Status pesanan tidak valid untuk update.';
                    }

                    $pesanan->save();

                    // Kirim email jika status berubah
                    if ($oldStatus == 0 && $pesanan->status == 1) {
                        Mail::to($pesanan->user->email)->send(new PesananDikonfirmasi($pesanan));
                    } elseif ($oldStatus == 1 && $pesanan->status == 2) {
                        Mail::to($pesanan->user->email)->send(new PesananDikirim($pesanan));
                    }

                    DB::commit();
                    return redirect()->route('seller.daftarPesanan')->with('success', $message);
                } else {
                    // COD ambil di tempat → langsung selesai
                    $pesanan->status = 3;
                    $pesanan->product->product_stock -= $pesanan->quantity;
                    $pesanan->product->sales += $pesanan->quantity;
                    $pesanan->product->save();
                    $pesanan->save();

                    DB::commit();
                    return redirect()->route('seller.daftarPesanan')->with('success', 'Pesanan COD berhasil dikonfirmasi dan selesai.');
                }
            }

            // =================== Non-COD Processing ===================
            if ($pesanan->status == 0) {
                $pesanan->status = 1;
                $pesanan->product->product_stock -= $pesanan->quantity;
                $pesanan->product->sales += $pesanan->quantity;
                $pesanan->product->save();

                $message = 'Pembayaran berhasil dikonfirmasi.';
            } elseif ($pesanan->status == 1) {
                $pesanan->status = 2;

                if ($request->filled('lat') && $request->filled('lng')) {
                    if ($pesanan->user) {
                        $pesanan->user->latitude = $request->lat;
                        $pesanan->user->longitude = $request->lng;
                        $pesanan->user->save();
                    }

                    // Jika ingin tracking:
                    // ShipmentTracking::create([...]);
                }

                $message = 'Pesanan sedang dikirim ke pembeli.';
            } elseif ($pesanan->status == 2) {
                $pesanan->status = 3;
                $message = 'Pesanan telah selesai.';
            }

            $pesanan->save();

            // Kirim email jika status berubah
            if ($oldStatus == 0 && $pesanan->status == 1) {
                Mail::to($pesanan->user->email)->send(new PesananDikonfirmasi($pesanan));
            } elseif ($oldStatus == 1 && $pesanan->status == 2) {
                Mail::to($pesanan->user->email)->send(new PesananDikirim($pesanan));
            }

            DB::commit();
            return redirect()->route('seller.daftarPesanan')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('seller.daftarPesanan')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function markAsCompleted($id)
    {
        DB::beginTransaction();
        try {
            $pesanan = ModelPayment::find($id);

            if (!$pesanan) {
                return redirect()->route('seller.daftarPesanan')->with('error', 'Pesanan tidak ditemukan.');
            }

            $pesanan->status = 3;
            $pesanan->save();

            DB::commit();
            return redirect()->route('seller.daftarPesanan')->with('success', 'Pesanan berhasil ditandai selesai.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('seller.daftarPesanan')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detailPengiriman($id)
    {
        $pesanan = ModelPayment::with(['product', 'user'])->find($id);

        if (!$pesanan) {
            return redirect()->route('seller.daftarPesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('seller.daftarPesanan.detailPengiriman', compact('pesanan'));
    }
}
