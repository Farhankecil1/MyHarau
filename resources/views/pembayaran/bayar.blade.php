@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-body p-5 text-center">
                    <!-- Payment confirmation icon -->
                    <div class="mb-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px;">
                            <i class="bi bi-credit-card text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    
                    <h2 class="mb-3 fw-bold">Lanjutkan Pembayaran</h2>
                    
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        <span>Anda akan diarahkan ke halaman pembayaran yang aman melalui Midtrans</span>
                    </div>
                    
                    <!-- Order summary -->
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body p-3">
                            <h5 class="card-title mb-3">Ringkasan Pesanan</h5>
                            
                            <div class="row mb-2">
                                <div class="col-7 text-start">Nama Akomodasi</div>
                                <div class="col-5 text-end fw-medium">{{ $pembayaran->akomodasi->nama ?? 'Akomodasi' }}</div>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-7 text-start">Tipe</div>
                                <div class="col-5 text-end">{{ $pembayaran->akomodasi->tipe ?? 'Akomodasi' }}</div>
                            </div>
                            
                            @if(isset($pembayaran) && $pembayaran->akomodasi->tipe == 'Penginapan')
                                <div class="row mb-2">
                                    <div class="col-7 text-start">Durasi</div>
                                    <div class="col-5 text-end">{{ $pembayaran->jumlah_malam ?? '1' }} malam</div>
                                </div>
                            @elseif(isset($pembayaran) && $pembayaran->akomodasi->tipe == 'Kendaraan')
                                <div class="row mb-2">
                                    <div class="col-7 text-start">Durasi</div>
                                    <div class="col-5 text-end">{{ $pembayaran->jumlah_hari ?? '1' }} hari</div>
                                </div>
                            @endif
                            
                            <hr>
                            
                            <div class="row">
                                <div class="col-7 text-start">
                                    <strong>Total Pembayaran</strong>
                                </div>
                                <div class="col-5 text-end">
                                    <strong>Rp {{ isset($pembayaran) ? number_format($pembayaran->total, 0, ',', '.') : number_format(0, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment info -->
                    <p class="text-muted mb-4">Klik tombol di bawah untuk melanjutkan pembayaran. Anda akan diarahkan ke halaman pembayaran yang aman.</p>
                    
                    <!-- Payment button -->
                    <div class="d-grid gap-2">
                        <button id="pay-button" class="btn btn-primary btn-lg">
                            <i class="bi bi-wallet2 me-2"></i>Bayar Sekarang
                        </button>
                        
                        <a href="{{ route('akomodasi.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Akomodasi
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Payment methods info -->
            <div class="text-center mt-4">
                <p class="text-muted mb-2">Metode pembayaran yang tersedia:</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <div class="bg-white rounded shadow-sm p-2" style="width: 70px;">
                        <img src="{{ asset('images/payment/bca.png') }}" alt="BCA" class="img-fluid" 
                             onerror="this.src='https://via.placeholder.com/70x40?text=BCA';this.onerror='';">
                    </div>
                    <div class="bg-white rounded shadow-sm p-2" style="width: 70px;">
                        <img src="{{ asset('images/payment/mandiri.png') }}" alt="Mandiri" class="img-fluid"
                             onerror="this.src='https://via.placeholder.com/70x40?text=Mandiri';this.onerror='';">
                    </div>
                    <div class="bg-white rounded shadow-sm p-2" style="width: 70px;">
                        <img src="{{ asset('images/payment/bni.png') }}" alt="BNI" class="img-fluid"
                             onerror="this.src='https://via.placeholder.com/70x40?text=BNI';this.onerror='';">
                    </div>
                    <div class="bg-white rounded shadow-sm p-2" style="width: 70px;">
                        <img src="{{ asset('images/payment/gopay.png') }}" alt="Gopay" class="img-fluid"
                             onerror="this.src='https://via.placeholder.com/70x40?text=Gopay';this.onerror='';">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Script -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var payButton = document.getElementById('pay-button');
        
        payButton.addEventListener('click', function () {
            // Disable button to prevent double clicks
            payButton.disabled = true;
            payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
            
            // Call Midtrans Snap
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    /* You may add your own implementation here */
                    window.location.href = "{{ route('pembayaran.sukses') }}?order_id=" + result.order_id;
                },
                onPending: function(result){
                    /* You may add your own implementation here */
                    window.location.href = "{{ route('pembayaran.pending') }}?order_id=" + result.order_id;
                },
                onError: function(result){
                    /* You may add your own implementation here */
                    window.location.href = "{{ route('pembayaran.gagal') }}?order_id=" + result.order_id;
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="bi bi-wallet2 me-2"></i>Bayar Sekarang';
                },
                onClose: function(){
                    /* You may add your own implementation here */
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="bi bi-wallet2 me-2"></i>Bayar Sekarang';
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                }
            });
        });
    });
</script>
@endsection