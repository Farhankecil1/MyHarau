@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark"><i class="fas fa-hotel me-2"></i>Kelola Akomodasi</h2>
        </div>
        <div class="col-md-6 text-md-end">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="akomodasiTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="submissions-tab" data-bs-toggle="tab" data-bs-target="#submissions" type="button" role="tab">
                <i class="fas fa-clock me-2"></i>Menunggu Persetujuan 
                <span class="badge bg-warning text-dark ms-1">{{ isset($submissions) ? $submissions->where('status', 'pending')->count() : 0 }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab">
                <i class="fas fa-check-circle me-2"></i>Akomodasi Aktif 
                <span class="badge bg-success ms-1">{{ isset($akomodasis) ? $akomodasis->count() : 0 }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="akomodasiTabsContent">
        <!-- Tab: Submissions -->
        <div class="tab-pane fade show active" id="submissions" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-dark">Submission Menunggu Persetujuan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Penyedia Jasa</th>
                                    <th>Nama Akomodasi</th>
                                    <th>Tipe</th>
                                    <th>Foto</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th width="200px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($submissions))
                                    @forelse($submissions as $submission)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $submission->user->name }}</strong><br>
                                                <small class="text-muted">{{ $submission->user->email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <strong>{{ $submission->nama }}</strong><br>
                                            <small class="text-muted">{{ Str::limit($submission->deskripsi, 50) }}</small>
                                        </td>
                                        <td><span class="badge bg-info">{{ $submission->tipe }}</span></td>
                                        <td>
                                            @if($submission->foto)
                                            <img src="{{ asset('storage/' . $submission->foto) }}" class="img-thumbnail" width="80" alt="Foto">
                                            @else
                                            <span class="badge bg-secondary">Tidak ada foto</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-primary">Rp {{ number_format($submission->harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($submission->status === 'pending')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($submission->status === 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                            @else
                                            <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->status === 'pending')
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-success" onclick="approveSubmission({{ $submission->id }})">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectSubmission({{ $submission->id }})">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-info" onclick="viewSubmission({{ $submission->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @else
                                            <span class="text-muted">
                                                {{ $submission->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                                @if($submission->reviewed_at)
                                                <br><small>{{ $submission->reviewed_at->format('d/m/Y H:i') }}</small>
                                                @endif
                                            </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="fas fa-folder-open me-2"></i>Belum ada submission
                                        </td>
                                    </tr>
                                    @endforelse
                                @else
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-folder-open me-2"></i>Data submissions tidak ditemukan
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Approved Akomodasi -->
        <div class="tab-pane fade" id="approved" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-dark">Akomodasi yang Sudah Disetujui</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Tipe</th>
                                    <th>Foto</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($akomodasis))
                                    @forelse($akomodasis as $akomodasi)
                                    <tr>
                                        <td class="fw-bold">{{ $akomodasi->nama }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $akomodasi->tipe }}</span></td>
                                        <td>
                                            @if($akomodasi->foto)
                                            <img src="{{ asset('storage/' . $akomodasi->foto) }}" class="img-thumbnail" width="100" alt="Foto {{ $akomodasi->nama }}">
                                            @else
                                            <span class="badge bg-secondary">Tidak ada foto</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $akomodasi->alamat }}</small>
                                        </td>
                                        <td><i class="fas fa-phone text-success me-1"></i>{{ $akomodasi->telepon }}</td>
                                        <td class="fw-bold text-primary">Rp {{ number_format($akomodasi->harga, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.akomodasi.edit', $akomodasi->id) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.akomodasi.destroy', $akomodasi->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus akomodasi {{ $akomodasi->nama }}?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="fas fa-folder-open me-2"></i>Belum ada akomodasi yang disetujui
                                        </td>
                                    </tr>
                                    @endforelse
                                @else
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-folder-open me-2"></i>Data akomodasis tidak ditemukan
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Approve -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui Submission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menyetujui submission ini? Data akan dipublikasikan sebagai akomodasi aktif.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="approveForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">Ya, Setujui</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Submission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Submission</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function approveSubmission(id) {
    document.getElementById('approveForm').action = '{{ url("admin/akomodasi-submissions") }}/' + id + '/approve';
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function rejectSubmission(id) {
    document.getElementById('rejectForm').action = '{{ url("admin/akomodasi-submissions") }}/' + id + '/reject';
    document.getElementById('rejection_reason').value = '';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function viewSubmission(id) {
    alert('Detail submission ID: ' + id);
}
</script>
@endsection
