<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ModelPayment;
use App\Models\ModelProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    // Daftar kategori produk yang valid (general)
    private $validCategories = [
        'Makanan dan Minuman',
        'Pakaian',
        'Aksesoris',
        'Kerajinan Tangan',
        'Elektronik',
        'Peralatan Rumah Tangga',
        'Produk Pertanian',
        'Tanaman Hias',
        'Produk Kecantikan',
        'Souvenir',
        'Kesehatan',
        'Olahraga',
        'Mainan',
        'Buku dan Alat Tulis',
        'Lainnya'
    ];

    public function create()
    {
        // Pass categories to view if needed for dynamic generation
        $categories = $this->validCategories;
        return view('seller.tambahProduk.tambahProduk', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validate input dengan kategori yang sudah diperbaiki
        $request->validate([
            'product_img' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'product_name' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', $this->validCategories),
            'product_price' => 'required|numeric|min:0',
            'product_stock' => 'required|integer|min:1',
            'product_desc' => 'required|string|max:1000',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'category.in' => 'Kategori yang dipilih tidak valid. Silakan pilih kategori yang tersedia.',
            'product_name.required' => 'Nama produk harus diisi.',
            'product_name.max' => 'Nama produk maksimal 255 karakter.',
            'product_price.required' => 'Harga produk harus diisi.',
            'product_price.numeric' => 'Harga produk harus berupa angka.',
            'product_price.min' => 'Harga produk tidak boleh kurang dari 0.',
            'product_stock.required' => 'Stok produk harus diisi.',
            'product_stock.min' => 'Stok produk minimal 1.',
            'product_desc.required' => 'Deskripsi produk harus diisi.',
            'product_desc.max' => 'Deskripsi produk maksimal 1000 karakter.',
            'latitude.required' => 'Lokasi produk harus ditandai di peta.',
            'longitude.required' => 'Lokasi produk harus ditandai di peta.',
            'latitude.between' => 'Koordinat latitude tidak valid.',
            'longitude.between' => 'Koordinat longitude tidak valid.',
        ]);

        try {
            // Upload image
            if ($request->hasFile('product_img')) {
                $file = $request->file('product_img');
                $fileName = time() . '_' . $file->getClientOriginalName();
                
                // Pastikan folder storage/produk ada
                $uploadPath = public_path('storage/produk');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $file->move($uploadPath, $fileName);
                
                // Save product data to database
                $product = ModelProduk::create([
                    'id_user' => Auth::id(),
                    'product_name' => trim($request->product_name),
                    'category' => $request->category, // Simpan kategori sebagai string ke database
                    'product_price' => (int) str_replace(['.', ','], '', $request->product_price),
                    'product_desc' => trim($request->product_desc),
                    'product_img' => $fileName,
                    'product_stock' => (int) $request->product_stock,
                    'sales' => 0, // Default sales = 0
                    'latitude' => (float) $request->latitude,
                    'longitude' => (float) $request->longitude,
                ]);

                // Log aktivitas (opsional)
                \Log::info('Produk baru ditambahkan', [
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'product_name' => $product->product_name,
                    'category' => $product->category
                ]);

                return redirect()->route('seller.daftarProduk')->with('success', 'Produk berhasil ditambahkan!');
            }
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Error saat menambah produk: ' . $e->getMessage());
            
            return redirect()->route('seller.tambahProduk')
                ->with('error', 'Terjadi kesalahan saat menambah produk. Silakan coba lagi.')
                ->withInput(); // Keep form input
        }

        return redirect()->route('seller.tambahProduk')
            ->with('error', 'Gagal mengupload gambar produk.')
            ->withInput();
    }

    // Method untuk mendapatkan kategori (bisa digunakan untuk API atau AJAX)
    public function getCategories()
    {
        return response()->json([
            'success' => true,
            'categories' => $this->validCategories
        ]);
    }

    public function buyAgain($orderId)
    {
        $payment = ModelPayment::where('user_id', Auth::id())->where('id', $orderId)->first();
        if ($payment) {
            return redirect()->route('user.cart.add', ['products' => $payment->keranjang->pluck('product_id')]);
        }

        return redirect()->route('user.pesanan')->with('error', 'Pesanan tidak ditemukan.');
    }
}