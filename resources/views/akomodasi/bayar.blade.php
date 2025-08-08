@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Pemesanan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('akomodasi.processPayment', $akomodasi) }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" required>
                        </div>
                        
                        @if($akomodasi->tipe == 'Penginapan')
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Check In</label>
                                    <input type="date" name="check_in" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Check Out</label>
                                    <input type="date" name="check_out" class="form-control" required>
                                </div>
                            </div>
                            <input type="hidden" name="durasi" value="1" id="durasi">
                        @else
                            <div class="mb-3">
                                <label class="form-label">Tanggal Sewa</label>
                                <input type="date" name="tanggal_sewa" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Durasi (hari)</label>
                                <input type="number" name="durasi" class="form-control" min="1" value="1" required>
                            </div>
                        @endif

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Lanjut ke Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if($akomodasi->tipe == 'Penginapan')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkIn = document.querySelector('input[name="check_in"]');
        const checkOut = document.querySelector('input[name="check_out"]');
        const durasi = document.getElementById('durasi');

        checkIn.addEventListener('change', calculateDays);
        checkOut.addEventListener('change', calculateDays);

        function calculateDays() {
            if (checkIn.value && checkOut.value) {
                const oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                const start = new Date(checkIn.value);
                const end = new Date(checkOut.value);
                const diffDays = Math.round(Math.abs((start - end) / oneDay));
                durasi.value = diffDays;
            }
        }
    });
</script>
@endif
@endsection