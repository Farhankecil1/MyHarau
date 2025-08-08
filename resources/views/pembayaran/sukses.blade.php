@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-body p-5 text-center">
                    <!-- Success icon -->
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px;">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    
                    <h2 class="mb-3 fw-bold">Pembayaran Berhasil!</h2>
                    
                    <div class="alert alert-success mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <span>Terima kasih, pembayaran Anda telah berhasil diproses.</span>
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
                            
                            <div class="row mb-2">
                                <div class="col-5 text-start">Pemesan</div>
                                <div class="col-7 text-end">{{ $pembayaran->nama ?? '-' }}</div>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-5 text-start">Email</div>
                                <div class="col-7 text-end">{{ $pembayaran->email ?? '-' }}</div>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-5 text-start">Waktu Pembayaran</div>
                                <div class="col-7 text-end">{{ $pembayaran->updated_at->format('d M Y, H:i') }}</div>
                            </div>
                            
                            <hr>
                            
                            <div class="row">
                                <div class="col-5 text-start">
                                    <strong>Total Dibayar</strong>
                                </div>
                                <div class="col-7 text-end">
                                    <strong>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Success message -->
                    <p class="text-muted mb-4">Konfirmasi pembayaran telah dikirim ke email Anda. Silakan cek inbox atau folder spam Anda.</p>
                    
                    <!-- Next action buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('akomodasi.index') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                        </a>
                        
                        @if(isset($pembayaran))
                        <a href="#" onclick="printReceipt()" class="btn btn-outline-secondary">
                            <i class="bi bi-printer me-1"></i>Cetak Bukti Pembayaran
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($pembayaran))
<script>
    function printReceipt() {
        window.print();
    }
</script>
@endif
@endsection