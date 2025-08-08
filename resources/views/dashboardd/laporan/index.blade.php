@extends('layouts.dashboard')

@section('title', 'Daftar Laporan')
@section('page-title', 'Daftar Laporan')

@section('page-actions')
<div class="btn-group me-2">
    <a href="{{ route('dashboard.laporan.export.excel') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-file-excel me-1"></i> Export Excel
    </a>
    <a href="{{ route('dashboard.laporan.export.pdf') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>
</div>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">Filter Laporan</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.laporan') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Cari</label>
                <input type="text" class="form-control" id="search" name="search" placeholder="Kode, judul, nama pelapor..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label for="urgency" class="form-label">Tingkat Urgency</label>
                <select class="form-select" id="urgency" name="urgency">
                    <option value="">Semua Tingkat</option>
                    <option value="Rendah" {{ request('urgency') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="Sedang" {{ request('urgency') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="Tinggi" {{ request('urgency') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                    <option value="Darurat" {{ request('urgency') == 'Darurat' ? 'selected' : '' }}>Darurat</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">Daftar Laporan</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Laporan</th>
                        <th>Tujuan</th>
                        <th>Judul</th>
                        <th>Pelapor</th>
                        <th>Tanggal</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanList as $laporan)
                    <tr>
                        <td>{{ $laporan->kode_laporan }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ ucfirst($laporan->tujuan) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($laporan->judul, 30) }}</td>
                        <td>{{ $laporan->nama_pelapor }}</td>
                        <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge 
                                @if($laporan->tingkat_urgency == 'Rendah') bg-success
                                @elseif($laporan->tingkat_urgency == 'Sedang') bg-warning
                                @elseif($laporan->tingkat_urgency == 'Tinggi') bg-danger
                                @elseif($laporan->tingkat_urgency == 'Darurat') bg-dark
                                @endif">
                                {{ $laporan->tingkat_urgency }}
                            </span>
                        </td>
                        <td>
                            <span class="badge 
                                @if($laporan->status == 'Menunggu') bg-secondary
                                @elseif($laporan->status == 'Diproses') bg-primary
                                @elseif($laporan->status == 'Selesai') bg-success
                                @elseif($laporan->status == 'Ditolak') bg-danger
                                @endif">
                                {{ $laporan->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('dashboard.laporan.show', $laporan->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-3 text-muted">Tidak ada data laporan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($laporanList->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Menampilkan {{ $laporanList->firstItem() ?? 0 }} - {{ $laporanList->lastItem() ?? 0 }} dari {{ $laporanList->total() }} data
            </div>
            <div>
                {{ $laporanList->withQueryString()->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection