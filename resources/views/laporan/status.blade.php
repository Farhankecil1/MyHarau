@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Status Laporan</h4>
                </div>

                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5>Laporan dengan kode: <strong>{{ $laporan->kode_laporan }}</strong></h5>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                @if($laporan->status == 'Menunggu')
                                    <i class="fas fa-clock fa-4x text-warning"></i>
                                @elseif($laporan->status == 'Diproses')
                                    <i class="fas fa-sync-alt fa-4x text-info"></i>
                                @elseif($laporan->status == 'Selesai')
                                    <i class="fas fa-check-circle fa-4x text-success"></i>
                                @elseif($laporan->status == 'Ditolak')
                                    <i class="fas fa-times-circle fa-4x text-danger"></i>
                                @endif
                            </div>
                            <h3 class="mb-3">Status: <span class="badge bg-{{ $laporan->status_color }}">{{ $laporan->status }}</span></h3>
                            
                            @if($laporan->ditangani_oleh && $laporan->status == 'Diproses')
                                <p class="lead">Sedang ditangani oleh: <strong>{{ $laporan->ditangani_oleh }}</strong></p>
                            @endif
                            
                            @if($laporan->keterangan_status)
                                <div class="alert alert-info mt-3">
                                    <p class="mb-0">{{ $laporan->keterangan_status }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <i class="fas fa-info-circle me-1"></i> Detail Laporan
                                </div>
                                <div class="card-body">
                                    <p><strong>Judul:</strong> {{ $laporan->judul }}</p>
                                    <p><strong>Tujuan:</strong> {{ $laporan->tujuan_nama }}</p>
                                    <p><strong>Kategori:</strong> {{ $laporan->kategori }}</p>
                                    <p><strong>Tanggal Kejadian:</strong> {{ $laporan->tanggal_kejadian->format('d/m/Y') }}</p>
                                    <p><strong>Tingkat Urgency:</strong> 
                                        <span class="badge bg-{{ $laporan->urgency_color }}">{{ $laporan->tingkat_urgency }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <i class="fas fa-calendar-alt me-1"></i> Waktu
                                </div>
                                <div class="card-body">
                                    <p><strong>Tanggal Laporan:</strong> {{ $laporan->created_at->format('d/m/Y H:i') }}</p>
                                    <p><strong>Terakhir Diperbarui:</strong> {{ $laporan->updated_at->format('d/m/Y H:i') }}</p>
                                    
                                    @if($laporan->status == 'Menunggu')
                                        <div class="alert alert-warning mt-3">
                                            <p class="mb-0"><i class="fas fa-info-circle me-1"></i> Laporan Anda sedang menunggu untuk diproses</p>
                                        </div>
                                    @elseif($laporan->status == 'Diproses')
                                        <div class="alert alert-info mt-3">
                                            <p class="mb-0"><i class="fas fa-info-circle me-1"></i> Laporan Anda sedang dalam proses penanganan</p>
                                        </div>
                                    @elseif($laporan->status == 'Selesai')
                                        <div class="alert alert-success mt-3">
                                            <p class="mb-0"><i class="fas fa-info-circle me-1"></i> Laporan Anda telah selesai ditangani</p>
                                        </div>
                                    @elseif($laporan->status == 'Ditolak')
                                        <div class="alert alert-danger mt-3">
                                            <p class="mb-0"><i class="fas fa-info-circle me-1"></i> Laporan Anda tidak dapat diproses</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="progress mb-4" style="height: 20px;">
                        @if($laporan->status == 'Menunggu')
                            <div class="progress-bar progress-bar-striped bg-warning" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                        @elseif($laporan->status == 'Diproses')
                            <div class="progress-bar progress-bar-striped bg-info progress-bar-animated" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">75%</div>
                        @elseif($laporan->status == 'Selesai')
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">100%</div>
                        @elseif($laporan->status == 'Ditolak')
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">Ditolak</div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('laporan.cek-status') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-info">
                            <i class="fas fa-eye me-1"></i> Lihat Detail Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection