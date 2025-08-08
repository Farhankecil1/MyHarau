<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ModelKeranjang;
use App\Models\ModelPayment;
use App\Models\Payment;
use App\Models\Toko;
use App\Models\ModelProduk; // Make sure this is included
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use Midtrans\Config;

class PaymentController extends Controller
{
    public function payment($id)
    {
        $user = Auth::user();
        
        // Ambil data pembayaran terbaru user
        $payment = ModelPayment::where('id', $id)
            ->where('user_id', $user->id)
            ->first();
        
        // Debug: Log the retrieved payment
        Log::info('Retrieved payment details:', $payment ? $payment->toArray() : ['error' => 'Payment not found']);
        
        // Jika tidak ada data pembayaran, arahkan ke halaman metode pembayaran
        if (!$payment) {
            return redirect()->route('user.metodePembayaran')
                ->with('error', 'Anda belum melakukan pembayaran.');
        }
        
        // Ambil data toko untuk mendapatkan no_dana dan qris
        $toko = Toko::first();
        
        return view('user.payment.payment', compact('payment', 'toko'));
    }
    
    public function processOrder(Request $request)
    {
        // Debug: Log all request data
        Log::info('Payment processOrder request data:', $request->all());
        
        try {
            DB::beginTransaction();
            
            // Tambahkan validasi untuk delivery_method
            $validated = $request->validate([
                'payment_method' => 'required|string|in:bank_transfer_bni,bank_transfer_bri,bank_transfer_bca,qris,dana,mastercard,visa,cod',
                'delivery_method' => 'required|string|in:kirim_ke_alamat,ambil_di_tempat',
                'productId' => 'required|exists:tb_produk,id',
                'quantity' => 'required|integer|min:1',
            ]);
            
            // Ambil data user yang sedang login
            $user = Auth::user();
            
            // Debug: Log delivery method
            Log::info('Selected delivery method: ' . $request->delivery_method);
            
            // Ambil base total dari session (tanpa shipping)
            $baseTotal = $request->session()->get('baseTotal', 0);
            $adminFee = $request->session()->get('adminFee', 2000);
            
            // Hitung total berdasarkan metode pengiriman
            $shippingCost = 0;
            $finalTotal = $baseTotal + $adminFee;
            
            // HANYA tambahkan ongkos kirim jika metode pengiriman adalah "kirim_ke_alamat"
            if ($request->delivery_method === 'kirim_ke_alamat') {
                $shippingCost = 2000;
                $finalTotal += $shippingCost;
                Log::info('Added shipping cost. Shipping: ' . $shippingCost . ', New total: ' . $finalTotal);
            } else {
                Log::info('No shipping cost added for pickup method. Total: ' . $finalTotal);
            }
            
            // Set status awal berdasarkan metode pembayaran
            $paymentStatus = 'Pending';
            
            // Debug: Log payment calculation
            Log::info('Payment calculation breakdown:', [
                'baseTotal' => $baseTotal,
                'adminFee' => $adminFee,
                'shippingCost' => $shippingCost,
                'finalTotal' => $finalTotal,
                'delivery_method' => $request->delivery_method
            ]);
            
            // Debug: Log payment data before saving
            $paymentData = [
                'user_id' => $user->id,
                'productId' => $request->input('productId'),
                'quantity' => $request->input('quantity'),
                'payment_method' => $request->payment_method,
                'delivery_method' => $request->delivery_method,
                'payment_status' => $paymentStatus,
                'payment_date' => now(),
                'total_paid' => $finalTotal,
                'shipping_cost' => $shippingCost, // Tambahkan field untuk tracking ongkir
                'admin_fee' => $adminFee, // Tambahkan field untuk tracking admin fee
            ];
            Log::info('Payment data to be saved:', $paymentData);
            
            // Simpan data pembayaran ke database
            $payment = ModelPayment::create($paymentData);
            
            // Debug: Log saved payment data
            Log::info('Saved payment data:', $payment->toArray());
            
            // Update session dengan nilai yang benar
            $request->session()->put('finalTotal', $finalTotal);
            $request->session()->put('shippingFee', $shippingCost);
            
            DB::commit();
            
            return redirect()->route('user.payment.payment', ['id' => $payment->id])
                ->with('success', $request->payment_method === 'cod' ? 
                    'Pesanan COD berhasil dibuat. Silakan melakukan pembayaran saat pengambilan.' : 
                    'Pembayaran berhasil diajukan.');
                    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in processOrder: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage());
        }
    }
    
    public function updatePaymentStatus($paymentId, Request $request)
    {
        // Validasi input (pastikan status pembayaran hanya bisa 'Berhasil')
        $request->validate([
            'payment_status' => 'required|in:Berhasil',
        ]);
        
        // Cari pembayaran berdasarkan ID
        $payment = ModelPayment::findOrFail($paymentId);
        
        // Periksa apakah pembayaran milik user yang sedang login
        if ($payment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        // Perbarui status pembayaran di database
        $payment->payment_status = $request->payment_status;
        $payment->save();
        
        // Log status update
        Log::info('Payment status updated:', [
            'payment_id' => $paymentId,
            'new_status' => $request->payment_status,
            'user_id' => Auth::id()
        ]);
        
        // Kembalikan respons sukses
        return response()->json(['message' => 'Status pembayaran berhasil diperbarui']);
    }
    
    public function processCodPayment(Request $request)
    {
        // Debug: Log all request data
        Log::info('COD Payment request data:', $request->all());
        
        try {
            DB::beginTransaction();
            
            // Validate request data including delivery method
            $validatedData = $request->validate([
                'product_id' => 'required|exists:tb_produk,id',
                'quantity' => 'required|integer|min:1',
                'payment_method' => 'required|string|in:cod',
                'delivery_method' => 'required|string|in:kirim_ke_alamat,ambil_di_tempat',
            ]);
            
            // Get product details
            $product = ModelProduk::findOrFail($validatedData['product_id']);
            
            // Calculate total amount
            $baseAmount = $product->product_price * $validatedData['quantity'];
            $adminFee = 2000;
            $shippingCost = 0;
            
            // Add shipping cost ONLY if delivery method is kirim_ke_alamat
            if ($validatedData['delivery_method'] === 'kirim_ke_alamat') {
                $shippingCost = 2000;
                Log::info('Added shipping cost for COD delivery. Shipping: ' . $shippingCost);
            } else {
                Log::info('No shipping cost for COD pickup');
            }
            
            $totalAmount = $baseAmount + $adminFee + $shippingCost;
            
            Log::info('COD Payment calculation:', [
                'baseAmount' => $baseAmount,
                'adminFee' => $adminFee,
                'shippingCost' => $shippingCost,
                'totalAmount' => $totalAmount,
                'delivery_method' => $validatedData['delivery_method']
            ]);
            
            // Create payment record
            $paymentData = [
                'user_id' => auth()->id(),
                'productId' => $product->id,
                'quantity' => $validatedData['quantity'],
                'payment_method' => 'cod',
                'delivery_method' => $validatedData['delivery_method'],
                'total_paid' => $totalAmount,
                'payment_status' => 'Pending',
                'payment_date' => now(),
                'shipping_cost' => $shippingCost,
                'admin_fee' => $adminFee,
            ];
            
            $payment = ModelPayment::create($paymentData);
            
            // Debug: Log saved payment data
            Log::info('Saved COD payment data:', $payment->toArray());
            
            DB::commit();
            
            // Redirect to payment page
            return redirect()->route('user.payment.payment', $payment->id)
                ->with('success', 'Pesanan COD berhasil dibuat. Silakan melakukan pembayaran saat pengambilan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in processCodPayment: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran COD: ' . $e->getMessage());
        }
    }

    public function processPayment(Request $request)
    {
        // Debug: Log all request data
        Log::info('General Payment request data:', $request->all());
        
        try {
            DB::beginTransaction();
            
            // Validate request data including delivery method
            $validatedData = $request->validate([
                'product_id' => 'required|exists:tb_produk,id',
                'quantity' => 'required|integer|min:1',
                'payment_method' => 'required|string',
                'delivery_method' => 'required|string|in:kirim_ke_alamat,ambil_di_tempat',
            ]);
            
            // Get product details
            $product = ModelProduk::findOrFail($validatedData['product_id']);
            
            // Calculate total amount
            $baseAmount = $product->product_price * $validatedData['quantity'];
            $adminFee = 2000;
            $shippingCost = 0;
            
            // Add shipping cost ONLY if delivery method is kirim_ke_alamat
            if ($validatedData['delivery_method'] === 'kirim_ke_alamat') {
                $shippingCost = 2000;
                Log::info('Added shipping cost for general payment delivery. Shipping: ' . $shippingCost);
            } else {
                Log::info('No shipping cost for general payment pickup');
            }
            
            $totalAmount = $baseAmount + $adminFee + $shippingCost;
            
            Log::info('General Payment calculation:', [
                'baseAmount' => $baseAmount,
                'adminFee' => $adminFee,
                'shippingCost' => $shippingCost,
                'totalAmount' => $totalAmount,
                'delivery_method' => $validatedData['delivery_method']
            ]);
            
            // Create payment record
            $paymentData = [
                'user_id' => auth()->id(),
                'productId' => $product->id,
                'quantity' => $validatedData['quantity'],
                'payment_method' => $validatedData['payment_method'],
                'delivery_method' => $validatedData['delivery_method'],
                'total_paid' => $totalAmount,
                'payment_status' => $validatedData['payment_method'] === 'cod' ? 'Pending' : 'Pending',
                'payment_date' => now(),
                'shipping_cost' => $shippingCost,
                'admin_fee' => $adminFee,
            ];
            
            $payment = ModelPayment::create($paymentData);
            
            // Debug: Log saved payment data
            Log::info('Saved general payment data:', $payment->toArray());
            
            DB::commit();
            
            // Redirect to payment page
            return redirect()->route('user.payment.payment', $payment->id)
                ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in processPayment: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage());
        }
    }

    // Method baru untuk recalculate total berdasarkan delivery method
    public function recalculateTotal(Request $request)
    {
        $request->validate([
            'delivery_method' => 'required|string|in:kirim_ke_alamat,ambil_di_tempat',
        ]);

        $baseTotal = $request->session()->get('baseTotal', 0);
        $adminFee = $request->session()->get('adminFee', 2000);
        $shippingCost = 0;

        // Hitung ongkir hanya jika kirim ke alamat
        if ($request->delivery_method === 'kirim_ke_alamat') {
            $shippingCost = 2000;
        }

        $finalTotal = $baseTotal + $adminFee + $shippingCost;

        // Update session
        $request->session()->put('shippingFee', $shippingCost);
        $request->session()->put('finalTotal', $finalTotal);
        $request->session()->put('delivery_method', $request->delivery_method);

        Log::info('Total recalculated:', [
            'delivery_method' => $request->delivery_method,
            'baseTotal' => $baseTotal,
            'adminFee' => $adminFee,
            'shippingCost' => $shippingCost,
            'finalTotal' => $finalTotal
        ]);

        return response()->json([
            'success' => true,
            'shipping_cost' => $shippingCost,
            'final_total' => $finalTotal,
            'formatted_total' => 'Rp. ' . number_format($finalTotal, 0, ',', '.'),
            'formatted_shipping' => 'Rp. ' . number_format($shippingCost, 0, ',', '.'),
        ]);
    }
    
}