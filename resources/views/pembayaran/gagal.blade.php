@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-body p-5 text-center">
                    <!-- Failed icon -->
                    <div class="mb-4">
                        <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px;">
                            <i class="bi bi-x-circle-fill text-danger" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    
                    <h2 class="mb-3 fw-bold">Pembayaran Gagal</h2>
                    
                    <div class="alert alert-danger mb-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <span>Maaf, pembayaran Anda tidak dapat diproses.</span>
                    </div>
                    
                    @if(isset($pembayaran))
                    <!-- Order details -->
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body p-3">
                            <h5 class="card-title mb-3">Detail Transaksi</h5>
                            
                            <div class="row mb-2">
                                <div class="col-5 text-start">ID Transaksi</div>
                                <div class="col-7 text-end fw-medium">{{ $pembayaran->snap_token ? 'TRX-'.$pembayaran->id.'-'.time() : '-' }}</div>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-5 text-start">Nama Akomodasi</div>
                                <div class="col-7 text-end fw-medium">{{ $pembayaran->akomodasi->nama ?? 'Akomodasi' }}</div>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-5 text-start">Tipe</div>
                                <div class="col-7 text-end">{{ $pembayaran->akomodasi->tipe ?? 'Akomodasi' }}</div>
                            </div>
                            
                            <hr>
                            
                            <div class="row">
                                <div class="col-5 text-start">
                                    <strong>Total</strong>
                                </div>
                                <div class="col-7 text-end">
                                    <strong>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Error message -->
                    <p class="text-muted mb-4">Pembayaran Anda tidak dapat diproses. Silakan coba lagi atau hubungi tim dukungan kami jika masalah berlanjut.</p>
                    
                    <!-- Next action buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('bayar.form', ['id' => $pembayaran->akomodasi_id ?? 1]) }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-repeat me-2"></i>Coba Lagi
                        </a>
                        
                        <a href="{{ route('akomodasi.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Akomodasi
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Support contact -->
            <div class="text-center mt-4">
                <p class="text-muted">Butuh bantuan? <a href="#" class="text-decoration-none">Hubungi kami</a></p>
                <div class="d-flex justify-content-center gap-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-envelope me-2 text-muted"></i>
                        <span class="text-muted">support@example.com</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-telephone me-2 text-muted"></i>
                        <span class="text-muted">0812-3456-7890</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection