@extends('layouts.dashboard')

@section('title', 'Detail Laporan')
@section('page-title', 'Detail Laporan #' . $laporan->kode_laporan)

@section('page-actions')
<a href="{{ route('dashboardd.laporan') }}" class="btn btn-sm btn-outline-secondary">
    <i class="fas fa-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <!-- Informasi Laporan -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Informasi Laporan</h5>
                <span class="badge status-badge-{{ $laporan->status }}">{{ $laporan->status }}</span>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h4>{{ $laporan->judul }}</h4>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-secondary">{{ ucfirst($laporan->tujuan) }}</span>
                        <span class="badge urgency-badge-{{ $laporan->tingkat_urgency }}">{{ $laporan->tingkat_urgency }}</span>
                        <span class="badge bg-dark">{{ $laporan->kategori }}</span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Tanggal Laporan</div>
                    <div class="col-md-9">{{ $laporan->created_at->format('d/m/Y H:i') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Tanggal Kejadian</div>
                    <div class="col-md-9">{{ \Carbon\Carbon::parse($laporan->tanggal_kejadian)->format('d/m/Y') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Lokasi Kejadian</div>
                    <div class="col-md-9">{{ $laporan->lokasi_kejadian }}</div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-12 fw-bold mb-2">Deskripsi Kejadian</div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($laporan->deskripsi)) !!}
                        </div>
                    </div>
                </div>
                
                @if($laporan->foto)
                <div class="row mb-3">
                    <div class="col-12 fw-bold mb-2">Foto Kejadian</div>
                    <div class="col-12">
                        <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Kejadian" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                </div>
                @endif
                
                @if($laporan->catatan)
                <div class="row mb-3">
                    <div class="col-12 fw-bold mb-2">Catatan Penanganan</div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($laporan->catatan)) !!}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Informasi Pelapor dan Update Status -->
    <div class="col-md-4">
        <!-- Informasi Pelapor -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Informasi Pelapor
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Nama</div>
                    <div class="col-md-8">{{ $laporan->nama_pelapor }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">No. HP</div>
                    <div class="col-md-8">{{ $laporan->no_hp }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">email</div>
                    <div class="col-md-8">{{ $laporan->email }}</div>
                </div>
                <div class="row">
                    <div class="col-md-4 fw-bold">Alamat</div>
                    <div class="col-md-8">{{ $laporan->alamat }}</div>
                </div>
            </div>
        </div>
        
        <!-- Update Status -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Update Status
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('dashboardd.laporan.update-status', $laporan->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Laporan</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Menunggu" {{ $laporan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Diproses" {{ $laporan->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Ditolak" {{ $laporan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="5">{{ $laporan->catatan }}</textarea>
                        <div class="form-text">Tambahkan catatan terkait penanganan laporan ini.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection