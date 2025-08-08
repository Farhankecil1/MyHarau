@extends('user.user')
@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <!-- Bagian Kiri: Card dengan tulisan dan gambar QR -->
                <div class="card">
                    <div class="card-header">
                        <h5>Informasi Pembayaran {{ strtoupper($payment->payment_method) }}</h5>
                    </div>
                    <div class="card-body d-flex flex-column align-items-center">
                      @php
    $toko = $payment->product->toko;
@endphp

@if($payment->payment_method == 'qris')
    <p>Pindai Kode QR di bawah dengan Aplikasi Mobile Banking atau E-wallet:</p>
    <img src="{{ asset('storage/' . $toko->qris) }}" alt="QRIS" width="200" class="mb-3">
    <p class="text-center text-muted">Scan untuk melakukan pembayaran</p>
@elseif($payment->payment_method == 'dana')
    <p>Silakan transfer ke nomor DANA berikut:</p>
    <div class="alert alert-info text-center mb-3">
        <h4>{{ $toko->no_dana }}</h4>
    </div>
    <p class="text-center text-muted">A/N {{ $toko->nama_toko }}</p>
    <small class="text-muted">Catat atau salin nomor DANA di atas</small>
@elseif(strpos($payment->payment_method, 'bank_transfer') !== false)
    <p>Silakan transfer ke rekening bank berikut:</p>
    <div class="alert alert-info text-center mb-3">
        @php
            $bank = strtoupper(str_replace('bank_transfer_', '', $payment->payment_method));
        @endphp
        <h5>BANK {{ $bank }}</h5>
        <h4>
            @if($bank == 'BNI')
                {{ $toko->rekening_bni ?? '1234567890' }}
            @elseif($bank == 'BRI')
                {{ $toko->rekening_bri ?? '1234567890' }}
            @elseif($bank == 'BCA')
                {{ $toko->rekening_bca ?? '1234567890' }}
            @endif
        </h4>
        <p>A/N {{ $toko->nama_toko }}</p>
    </div>
@elseif($payment->payment_method == 'cod')
    <div class="text-center">
        <i class="fas fa-money-bill-wave fa-3x text-success mb-3"></i>
        <h5>Pembayaran Saat Pengambilan (COD)</h5>
        <div class="alert alert-info text-center mb-3">
            <p>Silakan bayar tunai sebesar <strong>Rp. {{ number_format($payment->total_paid, 0, ',', '.') }}</strong> saat pengambilan pesanan.</p>
        </div>
        <p class="text-muted">Pastikan membawa uang pas untuk memudahkan transaksi</p>
    </div>
@else
    <p>Silakan selesaikan pembayaran sesuai instruksi yang diberikan oleh provider pembayaran</p>
@endif
                    </div>
                    @if ($payment->payment_status !== 'Berhasil')
                    <div class="card-footer text-center">
                        @if($payment->payment_method == 'cod')
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-info-circle"></i> Pesanan Anda telah dikonfirmasi. Silakan lakukan pembayaran saat pengambilan.
                            </div>
                            <button id="confirmCodOrder" class="btn btn-success">Konfirmasi Pesanan COD</button>
                            <a href="{{ route('user.home') }}" class="btn btn-primary mt-2">Kembali ke Home</a>
                        @else
                            <button id="checkPaymentStatus" class="btn btn-success">Saya Sudah Bayar</button>
                        @endif
                    </div>
                    @endif
                    <a href="{{ route('user.home') }}" id="backButton"
                        class="btn btn-primary {{ $payment->payment_status === 'Berhasil' ? '' : 'd-none' }} mt-3">Kembali
                        ke Home</a>
                </div>
            </div>
            <div class="col-md-6">
              <!-- Bagian Kanan: Card dengan detail pembayaran -->
        <div class="card">
            <div class="card-header">
                <h5>Detail Pembayaran</h5>
            </div>
            <div class="card-body">
                <p>Metode Pembayaran: 
                    <span class="fw-bold">
                        @if(strpos($payment->payment_method, 'bank_transfer') !== false)
                            Transfer Bank {{ strtoupper(str_replace('bank_transfer_', '', $payment->payment_method)) }}
                        @elseif($payment->payment_method == 'cod')
                            Bayar Tunai Saat Ambil (COD)
                        @else
                            {{ strtoupper($payment->payment_method) }}
                        @endif
                    </span>
                </p>

                <p>Metode Pengiriman: 
                    <span class="fw-bold">
                        @if($payment->delivery_method == 'kirim_ke_alamat')
                            Kirim ke Alamat
                        @elseif($payment->delivery_method == 'ambil_di_tempat')
                            Ambil di Tempat
                        @else
                            -
                        @endif
                    </span>
                </p>

                <p>Total Harga : 
                    <span class="fw-bold">
                        Rp. {{ number_format($payment->total_paid, 0, ',', '.') }}
                    </span>
                </p>

                <p>Status Pembayaran:
                    <span id="paymentStatus"
                        class="fw-bold {{ $payment->payment_status === 'Berhasil' ? 'text-success' : ($payment->payment_method == 'cod' ? 'text-info' : 'text-warning') }}">
                        @if($payment->payment_method == 'cod' && $payment->payment_status !== 'Berhasil')
                            Menunggu Pembayaran Saat Pengambilan
                        @else
                            {{ ucfirst($payment->payment_status) }}
                        @endif
                    </span>
                </p>

               <div class="alert alert-warning mt-3">
                    <small>
                        <i class="fas fa-info-circle"></i> 
                        @if($payment->payment_method == 'cod')
                            @if($payment->delivery_method == 'kirim_ke_alamat')
                                Anda memilih pembayaran COD dan pengiriman ke alamat. Silakan klik tombol "Konfirmasi Pesanan" agar penjual dapat segera mengatur pengiriman.
                            @else
                                Pembayaran akan dikonfirmasi saat Anda melakukan pengambilan dan pembayaran langsung.
                            @endif
                        @else
                            Setelah melakukan pembayaran, klik tombol "Saya Sudah Bayar" untuk mengonfirmasi pembayaran Anda.
                        @endif
                    </small>
                </div>

            </div>
        </div>


    <script>
        // For regular payment methods
        document.getElementById('checkPaymentStatus')?.addEventListener('click', function () {
            processPaymentStatusUpdate(this);
        });
        
        // For COD payment method
        document.getElementById('confirmCodOrder')?.addEventListener('click', function () {
            processPaymentStatusUpdate(this);
        });
        
        function processPaymentStatusUpdate(button) {
            const paymentStatusElement = document.getElementById('paymentStatus');
            const paymentId = "{{ $payment->id }}";
            const backButton = document.getElementById('backButton');
            
            // Menambahkan indikator loading ke tombol
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
            
            // Simulasi jeda beberapa detik
            setTimeout(() => {
                // Mengubah status pembayaran di tampilan
                paymentStatusElement.classList.remove('text-warning');
                paymentStatusElement.classList.remove('text-info');
                paymentStatusElement.classList.add('text-success');
                paymentStatusElement.textContent = 'Berhasil';
                
                // Menyembunyikan tombol dan menampilkan tombol "Kembali ke Home"
                button.classList.add('d-none');
                if (document.getElementById('confirmCodOrder')) {
                    document.getElementById('confirmCodOrder').classList.add('d-none');
                }
                backButton.classList.remove('d-none');
                
                // Mengirim permintaan AJAX untuk memperbarui status pembayaran di database
                fetch(`/user/payment/status/${paymentId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        payment_status: 'Berhasil',
                        payment_method: '{{ $payment->payment_method }}'
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data.message);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat memperbarui status pembayaran. Silakan coba lagi.');
                    // Re-enable the button on error
                    button.disabled = false;
                    button.innerHTML = button.id === 'confirmCodOrder' ? 'Konfirmasi Pesanan COD' : 'Saya Sudah Bayar';
                });
            }, 2000);
        }
    </script>
@endsection