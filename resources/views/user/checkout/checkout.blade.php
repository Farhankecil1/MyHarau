@extends('user.user')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h4 class="mb-0 text-dark">
                        <i class="fas fa-shopping-cart me-2"></i>Checkout
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    <!-- Alamat Pengiriman -->
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-primary mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>Alamat Pengiriman
                            </h5>
                            @if ($address)
                                <a href="{{ url('/profileUser') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit me-1"></i>Edit Alamat
                                </a>
                            @else
                                <a href="{{ url('/profileUser') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Tambah Alamat
                                </a>
                            @endif
                        </div>
                        
                        <div class="p-3 bg-light rounded border">
                            @if ($address)
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-home text-muted me-3 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1">Alamat Utama</h6>
                                        <p class="mb-0 text-muted">{{ $address }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-exclamation-triangle text-warning fa-2x mb-3"></i>
                                    <p class="mb-0 text-muted">
                                        Alamat pengiriman belum ditambahkan!<br>
                                        <small>Silakan tambahkan alamat terlebih dahulu untuk melanjutkan checkout.</small>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Daftar Produk di Keranjang -->
                    <div class="mb-5">
                        <h5 class="text-primary mb-4">
                            <i class="fas fa-box me-2"></i>Produk di Keranjang
                        </h5>
                        
                        @if (!empty($cart) && count($cart) > 0)
                            <div class="border rounded overflow-hidden">
                                @foreach ($cart as $index => $item)
                                    <div class="p-3 {{ $index > 0 ? 'border-top' : '' }}">
                                        <div class="row align-items-center">
                                            <div class="col-md-3 col-lg-2">
                                                <<img src="{{ asset('storage/produk/' . $item['produk']['product_img']) }}"
     alt="{{ $item['produk']['product_name'] }}"
     class="img-fluid rounded shadow-sm"
     style="width: 100%; height: 100px; object-fit: cover;" />

                                            </div>
                                            <div class="col-md-9 col-lg-10">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                       <h6 class="mb-2 text-dark">{{ $item['produk']['product_name'] }}</h6>
<div class="d-flex align-items-center text-muted">
    <span class="badge bg-secondary me-2">Qty: {{ $item['jumlah'] }}</span>
    <span class="me-2">×</span>
    <span class="fw-medium">Rp{{ number_format($item['produk']['product_price'], 0, ',', '.') }}</span>


                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 text-md-end">
                                                        <p class="h6 text-primary mb-0">
                                                            Rp{{ number_format($item['jumlah'] * $item['produk']['product_price'], 0, ',', '.') }}

                                                        </p>
                                                        <small class="text-muted">Subtotal</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart text-muted fa-3x mb-3"></i>
                                <h5 class="text-muted">Keranjang Anda Kosong</h5>
                                <p class="text-muted mb-4">Silakan tambahkan produk ke keranjang terlebih dahulu.</p>
                                <a href="{{ url('/') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali Belanja
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Ringkasan Belanja -->
                    @if (!empty($cart) && count($cart) > 0)
                    <div class="mb-4">
                        <h5 class="text-primary mb-4">
                            <i class="fas fa-calculator me-2"></i>Ringkasan Belanja
                        </h5>
                        
                        <div class="bg-light p-4 rounded border">
                            @php
                                $shippingFee = 2000; // Ongkos kirim
                                $adminFee = 2000; // Biaya admin
                                $finalTotal = $totalPrice + $shippingFee + $adminFee;
                            @endphp
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span>Total Harga Barang ({{ count($cart) }} item)</span>
                                            <span class="fw-medium">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span>Ongkos Kirim</span>
                                            <span class="fw-medium">Rp{{ number_format($shippingFee, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span>Biaya Admin</span>
                                            <span class="fw-medium">Rp{{ number_format($adminFee, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    
                                    <hr class="my-3">
                                    
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-0">Total Pembayaran</h5>
                                        <h5 class="text-primary mb-0">Rp{{ number_format($finalTotal, 0, ',', '.') }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Tombol Checkout -->
                    <div class="d-grid gap-2">
                        @if (!empty($cart) && count($cart) > 0 && $address)
                            <a href="{{ route('checkout.payment') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Pilih Metode Pembayaran
                            </a>
                            <small class="text-muted text-center mt-2">
                                <i class="fas fa-shield-alt me-1"></i>Transaksi aman dan terpercaya
                            </small>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="fas fa-exclamation-circle me-2"></i>
                                @if (empty($cart) || count($cart) == 0)
                                    Keranjang Kosong
                                @else
                                    Lengkapi Alamat Pengiriman
                                @endif
                            </button>
                            <small class="text-muted text-center mt-2">
                                @if (empty($cart) || count($cart) == 0)
                                    Tambahkan produk ke keranjang untuk melanjutkan
                                @else
                                    Alamat pengiriman diperlukan untuk melanjutkan checkout
                                @endif
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: box-shadow 0.15s ease-in-out;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.btn {
    transition: all 0.15s ease-in-out;
}

.btn:hover {
    transform: translateY(-1px);
}

.badge {
    font-size: 0.75em;
}

@media (max-width: 768px) {
    .container {
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .card-body {
        padding: 20px 15px;
    }
    
    .col-md-3 {
        margin-bottom: 1rem;
    }
}
</style>
@endsection