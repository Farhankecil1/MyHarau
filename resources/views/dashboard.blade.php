@extends('layouts.app')

@section('title', 'Dashboard Laporan')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <h6 class="mb-0">Dashboard {{ ucfirst(auth()->user()->role) }}</h6>
                        </div>
                        <div class="col-6 text-end">
                            <span class="badge bg-primary">{{ now()->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Laporan -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Laporan</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $totalLaporan }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="fas fa-file-alt text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Menunggu</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $laporanMenunggu }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                <i class="fas fa-clock text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Diproses</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $laporanDiproses }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                <i class="fas fa-spinner text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Selesai</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $laporanSelesai }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                <i class="fas fa-check text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-3">
                    <h6 class="mb-0">Filter Laporan</h6>
                </div>
                <div class="card-body p-3">
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Urgency</label>
                            <select name="urgency" class="form-select">
                                <option value="">Semua Level</option>
                                <option value="Rendah" {{ request('urgency') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="Sedang" {{ request('urgency') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="Tinggi" {{ request('urgency') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                                <option value="Darurat" {{ request('urgency') == 'Darurat' ? 'selected' : '' }}>Darurat</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary mb-0">Filter</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mb-0">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <h6 class="mb-0">Daftar Laporan</h6>
                        </div>
                        <div class="col-6 text-end">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.export-laporan') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-file-export me-1"></i> Export Data
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Kode</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Judul</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Pelapor</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Kategori</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Tanggal</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Urgency</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Status</th>
                                    <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laporans as $laporan)
                                <tr>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                <h6 class="mb-0 text-sm">{{ $laporan->kode_laporan }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                <p class="text-sm font-weight-bold mb-0">{{ $laporan->judul }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                <p class="text-sm font-weight-bold mb-0">{{ $laporan->nama_pelapor }}</p>
                                                <p class="text-xs text-secondary mb-0">{{ $laporan->no_hp }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                <p class="text-sm font-weight-bold mb-0">{{ $laporan->kategori }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                <p class="text-sm font-weight-bold mb-0">{{ \Carbon\Carbon::parse($laporan->tanggal_kejadian)->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                @if($laporan->tingkat_urgency == 'Rendah')
                                                    <span class="badge badge-sm bg-gradient-success">Rendah</span>
                                                @elseif($laporan->tingkat_urgency == 'Sedang')
                                                    <span class="badge badge-sm bg-gradient-info">Sedang</span>
                                                @elseif($laporan->tingkat_urgency == 'Tinggi')
                                                    <span class="badge badge-sm bg-gradient-warning">Tinggi</span>
                                                @elseif($laporan->tingkat_urgency == 'Darurat')
                                                    <span class="badge badge-sm bg-gradient-danger">Darurat</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <div class="my-auto">
                                                @if($laporan->status == 'Menunggu')
                                                    <span class="badge badge-sm bg-gradient-warning">Menunggu</span>
                                                @elseif($laporan->status == 'Diproses')
                                                    <span class="badge badge-sm bg-gradient-info">Diproses</span>
                                                @elseif($laporan->status == 'Selesai')
                                                    <span class="badge badge-sm bg-gradient-success">Selesai</span>
                                                @elseif($laporan->status == 'Ditolak')
                                                    <span class="badge badge-sm bg-gradient-danger">Ditolak</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex px-3">
                                            <a href="{{ route('admin.laporan.show', $laporan->id) }}" class="btn btn-link text-info text-gradient px-3 mb-0">
                                                <i class="fas fa-eye me-2"></i>Detail
                                            </a>
                                            <button type="button" class="btn btn-link text-primary text-gradient px-3 mb-0" data-bs-toggle="modal" data-bs-target="#updateStatusModal{{ $laporan->id }}">
                                                <i class="fas fa-edit me-2"></i>Update
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Update Status -->
                                <div class="modal fade" id="updateStatusModal{{ $laporan->id }}" tabindex="-1" aria-labelledby="updateStatusModalLabel{{ $laporan->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="updateStatusModalLabel{{ $laporan->id }}">Update Status Laporan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.laporan.update-status', $laporan->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="status" class="form-label">Status</label>
                                                        <select name="status" id="status" class="form-select" required>
                                                            <option value="Menunggu" {{ $laporan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                            <option value="Diproses" {{ $laporan->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                                            <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                            <option value="Ditolak" {{ $laporan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="tanggapan" class="form-label">Tanggapan</label>
                                                        <textarea name="tanggapan" id="tanggapan" class="form-control" rows="4">{{ $laporan->tanggapan }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <p class="text-sm mb-0">Tidak ada data laporan yang tersedia</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-3 py-3">
                        {{ $laporans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection