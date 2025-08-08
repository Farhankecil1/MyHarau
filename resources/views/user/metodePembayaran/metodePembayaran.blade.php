@extends('user.user')

@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- Kolom Kiri: Pilihan Pembayaran -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Pilih Metode Pembayaran</h5>
                </div>
                <div class="card-body">
                    <form id="paymentForm" action="{{ route('checkout.processOrder') }}" method="POST">
                        @csrf
                        <!-- E-Wallet -->
                        <h5>E-Wallet</h5>
                        <div class="form-check mb-3 d-flex align-items-center gap-3">
                            @foreach ($cart as $item)
                            <input type="hidden" name="productId" value="{{ $item['id'] }}">
                            <input type="hidden" name="quantity" value="{{ $item['quantity'] }}">
                            @endforeach
                            <input class="form-check-input" type="radio" name="payment_method" id="qris" value="qris"
                                required>
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" alt="QRIS"
                                width="50">
                            <label class="form-check-label mb-0" for="qris">QRIS</label>
                        </div>
                        <div class="form-check mb-3 d-flex align-items-center gap-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="dana" value="dana"
                                required>
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg" alt="Dana"
                                width="50">
                            <label class="form-check-label mb-0" for="dana">Dana</label>
                        </div>

                        <!-- COD (Cash on Delivery) -->
                        <h5 class="mt-4">Pembayaran Saat Pengambilan</h5>
                        <div class="form-check mb-3 d-flex align-items-center gap-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod"
                                required>
                            <i class="fas fa-money-bill-wave" style="font-size: 20px; width: 50px; text-align: center;"></i>
                            <label class="form-check-label mb-0" for="cod">Bayar Tunai Saat Ambil (COD)</label>
                        </div>

                        <!-- Metode Pengiriman -->
                        <h5 class="mt-4">Metode Pengiriman</h5>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="delivery_method" id="kirim_ke_alamat" value="kirim_ke_alamat" 
                                checked required>
                            <label class="form-check-label" for="kirim_ke_alamat">
                                Kirim ke Alamat (+Rp. {{ number_format(2000, 0, ',', '.') }})
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="delivery_method" id="ambil_di_tempat" value="ambil_di_tempat" required>
                            <label class="form-check-label" for="ambil_di_tempat">
                                Ambil di Tempat (Gratis)
                            </label>
                        </div>

                        <!-- Hidden input untuk menyimpan total yang akan dikirim -->
                        <input type="hidden" id="finalTotalInput" name="final_total" value="">

                        <button type="submit" class="btn btn-primary mt-3 w-100">Bayar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Pembelian -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Ringkasan Pembelian</h5>
                </div>
                <div class="card-body">
                    @php
                        $subtotal = 0;
                    @endphp
                    @foreach ($cart as $item)
                    <div class="mb-4">
                        <img src="{{ asset('storage/produk/' . $item['image']) }}" alt="{{ $item['name'] }}" class="img-fluid mb-2" />
                        <h6>{{ $item['name'] }}</h6>
                        <p>{{ $item['quantity'] }} x Rp{{ number_format($item['price'], 0, ',', '.') }}</p>
                        <p>Subtotal: Rp{{ number_format($item['quantity'] * $item['price'], 0, ',', '.') }}</p>
                        @php
                            $subtotal += $item['quantity'] * $item['price'];
                        @endphp
                    </div>
                    @endforeach
                    <hr>
                    
                    <p id="shipping-cost">Ongkos Kirim: <span class="float-end">Rp. {{ number_format(2000, 0, ',', '.') }}</span></p>
                    <p>Biaya Admin: <span class="float-end">Rp. {{ number_format(2000, 0, ',', '.') }}</span></p>
                  
                    <p>Total Belanja: <span id="total-price" class="float-end fw-bold">Rp. {{ number_format($subtotal + 4000, 0, ',', '.') }}</span></p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Validasi JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('paymentForm');
        const shippingRadio = document.getElementById('kirim_ke_alamat');
        const pickupRadio = document.getElementById('ambil_di_tempat');
        const shippingCostElement = document.getElementById('shipping-cost');
        const totalPriceElement = document.getElementById('total-price');
        const finalTotalInput = document.getElementById('finalTotalInput');
        
        // Menghitung subtotal dari semua item
        const subtotal = {{ $subtotal }};
        const adminFee = 2000;
        
        // Menghitung total berdasarkan metode pengiriman
        function calculateTotal() {
            const shippingFee = shippingRadio.checked ? 2000 : 0;
            
            // Menyesuaikan tampilan biaya pengiriman
            if (pickupRadio.checked) {
                shippingCostElement.innerHTML = 'Ongkos Kirim: <span class="float-end">Rp. 0</span>';
            } else {
                shippingCostElement.innerHTML = 'Ongkos Kirim: <span class="float-end">Rp. {{ number_format(2000, 0, ',', '.') }}</span>';
            }
            
            // Menghitung total akhir
            const finalTotal = subtotal + shippingFee + adminFee;
            
            // Memformat total untuk tampilan
            const formattedTotal = new Intl.NumberFormat('id-ID').format(finalTotal);
            totalPriceElement.innerHTML = `<span class="float-end fw-bold">Rp. ${formattedTotal}</span>`;
            
            // Update hidden input dengan total yang benar
            finalTotalInput.value = finalTotal;
        }
        
        // Event listener untuk perubahan metode pengiriman
        shippingRadio.addEventListener('change', calculateTotal);
        pickupRadio.addEventListener('change', calculateTotal);
        
        // Inisialisasi perhitungan total saat halaman dimuat
        calculateTotal();
        
        // Validasi form saat submit
        form.addEventListener('submit', function (e) {
            const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
            const selectedDeliveryMethod = document.querySelector('input[name="delivery_method"]:checked');
            
            if (!selectedPaymentMethod) {
                e.preventDefault();
                alert('Silakan pilih metode pembayaran terlebih dahulu!');
                return;
            }
            
            if (!selectedDeliveryMethod) {
                e.preventDefault();
                alert('Silakan pilih metode pengiriman terlebih dahulu!');
                return;
            }
            
            // Pastikan total yang benar dikirim
            calculateTotal();
        });
    });
</script>
@endsection