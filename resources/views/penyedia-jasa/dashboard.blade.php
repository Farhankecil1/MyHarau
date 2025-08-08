@extends('penyedia-jasa.layouts.app')

@section('title', 'Dashboard Penyedia Jasa')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Status Submission</h1>
</div>

<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="card-title mb-2">Selamat datang, {{ Auth::user()->name }}!</h5>
                        <p class="card-text mb-0">
                            Data akomodasi Anda telah disubmit dan sedang menunggu verifikasi dari admin.
                        </p>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Status Submission Anda
                </h5>
            </div>
            <div class="card-body">
                @php
                    $akomodasi = \App\Models\Akomodasi::where('user_id', auth()->id())->first();
                @endphp
                
                @if($akomodasi)
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Nama Akomodasi:</h6>
                            <p>{{ $akomodasi->nama }}</p>
                            
                            <h6>Tipe:</h6>
                            <p>{{ $akomodasi->tipe }}</p>
                            
                            <h6>Tanggal Submit:</h6>
                            <p>{{ $akomodasi->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Status:</h6>
                            @if($akomodasi->status == 'pending')
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="fas fa-clock"></i> Menunggu Verifikasi
                                </span>
                            @elseif($akomodasi->status == 'approved')
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check"></i> Disetujui
                                </span>
                            @elseif($akomodasi->status == 'rejected')
                                <span class="badge bg-danger fs-6">
                                    <i class="fas fa-times"></i> Ditolak
                                </span>
                            @endif
                            
                            @if($akomodasi->status == 'pending')
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        Admin akan meninjau submission Anda dalam 1-2 hari kerja.
                                    </small>
                                </div>
                            @elseif($akomodasi->status == 'approved')
                                <div class="mt-3">
                                    <small class="text-success">
                                        <i class="fas fa-check-circle"></i>
                                        Akomodasi Anda sudah ditampilkan di website!
                                    </small>
                                </div>
                            @elseif($akomodasi->status == 'rejected')
                                <div class="mt-3">
                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Silakan hubungi admin untuk informasi lebih lanjut.
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="mt-4 text-center">
                        @if($akomodasi->status == 'pending')
                            <p class="text-muted">
                                <i class="fas fa-hourglass-half"></i> 
                                Menunggu verifikasi admin...
                            </p>
                        @elseif($akomodasi->status == 'approved')
                            <a href="{{ route('penyedia-jasa.akomodasi.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> Input Data Akomodasi Baru
                            </a>
                        @elseif($akomodasi->status == 'rejected')
                            <a href="{{ route('penyedia-jasa.akomodasi.edit', $akomodasi->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Perbaiki Data
                            </a>
                            <a href="{{ route('penyedia-jasa.akomodasi.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Input Data Baru
                            </a>
                        @endif
                    </div>
                @else
                    <div class="text-center">
                        <p class="text-muted">Belum ada data submission.</p>
                        <a href="{{ route('penyedia-jasa.akomodasi.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Submit Data Akomodasi
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($akomodasi && $akomodasi->status == 'rejected')
<!-- Edit Option for Rejected -->
<div class="row">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit"></i> Perbaiki Data
                </h5>
            </div>
            <div class="card-body">
                <p>Data Anda ditolak. Silakan perbaiki dan submit ulang.</p>
                <a href="{{ route('penyedia-jasa.akomodasi.edit', $akomodasi->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Data
                </a>
            </div>
        </div>
    </div>
</div>
@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Menunggu Verifikasi</h6>
                        <h3 class="mb-0 text-warning">{{ $jasaPending ?? 0 }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Jasa Disetujui</h6>
                        <h3 class="mb-0 text-success">{{ $jasaDisetujui ?? 0 }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Jasa Ditolak</h6>
                        <h3 class="mb-0 text-danger">{{ $jasaDitolak ?? 0 }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-rocket"></i> Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('penyedia-jasa.jasa.create') }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Tambah Jasa Baru
                    </a>
                    <a href="{{ route('penyedia-jasa.jasa.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list"></i> Lihat Semua Jasa
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Informasi
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <small>
                        <i class="fas fa-lightbulb"></i> 
                        <strong>Tips:</strong> Pastikan foto jasa Anda berkualitas tinggi dan deskripsi lengkap untuk menarik lebih banyak pelanggan.
                    </small>
                </div>
                <div class="alert alert-warning mb-0">
                    <small>
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Perhatian:</strong> Jasa yang sudah disetujui tidak dapat diedit. Pastikan semua informasi sudah benar sebelum submit.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities (Optional) -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history"></i> Aktivitas Terbaru
                </h5>
                <a href="{{ route('penyedia-jasa.jasa.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @if(isset($totalJasa) && $totalJasa > 0)
                    <p class="text-muted">
                        <i class="fas fa-chart-line"></i> 
                        Anda memiliki {{ $totalJasa }} jasa yang terdaftar di sistem.
                    </p>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada jasa yang didaftarkan</h6>
                        <p class="text-muted mb-3">Mulai dengan menambahkan jasa pertama Anda!</p>
                        <a href="{{ route('penyedia-jasa.jasa.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Tambah Jasa Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
