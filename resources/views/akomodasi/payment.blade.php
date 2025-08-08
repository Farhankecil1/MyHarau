@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Pembayaran</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Detail Pesanan</h5>
                        <p><strong>Akomodasi:</strong> {{ $akomodasi->nama }}</p>
                        <p><strong>Durasi:</strong> {{ $durasi }} hari</p>
                        <p><strong>Total Pembayaran:</strong> Rp {{ number_format($total, 0, ',', '.') }}</p>
                    </div>

                    <div id="snap-container"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="alert alert-secondary">
    <h5>Debug Info:</h5>
    <p>Snap Token: {{ $snap_token ?? 'NULL' }}</p>
    <p>Client Key: {{ config('services.midtrans.client_key') }}</p>
</div>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    window.snap.pay('{{ $snap_token }}', {
        onSuccess: function(result){
            window.location.href = "{{ route('akomodasi.index') }}?status=success";
        },
        onPending: function(result){
            window.location.href = "{{ route('akomodasi.index') }}?status=pending";
        },
        onError: function(result){
            window.location.href = "{{ route('akomodasi.index') }}?status=error";
        },
        onClose: function(){
            // Tutup popup tanpa melakukan apapun
        }
    });
</script>
@endsection