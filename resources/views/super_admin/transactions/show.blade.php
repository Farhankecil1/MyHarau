@extends('super_admin.layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi #' . $transaction->invoice_number)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Transaksi</h6>
                <div>
                    <a href="{{ route('super_admin.transactions.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button class="btn btn-sm btn-primary ms-2" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Cetak
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 200px;">No. Invoice</th>
                            <td>: {{ $transaction->invoice_number }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Transaksi</th>
                            <td>: {{ $transaction->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>: <span class="badge bg-success">Berhasil</span></td>
                        </tr>
                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>: {{ $transaction->payment_method }}</td>
                        </tr>
                        <tr>
                            <th>Total Pembayaran</th>
                            <td>: <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>
                
                <hr>
                
                <h6 class="font-weight-bold mb-3">Detail Item</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item->product->image_url ?? 'https://via.placeholder.com/50' }}" width="50" height="50" class="me-2" alt="{{ $item->product->name }}">
                                            <div>
                                                <div class="font-weight-bold">{{ $item->product->name }}</div>
                                                <small class="text-muted">{{ $item->product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal</th>
                                <td>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Pengiriman</th>
                                <td>Rp {{ number_format($transaction->shipping_cost, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Diskon</th>
                                <td>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Informasi Pelanggan -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Pelanggan</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <img src="https://via.placeholder.com/50" class="rounded-circle me-3" alt="User Avatar">
                    <div>
                        <h6 class="mb-0">{{ $transaction->user->name }}</h6>
                        <small class="text-muted">{{ $transaction->user->email }}</small>
                    </div>
                </div>
                <hr>
                <div class="mb-2">
                    <strong>No. Telepon:</strong><br>
                    {{ $transaction->user->phone ?? '-' }}
                </div>
                <div>
                    <strong>Alamat Pengiriman:</strong><br>
                    {{ $transaction->shipping_address ?? '-' }}
                </div>
            </div>
        </div>
        
        <!-- Informasi Penjual -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Penjual</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <img src="https://via.placeholder.com/50" class="rounded-circle me-3" alt="Seller Avatar">
                    <div>
                        <h6 class="mb-0">{{ $transaction->seller->store_name }}</h6>
                        <small class="text-muted">{{ $transaction->seller->email }}</small>
                    </div>
                </div>
                <hr>
                <div class="mb-2">
                    <strong>Pemilik:</strong><br>
                    {{ $transaction->seller->owner_name ?? '-' }}
                </div>
                <div class="mb-2">
                    <strong>No. Telepon:</strong><br>
                    {{ $transaction->seller->phone ?? '-' }}
                </div>
                <div>
                    <strong>Alamat Toko:</strong><br>
                    {{ $transaction->seller->address ?? '-' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection