@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Laporan</h6>
                        <h2 class="mb-0">{{ $totalLaporan }}</h2>
                    </div>
                    <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Menunggu</h6>
                        <h2 class="mb-0">{{ $menunggu }}</h2>
                    </div>
                    <i class="fas fa-clock fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Diproses</h6>
                        <h2 class="mb-0">{{ $diproses }}</h2>
                    </div>
                    <i class="fas fa-spinner fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Selesai</h6>
                        <h2 class="mb-0">{{ $selesai }}</h2>
                    </div>
                    <i class="fas fa-check-circle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Latest Reports -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>Laporan Terbaru
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestLaporan as $laporan)
                            <tr>
                                <td>
                                    <a href="{{ route('dashboard.laporan.show', $laporan->id) }}" class="text-decoration-none">
                                        {{ $laporan->kode_laporan }}
                                    </a>
                                </td>
                                <td>{{ Str::limit($laporan->judul, 30) }}</td>
                                <td>
                                    <span class="badge bg-{{ $laporan->status_color }}">
                                        {{ $laporan->status }}
                                    </span>
                                </td>
                                <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada laporan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('dashboard.laporan') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-list me-1"></i>Lihat Semua Laporan
                </a>
            </div>
        </div>
    </div>
    
    <!-- Urgent Reports -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2 text-danger"></i>Laporan Darurat
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Urgency</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($urgentLaporan as $laporan)
                            <tr>
                                <td>
                                    <a href="{{ route('dashboard.laporan.show', $laporan->id) }}" class="text-decoration-none">
                                        {{ $laporan->kode_laporan }}
                                    </a>
                                </td>
                                <td>{{ Str::limit($laporan->judul, 25) }}</td>
                                <td>
                                    <span class="badge bg-{{ $laporan->urgency_color }} fs-6">
                                        {{ $laporan->tingkat_urgency }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $laporan->status_color }}">
                                        {{ $laporan->status }}
                                    </span>
                                </td>
                                <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">
                                    <i class="fas fa-shield-alt fa-2x mb-2 d-block text-success"></i>
                                    Tidak ada laporan darurat
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('dashboard.laporan', ['tingkat_urgency' => 'Darurat']) }}" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i>Lihat Semua Laporan Darurat
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Additional Statistics Row -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Statistik Berdasarkan Tingkat Urgency
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="bg-success bg-opacity-10 rounded p-3 mb-2">
                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                            <h4 class="mb-0 text-success">{{ $rendah ?? 0 }}</h4>
                            <small class="text-muted">Rendah</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="bg-info bg-opacity-10 rounded p-3 mb-2">
                            <i class="fas fa-info-circle fa-2x text-info mb-2"></i>
                            <h4 class="mb-0 text-info">{{ $sedang ?? 0 }}</h4>
                            <small class="text-muted">Sedang</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="bg-warning bg-opacity-10 rounded p-3 mb-2">
                            <i class="fas fa-exclamation-circle fa-2x text-warning mb-2"></i>
                            <h4 class="mb-0 text-warning">{{ $tinggi ?? 0 }}</h4>
                            <small class="text-muted">Tinggi</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="bg-danger bg-opacity-10 rounded p-3 mb-2">
                            <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                            <h4 class="mb-0 text-danger">{{ $darurat ?? 0 }}</h4>
                            <small class="text-muted">Darurat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection