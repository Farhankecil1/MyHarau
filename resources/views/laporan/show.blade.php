@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Laporan</h4>
                    <span class="badge bg-light text-dark">{{ $laporan->kode_laporan }}</span>
                </div>

                <div class="card-body">
                    <div class="mb-4 text-center">
                        <span class="badge bg-{{ $laporan->status_color }} fs-6 px-4 py-2">{{ $laporan->status }}</span>
                        @if($laporan->status == 'Diproses')
                            <p class="text-muted mt-2">Sedang ditangani oleh: {{ $laporan->ditangani_oleh ?: 'Tim terkait' }}</p>
                        @endif
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <i class="fas fa-info-circle me-1"></i> Informasi Laporan
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="35%"><strong>Judul Laporan</strong></td>
                                            <td>{{ $laporan->judul }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kategori</strong></td>
                                            <td>{{ $laporan->kategori }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tujuan Laporan</strong></td>
                                            <td>{{ $laporan->tujuan_nama }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Kejadian</strong></td>
                                            <td>{{ $laporan->tanggal_kejadian->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Lokasi Kejadian</strong></td>
                                            <td>{{ $laporan->lokasi_kejadian }}</td>
                                        </tr>
                                        
                                        <tr>
                                            <td><strong>Tingkat Urgency</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $laporan->urgency_color }}">{{ $laporan->tingkat_urgency }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <i class="fas fa-user me-1"></i> Informasi Pelapor
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="35%"><strong>Nama</strong></td>
                                            <td>{{ $laporan->nama_pelapor }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>No. HP</strong></td>
                                            <td>{{ $laporan->no_hp }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Alamat</strong></td>
                                            <td>{{ $laporan->alamat }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Lapor</strong></td>
                                            <td>{{ $laporan->created_at->format('d M Y, H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <i class="fas fa-align-left me-1"></i> Deskripsi Laporan
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ $laporan->deskripsi }}</p>
                        </div>
                    </div>
                    @if($laporan->catatan)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <i class="fas fa-sticky-note me-1"></i> Catatan Tindak Lanjut
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ $laporan->catatan }}</p>
                        </div>
                    </div>
                    @endif
                    @if($laporan->foto)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <i class="fas fa-image me-1"></i> Foto
                        </div>
                        <div class="card-body text-center">
                            <img src="{{ $laporan->foto_url }}" alt="Foto Laporan" class="img-fluid rounded" style="max-height: 300px;">
                            <div class="mt-2">
                                <a href="{{ $laporan->foto_url }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="fas fa-expand me-1"></i> Lihat Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($laporan->keterangan_status)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <i class="fas fa-comment-alt me-1"></i> Keterangan Status
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ $laporan->keterangan_status }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="timeline mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <i class="fas fa-history me-1"></i> Status Laporan
                            </div>
                            <div class="card-body px-4">
                                <ul class="timeline-steps">
                                    <li class="timeline-step {{ in_array($laporan->status, ['Menunggu', 'Diproses', 'Selesai']) ? 'active' : '' }}">
                                        <div class="timeline-content">
                                            <div class="timeline-icon bg-primary">
                                                <i class="fas fa-paper-plane"></i>
                                            </div>
                                            <p class="mb-0 fw-bold">Dikirim</p>
                                            <p class="text-muted small">{{ $laporan->created_at->format('d M Y, H:i') }}</p>
                                        </div>
                                    </li>
                                    <li class="timeline-step {{ in_array($laporan->status, ['Diproses', 'Selesai']) ? 'active' : '' }}">
                                        <div class="timeline-content">
                                            <div class="timeline-icon {{ in_array($laporan->status, ['Diproses', 'Selesai']) ? 'bg-info' : 'bg-secondary' }}">
                                                <i class="fas fa-sync-alt"></i>
                                            </div>
                                            <p class="mb-0 fw-bold">Diproses</p>
                                            <p class="text-muted small">{{ $laporan->status == 'Menunggu' ? 'Menunggu' : '-' }}</p>
                                        </div>
                                    </li>
                                    <li class="timeline-step {{ $laporan->status == 'Selesai' ? 'active' : '' }}">
                                        <div class="timeline-content">
                                            <div class="timeline-icon {{ $laporan->status == 'Selesai' ? 'bg-success' : 'bg-secondary' }}">
                                                <i class="fas fa-check"></i>
                                            </div>
                                            <p class="mb-0 fw-bold">Selesai</p>
                                            <p class="text-muted small">{{ $laporan->status == 'Selesai' ? $laporan->updated_at->format('d M Y, H:i') : 'Menunggu' }}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('laporan.pilih') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> Buat Laporan Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS untuk timeline -->
<style>
    .timeline-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        margin: 1rem 0;
        padding: 0;
    }
    
    .timeline-steps:before {
        content: '';
        position: absolute;
        background: #e9ecef;
        height: 3px;
        width: 100%;
        top: 25px;
        z-index: 0;
    }
    
    .timeline-step {
        list-style: none;
        position: relative;
        width: 33.33%;
        text-align: center;
        z-index: 1;
    }
    
    .timeline-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin: 0 auto 10px;
        color: white;
    }
    
    .timeline-step.active .timeline-icon {
        box-shadow: 0 0 0 3px rgba(105, 105, 105, 0.2);
    }
    
    .timeline-step:not(.active) .timeline-icon {
        background-color: #adb5bd;
    }
</style>
@endsection