@extends('layouts.app')

@section('title', 'Verifikasi Jasa Penyedia')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <h6 class="mb-0">Verifikasi Jasa Penyedia</h6>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.jasa.verifikasi') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="search" class="form-label">Pencarian</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Cari nama jasa, deskripsi, atau penyedia...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    @if(request()->hasAny(['status', 'kategori', 'search']))
                        <div class="mt-3">
                            <a href="{{ route('admin.jasa.verifikasi') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-times"></i> Reset Filter
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if($jasa->where('status_verifikasi', 'pending')->count() > 0)
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form id="bulkActionForm" method="POST" action="{{ route('admin.jasa.bulk-action') }}">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Aksi Massal untuk yang Dipilih:</label>
                                <select class="form-select" name="action" required>
                                    <option value="">Pilih Aksi</option>
                                    <option value="approve">Setujui Semua</option>
                                    <option value="reject">Tolak Semua</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Keterangan (Wajib untuk penolakan)</label>
                                <input type="text" class="form-control" name="keterangan" 
                                       placeholder="Keterangan untuk aksi massal">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-warning btn-sm" disabled id="bulkActionBtn">
                                    <i class="fas fa-bolt"></i> Jalankan Aksi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Table Jasa -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($jasa->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped" id="jasaTable">
                                <thead>
                                    <tr>
                                        @if($jasa->where('status_verifikasi', 'pending')->count() > 0)
                                        <th>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="selectAll">
                                                <label class="form-check-label" for="selectAll">
                                                    Semua
                                                </label>
                                            </div>
                                        </th>
                                        @endif
                                        <th>Foto</th>
                                        <th>Nama Jasa</th>
                                        <th>Penyedia</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jasa as $item)
                                        <tr>
                                            @if($jasa->where('status_verifikasi', 'pending')->count() > 0)
                                            <td>
                                                @if($item->status_verifikasi === 'pending')
                                                    <div class="form-check">
                                                        <input class="form-check-input jasa-checkbox" 
                                                               type="checkbox" 
                                                               name="jasa_ids[]" 
                                                               value="{{ $item->id }}"
                                                               form="bulkActionForm">
                                                    </div>
                                                @endif
                                            </td>
                                            @endif
                                            <td>
                                                @if($item->primaryFoto)
                                                    <img src="{{ asset('storage/' . $item->primaryFoto->path_file) }}" 
                                                         alt="{{ $item->nama_jasa }}" 
                                                         class="rounded" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 60px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $item->nama_jasa }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ Str::limit($item->deskripsi, 50) }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $item->user->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $item->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $item->kategori }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ $item->formatted_harga }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge {{ $item->status_badge_class }}">
                                                    {{ $item->status_text }}
                                                </span>
                                                @if($item->status_verifikasi === 'ditolak' && $item->keterangan_admin)
                                                    <br>
                                                    <small class="text-danger">
                                                        <i class="fas fa-info-circle"></i> 
                                                        {{ Str::limit($item->keterangan_admin, 30) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.jasa.show', $item->id) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if($item->status_verifikasi === 'pending')
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-success" 
                                                                onclick="approveJasa({{ $item->id }})" 
                                                                title="Setujui">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                onclick="rejectJasa({{ $item->id }})" 
                                                                title="Tolak">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $jasa->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada jasa ditemukan</h5>
                            <p class="text-muted mb-4">
                                @if(request()->hasAny(['status', 'kategori', 'search']))
                                    Coba ubah filter pencarian atau 
                                    <a href="{{ route('admin.jasa.verifikasi') }}">reset filter</a>
                                @else
                                    Belum ada penyedia jasa yang mendaftarkan jasa.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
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
// Select All functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.jasa-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateBulkActionButton();
});

// Individual checkbox functionality
document.querySelectorAll('.jasa-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        updateBulkActionButton();
        
        // Update select all checkbox
        const allCheckboxes = document.querySelectorAll('.jasa-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.jasa-checkbox:checked');
        document.getElementById('selectAll').checked = allCheckboxes.length === checkedCheckboxes.length;
    });
});

function updateBulkActionButton() {
    const checkedCheckboxes = document.querySelectorAll('.jasa-checkbox:checked');
    const bulkActionBtn = document.getElementById('bulkActionBtn');
    bulkActionBtn.disabled = checkedCheckboxes.length === 0;
}

function approveJasa(id) {
    const approveForm = document.getElementById('approveForm');
    approveForm.action = `{{ route('admin.jasa.approve', '') }}/${id}`;
    
    const approveModal = new bootstrap.Modal(document.getElementById('approveModal'));
    approveModal.show();
    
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
    
    // Update hidden input when textarea changes
    document.getElementById('reject_keterangan').addEventListener('input', function() {
        document.getElementById('reject_keterangan_input').value = this.value;
    });
}

// Bulk action form validation
document.getElementById('bulkActionForm').addEventListener('submit', function(e) {
    const action = this.querySelector('select[name="action"]').value;
    const keterangan = this.querySelector('input[name="keterangan"]').value;
    const checkedCheckboxes = document.querySelectorAll('.jasa-checkbox:checked');
    
    if (checkedCheckboxes.length === 0) {
        e.preventDefault();
        alert('Pilih minimal satu jasa untuk diproses.');
        return;
    }
    
    if (action === 'reject' && !keterangan.trim()) {
        e.preventDefault();
        alert('Keterangan wajib diisi untuk penolakan.');
        return;
    }
    
    const confirmMessage = action === 'approve' 
        ? `Setujui ${checkedCheckboxes.length} jasa yang dipilih?`
        : `Tolak ${checkedCheckboxes.length} jasa yang dipilih?`;
        
    if (!confirm(confirmMessage)) {
        e.preventDefault();
    }
});
</script>
@endsection
