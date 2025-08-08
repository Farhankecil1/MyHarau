@extends('layouts.app')

@section('title', 'Dashboard Admin - Verifikasi Jasa')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <h6 class="mb-0">Dashboard Admin - Verifikasi Jasa Penyedia</h6>
                        </div>
                        <div class="col-6 text-end">
                            <span class="badge bg-primary">{{ now()->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Jasa -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Total Jasa</p>
                                <h5 class="font-weight-bolder mb-0">{{ $totalJasa }}</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="fas fa-briefcase text-lg opacity-10" aria-hidden="true"></i>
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
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Menunggu Verifikasi</p>
                                <h5 class="font-weight-bolder mb-0 text-warning">{{ $jasaPending }}</h5>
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
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Jasa Disetujui</p>
                                <h5 class="font-weight-bolder mb-0 text-success">{{ $jasaDisetujui }}</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                <i class="fas fa-check-circle text-lg opacity-10" aria-hidden="true"></i>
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
                                <p class="text-sm mb-0 text-uppercase font-weight-bold">Jasa Ditolak</p>
                                <h5 class="font-weight-bolder mb-0 text-danger">{{ $jasaDitolak }}</h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-md">
                                <i class="fas fa-times-circle text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-rocket"></i> Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ route('admin.jasa.verifikasi') }}" class="btn btn-outline-primary btn-block mb-2">
                                <i class="fas fa-list"></i> Lihat Semua Jasa
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.jasa.verifikasi', ['status' => 'pending']) }}" class="btn btn-outline-warning btn-block mb-2">
                                <i class="fas fa-clock"></i> Jasa Pending ({{ $jasaPending }})
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.jasa.verifikasi', ['status' => 'disetujui']) }}" class="btn btn-outline-success btn-block mb-2">
                                <i class="fas fa-check"></i> Jasa Disetujui ({{ $jasaDisetujui }})
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jasa Perlu Verifikasi -->
    @if($jasaPerluVerifikasi->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle text-warning"></i> Jasa Perlu Verifikasi Segera
                    </h6>
                    <a href="{{ route('admin.jasa.verifikasi', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama Jasa</th>
                                    <th>Penyedia</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jasaPerluVerifikasi as $jasa)
                                <tr>
                                    <td>
                                        @if($jasa->primaryFoto)
                                            <img src="{{ asset('storage/' . $jasa->primaryFoto->path_file) }}" 
                                                 alt="{{ $jasa->nama_jasa }}" 
                                                 class="rounded" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($jasa->nama_jasa, 30) }}</strong>
                                    </td>
                                    <td>{{ $jasa->user->name }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $jasa->kategori }}</span>
                                    </td>
                                    <td>{{ $jasa->formatted_harga }}</td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $jasa->created_at->diffForHumans() }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.jasa.show', $jasa->id) }}" 
                                               class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-success" 
                                                    onclick="approveJasa({{ $jasa->id }})" 
                                                    title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    onclick="rejectJasa({{ $jasa->id }})" 
                                                    title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Jasa Terbaru yang Sudah Diverifikasi -->
    @if($jasaTerbaru->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-history"></i> Jasa Terbaru yang Sudah Diverifikasi
                    </h6>
                    <a href="{{ route('admin.jasa.verifikasi') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama Jasa</th>
                                    <th>Penyedia</th>
                                    <th>Status</th>
                                    <th>Tanggal Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jasaTerbaru as $jasa)
                                <tr>
                                    <td>
                                        @if($jasa->primaryFoto)
                                            <img src="{{ asset('storage/' . $jasa->primaryFoto->path_file) }}" 
                                                 alt="{{ $jasa->nama_jasa }}" 
                                                 class="rounded" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($jasa->nama_jasa, 30) }}</strong>
                                    </td>
                                    <td>{{ $jasa->user->name }}</td>
                                    <td>
                                        <span class="badge {{ $jasa->status_badge_class }}">
                                            {{ $jasa->status_text }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $jasa->updated_at->diffForHumans() }}
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.jasa.show', $jasa->id) }}" 
                                           class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($jasaPerluVerifikasi->count() == 0 && $jasaTerbaru->count() == 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada jasa yang terdaftar</h5>
                    <p class="text-muted">Menunggu penyedia jasa mendaftarkan jasa mereka.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui Jasa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menyetujui jasa ini?</p>
                <div class="mb-3">
                    <label for="approve_keterangan" class="form-label">Keterangan (Opsional)</label>
                    <textarea class="form-control" id="approve_keterangan" rows="3" 
                              placeholder="Tambahkan keterangan jika diperlukan"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="approveForm" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="keterangan" id="approve_keterangan_input">
                    <button type="submit" class="btn btn-success">Setujui</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quick Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Jasa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menolak jasa ini?</p>
                <div class="mb-3">
                    <label for="reject_keterangan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="reject_keterangan" rows="3" 
                              placeholder="Jelaskan alasan penolakan" required></textarea>
                    <div class="form-text">Alasan ini akan dikirim ke penyedia jasa</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="rejectForm" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="keterangan" id="reject_keterangan_input">
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function approveJasa(id) {
    const approveForm = document.getElementById('approveForm');
    approveForm.action = `{{ route('admin.jasa.approve', '') }}/${id}`;
    
    const approveModal = new bootstrap.Modal(document.getElementById('approveModal'));
    approveModal.show();
    
    // Update hidden input when modal is shown
    document.getElementById('approveModal').addEventListener('shown.bs.modal', function () {
        document.getElementById('approve_keterangan_input').value = document.getElementById('approve_keterangan').value;
    });
    
    // Update hidden input when textarea changes
    document.getElementById('approve_keterangan').addEventListener('input', function() {
        document.getElementById('approve_keterangan_input').value = this.value;
    });
}

function rejectJasa(id) {
    const rejectForm = document.getElementById('rejectForm');
    rejectForm.action = `{{ route('admin.jasa.reject', '') }}/${id}`;
    
    const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
    rejectModal.show();
    
    // Update hidden input when modal is shown
    document.getElementById('rejectModal').addEventListener('shown.bs.modal', function () {
        document.getElementById('reject_keterangan_input').value = document.getElementById('reject_keterangan').value;
    });
    
    // Update hidden input when textarea changes
    document.getElementById('reject_keterangan').addEventListener('input', function() {
        document.getElementById('reject_keterangan_input').value = this.value;
    });
}
</script>
@endsection
