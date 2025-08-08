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
                                            <img src="{{ asset('storage/' . $submission->foto) }}" 
                                                 class="rounded shadow-sm" 
                                                 width="80" 
                                                 height="80"
                                                 alt="Foto Submission" 
                                                 style="object-fit: cover; border: 1px solid #ddd;">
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
                                                    <i class="fas fa-check me-1"></i>Setujui
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectSubmission({{ $submission->id }})">
                                                    <i class="fas fa-times me-1"></i>Tolak
                                                </button>
                                                <button type="button" class="btn btn-sm btn-info" onclick="viewSubmission({{ $submission->id }})">
                                                    <i class="fas fa-eye me-1"></i>Detail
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
                                    <th>Penyedia Jasa</th>
                                    <th>Nama</th>
                                    <th>Tipe</th>
                                    <th>Foto</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Harga</th>
                                    <th width="250px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($akomodasis))
                                    @forelse($akomodasis as $akomodasi)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $akomodasi->user->name ?? 'Admin' }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $akomodasi->user->email ?? 'admin@email.com' }}</small>
                                            </div>
                                        </td>
                                        <td class="fw-bold">{{ $akomodasi->nama }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $akomodasi->tipe }}</span></td>
                                        <td>
                                            @if($akomodasi->foto)
                                            @php
                                                $fotoUrl = asset('storage/' . $akomodasi->foto);
                                            @endphp
                                            <img src="{{ $fotoUrl }}" 
                                                 class="rounded shadow-sm" 
                                                 width="100" 
                                                 height="100"
                                                 alt="Foto {{ $akomodasi->nama }}" 
                                                 style="object-fit: cover; border: 1px solid #ddd;"
                                                 onerror="console.log('Error loading image: {{ $fotoUrl }}'); this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                            <span class="badge bg-secondary" style="display: none;">Foto tidak ditemukan</span>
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
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <a href="#" class="btn btn-sm btn-success">
                                                    <i class="fas fa-list me-1"></i>Pesanan
                                                </a>
                                                <a href="{{ route('admin.pembayaran.index', $akomodasi->id) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-credit-card me-1"></i>Pembayaran
                                                </a>
                                                <form action="{{ route('admin.akomodasi.destroy', $akomodasi->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus akomodasi {{ $akomodasi->nama }}?')">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="fas fa-folder-open me-2"></i>Belum ada akomodasi yang disetujui
                                        </td>
                                    </tr>
                                    @endforelse
                                @else
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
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

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Submission Akomodasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="detailContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Data submissions untuk JavaScript
const submissionsData = {
    @if(isset($submissions))
        @foreach($submissions as $submission)
        {{ $submission->id }}: {
            id: {{ $submission->id }},
            nama: "{{ $submission->nama }}",
            tipe: "{{ $submission->tipe }}",
            deskripsi: "{{ $submission->deskripsi }}",
            alamat: "{{ $submission->alamat }}",
            harga: {{ $submission->harga }},
            kapasitas: {{ $submission->kapasitas }},
            telepon: "{{ $submission->telepon }}",
            fasilitas: "{{ $submission->fasilitas }}",
            foto: "{{ $submission->foto }}",
            status: "{{ $submission->status }}",
            user_name: "{{ $submission->user->name }}",
            user_email: "{{ $submission->user->email }}",
            jenis_penginapan: "{{ $submission->jenis_penginapan }}",
            kamar_tersedia: {{ $submission->kamar_tersedia ?? 'null' }},
            jenis_kendaraan: "{{ $submission->jenis_kendaraan }}",
            unit_tersedia: {{ $submission->unit_tersedia ?? 'null' }},
            created_at: "{{ $submission->created_at->format('d/m/Y H:i') }}",
            reviewed_at: "{{ $submission->reviewed_at ? $submission->reviewed_at->format('d/m/Y H:i') : '' }}",
            rejection_reason: "{{ $submission->rejection_reason }}"
        },
        @endforeach
    @endif
};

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
    const submission = submissionsData[id];
    if (!submission) {
        alert('Data submission tidak ditemukan');
        return;
    }
    
    const detailContent = document.getElementById('detailContent');
    
    let specificFields = '';
    if (submission.tipe === 'Penginapan') {
        specificFields = `
            <div class="col-md-6">
                <strong>Jenis Penginapan:</strong>
                <p>${submission.jenis_penginapan || '-'}</p>
            </div>
            <div class="col-md-6">
                <strong>Kamar Tersedia:</strong>
                <p>${submission.kamar_tersedia || '-'} kamar</p>
            </div>
        `;
    } else if (submission.tipe === 'Kendaraan') {
        specificFields = `
            <div class="col-md-6">
                <strong>Jenis Kendaraan:</strong>
                <p>${submission.jenis_kendaraan || '-'}</p>
            </div>
            <div class="col-md-6">
                <strong>Unit Tersedia:</strong>
                <p>${submission.unit_tersedia || '-'} unit</p>
            </div>
        `;
    }
    
    detailContent.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Nama Akomodasi:</strong>
                        <p>${submission.nama}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Tipe:</strong>
                        <p><span class="badge bg-info">${submission.tipe}</span></p>
                    </div>
                    <div class="col-12">
                        <strong>Deskripsi:</strong>
                        <p>${submission.deskripsi}</p>
                    </div>
                    <div class="col-12">
                        <strong>Alamat:</strong>
                        <p><i class="fas fa-map-marker-alt text-danger me-1"></i>${submission.alamat}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Harga:</strong>
                        <p class="text-primary fw-bold">Rp ${submission.harga.toLocaleString('id-ID')}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Kapasitas:</strong>
                        <p>${submission.kapasitas} orang</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Telepon:</strong>
                        <p><i class="fas fa-phone text-success me-1"></i>${submission.telepon}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <p><span class="badge ${submission.status === 'pending' ? 'bg-warning text-dark' : submission.status === 'approved' ? 'bg-success' : 'bg-danger'}">${submission.status === 'pending' ? 'Menunggu' : submission.status === 'approved' ? 'Disetujui' : 'Ditolak'}</span></p>
                    </div>
                    ${specificFields}
                    <div class="col-12">
                        <strong>Fasilitas:</strong>
                        <p>${submission.fasilitas || '-'}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <strong>Foto:</strong>
                ${submission.foto ? 
                    `<img src="{{ asset('storage/') }}/${submission.foto}" class="img-fluid rounded shadow-sm mt-2" alt="Foto Akomodasi" style="max-height: 200px; object-fit: cover;">` 
                    : '<p class="text-muted">Tidak ada foto</p>'
                }
                
                <div class="mt-3">
                    <strong>Penyedia Jasa:</strong>
                    <p class="mb-1">${submission.user_name}</p>
                    <small class="text-muted">${submission.user_email}</small>
                </div>
                
                <div class="mt-3">
                    <strong>Tanggal Submit:</strong>
                    <p>${submission.created_at}</p>
                </div>
                
                ${submission.reviewed_at ? `
                <div class="mt-2">
                    <strong>Tanggal Review:</strong>
                    <p>${submission.reviewed_at}</p>
                </div>
                ` : ''}
                
                ${submission.rejection_reason ? `
                <div class="mt-2">
                    <strong>Alasan Penolakan:</strong>
                    <p class="text-danger">${submission.rejection_reason}</p>
                </div>
                ` : ''}
            </div>
        </div>
    `;
    
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}
</script>
@endsection
