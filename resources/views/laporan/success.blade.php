@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Laporan Berhasil Dikirim</h4>
                </div>

                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success fa-5x"></i>
                    </div>
                    
                    <h2 class="mb-4">Terima Kasih!</h2>
                    
                    <p class="lead">Laporan Anda telah berhasil dikirimkan ke {{ $laporan->tujuan_nama }}.</p>
                    
                    <div class="alert alert-info my-4">
                        <h5>Kode Laporan Anda:</h5>
                        <h3 class="font-weight-bold">{{ $laporan->kode_laporan }}</h3>
                        <p class="mb-0">Simpan kode ini untuk memeriksa status laporan Anda</p>
                    </div>
                    
                    <div class="row my-4">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    Detail Laporan
                                </div>
                                <div class="card-body text-start">
                                    <p><strong>Judul:</strong> {{ $laporan->judul }}</p>
                                    <p><strong>Kategori:</strong> {{ $laporan->kategori }}</p>
                                    <p><strong>Tanggal Kejadian:</strong> {{ $laporan->tanggal_kejadian->format('d/m/Y') }}</p>
                                    <p><strong>Tingkat Urgency:</strong> 
                                        <span class="badge bg-{{ $laporan->urgency_color }}">{{ $laporan->tingkat_urgency }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    Status Laporan
                                </div>
                                <div class="card-body text-start">
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-{{ $laporan->status_color }}">{{ $laporan->status }}</span>
                                    </p>
                                    <p><strong>Waktu Pelaporan:</strong> {{ $laporan->created_at->format('d/m/Y H:i') }}</p>
                                    <p><strong>Tujuan Laporan:</strong> {{ $laporan->tujuan_nama }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <p>Anda dapat memeriksa status laporan Anda menggunakan kode laporan.</p>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <a href="{{ route('laporan.pilih') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> Buat Laporan Baru
                        </a>
                        <a href="{{ route('laporan.cek-status') }}" class="btn btn-info">
                            <i class="fas fa-search me-1"></i> Cek Status Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection