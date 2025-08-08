@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-body p-5 text-center">
                    <!-- Pending icon -->
                    <div class="mb-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px;">
                            <i class="bi bi-hourglass-split text-warning" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    
                    <h2 class="mb-3 fw-bold">Pembayaran Tertunda</h2>
                    
                    <div class="alert alert-warning mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <span>Pembayaran Anda sedang diproses. Mohon menunggu konfirmasi.</span>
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
                            
                            @if($pembayaran->akomodasi->tipe == 'Penginapan')
                                <div class="row mb-2">
                                    <div class="col-5 text-start">Durasi</div>
                                    <div class="col-7 text-end">{{ $pembayaran->jumlah_malam ?? '1' }} malam</div>
                                </div>
                            @elseif($pembayaran->akomodasi->tipe == 'Kendaraan')
                                <div class="row mb-2">
                                    <div class="col-5 text-start">Durasi</div>
                                    <div class="col-7 text-end">{{ $pembayaran->jumlah_hari ?? '1' }} hari</div>
                                </div>
                            @endif
                            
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
                    
                    <!-- Payment instructions -->
                    <div class="card border-0 bg-warning bg-opacity-10 mb-4">
                        <div class="card-body p-3">
                            <h5 class="card-title"><i class="bi bi-exclamation-triangle me-2"></i>Instruksi Pembayaran</h5>
                            <p class="card-text small">Mohon selesaikan pembayaran Anda sesuai dengan instruksi yang telah diberikan. Pastikan pembayaran selesai sebelum batas waktu habis.</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="small">Batas Waktu Pembayaran:</span>
                                <span class="fw-medium">{{ now()->addDay()->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Pending message -->
                    <p class="text-muted mb-4">Status pembayaran akan diperbarui secara otomatis. Anda juga akan menerima email konfirmasi setelah pembayaran selesai.</p>
                    
                    <!-- Next action buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('akomodasi.index') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                        </a>
                        
                        <button type="button" class="btn btn-outline-secondary" id="cek-status">
                            <i class="bi bi-arrow-repeat me-1"></i>Cek Status Pembayaran
                        </button>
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

@if(isset($pembayaran))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cekStatusBtn = document.getElementById('cek-status');
        
        cekStatusBtn.addEventListener('click', function() {
            cekStatusBtn.disabled = true;
            cekStatusBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memeriksa...';
            
            // Simulasi pengecekan status (ganti dengan AJAX call ke backend)
            setTimeout(function() {
                cekStatusBtn.disabled = false;
                cekStatusBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i>Cek Status Pembayaran';
                
                // Tampilkan notifikasi
                alert('Status pembayaran masih dalam proses. Silakan coba beberapa saat lagi.');
            }, 2000);
        });
    });
</script>
@endif
@endsection