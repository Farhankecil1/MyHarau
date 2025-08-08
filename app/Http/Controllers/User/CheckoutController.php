<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ModelKeranjang;
use App\Models\ModelProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index(Request $request)
    {
        // Debug: Log request data
        Log::info('Checkout index request data:', $request->all());

        // Ambil data user yang sedang login
        $user = Auth::user();

        // Cek apakah ada data produk langsung dari "Beli Sekarang"
        $directCheckout = $request->session()->get('directCheckout');
        $cart = [];

        if ($directCheckout) {
            // Jika ada data direct checkout
            $product = ModelProduk::find($directCheckout['product_id']);
            
            if (!$product) {
                return redirect()->back()->with('error', 'Produk tidak ditemukan.');
            }

            $cart[] = [
                'jumlah' => $directCheckout['jumlah'],
                'produk' => $product,
            ];
            
            // Debug: Log direct checkout data
            Log::info('Direct checkout data:', $directCheckout);
            
            // Reset session directCheckout agar tidak disimpan secara permanen
            $request->session()->forget('directCheckout');
        } else {
            // Jika tidak ada, ambil data keranjang user dari database
            $cart = ModelKeranjang::with('produk')->where('user_id', $user->id)->get()->toArray();
        }

        // Pastikan cart tidak kosong
        if (empty($cart)) {
            return redirect()->route('user.keranjang')->with('error', 'Keranjang belanja kosong.');
        }

        // Pastikan $cart diubah menjadi koleksi sebelum menggunakan map()
        $productData = collect($cart)->map(function ($item) {
            // Handle both array and object structure
            $produk = is_array($item['produk']) ? $item['produk'] : $item['produk']->toArray();
            
            return [
                'id' => $produk['id'] ?? null,
                'image' => $produk['product_img'] ?? null,
                'name' => $produk['product_name'] ?? null,
                'price' => $produk['product_price'] ?? null,
                'quantity' => $item['jumlah'] ?? 0,
            ];
        })->toArray();

        // Debug: Log product data
        Log::info('Product data for checkout:', $productData);

        // Simpan data produk ke session
        $request->session()->put('productData', $productData);

        // Hitung total harga
        $totalPrice = collect($cart)->sum(function ($item) {
            $produk = is_array($item['produk']) ? (object)$item['produk'] : $item['produk'];
            return $item['jumlah'] * $produk->product_price;
        });

        // Biaya tambahan
        $shippingFee = 2000; // Ongkos kirim default
        $adminFee = 2000;    // Biaya admin
        $finalTotal = $totalPrice + $shippingFee + $adminFee;

        // Debug: Log pricing calculation
        Log::info('Pricing calculation:', [
            'totalPrice' => $totalPrice,
            'shippingFee' => $shippingFee,
            'adminFee' => $adminFee,
            'finalTotal' => $finalTotal
        ]);

        // Simpan total belanja ke session
        $request->session()->put('finalTotal', $finalTotal);
        $request->session()->put('baseTotal', $totalPrice);
        $request->session()->put('shippingFee', $shippingFee);
        $request->session()->put('adminFee', $adminFee);

        // Ambil alamat pengiriman user
        $address = $user->address;

        // Kirim data ke view
        return view('user.checkout.checkout', compact('cart', 'totalPrice', 'address', 'shippingFee', 'adminFee', 'finalTotal'));
    }

    public function directCheckout(Request $request) 
    {
        // Debug: Log direct checkout request
        Log::info('Direct checkout request data:', $request->all());

        $request->validate([
            'product_id' => 'required|exists:tb_produk,id', // Sesuaikan dengan nama tabel yang benar
            'quantity' => 'required|integer|min:1',
        ]);

        $product = ModelProduk::find($request->product_id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        // Cek stok produk
        if ($product->product_stock < $request->quantity) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        // Simpan data direct checkout ke session
        $directCheckoutData = [
            'product_id' => $request->product_id,
            'jumlah' => $request->quantity,
        ];

        $request->session()->put('directCheckout', $directCheckoutData);

        // Debug: Log stored direct checkout data
        Log::info('Stored direct checkout data:', $directCheckoutData);

        return redirect()->route('checkout');
    }

    // Method untuk mengupdate delivery method dan recalculate total
    public function updateDeliveryMethod(Request $request)
    {
        $request->validate([
            'delivery_method' => 'required|string|in:kirim_ke_alamat,ambil_di_tempat',
        ]);

        $baseTotal = $request->session()->get('baseTotal', 0);
        $adminFee = $request->session()->get('adminFee', 2000);
        $shippingFee = 0;

        // Hitung ulang total berdasarkan metode pengiriman
        if ($request->delivery_method === 'kirim_ke_alamat') {
            $shippingFee = 2000;
        }

        $finalTotal = $baseTotal + $shippingFee + $adminFee;

        // Update session data
        $request->session()->put('delivery_method', $request->delivery_method);
        $request->session()->put('shippingFee', $shippingFee);
        $request->session()->put('finalTotal', $finalTotal);

        // Debug: Log delivery method update
        Log::info('Delivery method updated:', [
            'delivery_method' => $request->delivery_method,
            'baseTotal' => $baseTotal,
            'shippingFee' => $shippingFee,
            'adminFee' => $adminFee,
            'finalTotal' => $finalTotal
        ]);

        return response()->json([
            'success' => true,
            'shipping_fee' => $shippingFee,
            'final_total' => $finalTotal,
            'message' => 'Metode pengiriman berhasil diupdate.'
        ]);
    }

    // Method untuk clear checkout session
    public function clearCheckoutSession(Request $request)
    {
        $request->session()->forget([
            'directCheckout',
            'productData',
            'finalTotal',
            'baseTotal',
            'shippingFee',
            'adminFee',
            'delivery_method'
        ]);

        Log::info('Checkout session cleared');

        return response()->json(['success' => true]);
    }
}