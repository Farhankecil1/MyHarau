@extends('layouts.app')

@section('title', 'Detail Jasa - ' . $jasa->nama_jasa)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-6 d-flex align-items-center">
                            <h6 class="mb-0">Detail Jasa</h6>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('admin.jasa.verifikasi') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Verifikasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Detail Jasa -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Informasi Jasa</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nama Jasa:</strong>
                            <p>{{ $jasa->nama_jasa }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Kategori:</strong>
                            <p><span class="badge bg-secondary">{{ $jasa->kategori }}</span></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Harga:</strong>
                            <p class="text-success h5">{{ $jasa->formatted_harga }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status Verifikasi:</strong>
                            <p>
                                <span class="badge {{ $jasa->status_badge_class }} fs-6">
                                    {{ $jasa->status_text }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Deskripsi:</strong>
                        <div class="mt-2 p-3 bg-light rounded">
                            {!! nl2br(e($jasa->deskripsi)) !!}
                        </div>
                    </div>

                    @if($jasa->keterangan_admin)
                        <div class="mb-3">
                            <strong>Keterangan Admin:</strong>
                            <div class="mt-2 p-3 {{ $jasa->status_verifikasi === 'ditolak' ? 'bg-danger' : 'bg-success' }} bg-opacity-10 rounded">
                                <i class="fas fa-{{ $jasa->status_verifikasi === 'ditolak' ? 'exclamation-triangle text-danger' : 'check-circle text-success' }}"></i>
                                {{ $jasa->keterangan_admin }}
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Tanggal Dibuat:</strong>
                            <p>{{ $jasa->created_at->format('d F Y, H:i') }} WIB</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Terakhir Diupdate:</strong>
                            <p>{{ $jasa->updated_at->format('d F Y, H:i') }} WIB</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Foto Jasa -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Foto Jasa ({{ $jasa->fotos->count() }} foto)</h6>
                </div>
                <div class="card-body">
                    @if($jasa->fotos->count() > 0)
                        <div class="row">
                            @foreach($jasa->fotos as $index => $foto)
                                <div class="col-md-4 mb-3">
                                    <div class="position-relative">
                                        <img src="{{ asset('storage/' . $foto->path_file) }}" 
                                             alt="Foto {{ $index + 1 }}" 
                                             class="img-fluid rounded shadow"
                                             style="height: 200px; width: 100%; object-fit: cover; cursor: pointer;"
                                             onclick="showImageModal('{{ asset('storage/' . $foto->path_file) }}', '{{ $jasa->nama_jasa }} - Foto {{ $index + 1 }}')">
                                        @if($foto->is_primary)
                                            <span class="position-absolute top-0 start-0 m-2 badge bg-primary">
                                                Foto Utama
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada foto untuk jasa ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Penyedia & Aksi -->
        <div class="col-md-4">
            <!-- Info Penyedia -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Informasi Penyedia Jasa</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-xl mx-auto mb-3">
                            <img src="{{ $jasa->user->avatar ? asset('storage/' . $jasa->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($jasa->user->name) . '&background=6366f1&color=ffffff' }}" 
                                 alt="{{ $jasa->user->name }}" 
                                 class="rounded-circle" 
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <h6 class="mb-1">{{ $jasa->user->name }}</h6>
                        <p class="text-muted small mb-0">{{ $jasa->user->email }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Status Akun:</strong>
                        <br>
                        <span class="badge bg-info">{{ ucfirst($jasa->user->status) }}</span>
                    </div>

                    @if($jasa->user->phone)
                        <div class="mb-3">
                            <strong>Nomor Telepon:</strong>
                            <br>{{ $jasa->user->phone }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <strong>Bergabung:</strong>
                        <br>{{ $jasa->user->created_at->format('d F Y') }}
                    </div>

                    <div class="mb-3">
                        <strong>Total Jasa:</strong>
                        <br>{{ $jasa->user->jasaPenyedia->count() }} jasa terdaftar
                    </div>

                    <hr>

                    <div class="d-grid gap-2">
                        <a href="mailto:{{ $jasa->user->email }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-envelope"></i> Kirim Email
                        </a>
                        @if($jasa->user->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $jasa->user->phone) }}" 
                               target="_blank" class="btn btn-outline-success btn-sm">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Aksi Verifikasi -->
            @if($jasa->status_verifikasi === 'pending')
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Aksi Verifikasi</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" 
                                    class="btn btn-success" 
                                    onclick="approveJasa({{ $jasa->id }})">
                                <i class="fas fa-check"></i> Setujui Jasa
                            </button>
                            <button type="button" 
                                    class="btn btn-danger" 
                                    onclick="rejectJasa({{ $jasa->id }})">
                                <i class="fas fa-times"></i> Tolak Jasa
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Status Verifikasi</h6>
                    </div>
                    <div class="card-body text-center">
                        <i class="fas fa-{{ $jasa->status_verifikasi === 'disetujui' ? 'check-circle text-success' : 'times-circle text-danger' }} fa-3x mb-3"></i>
                        <h6>Jasa {{ $jasa->status_text }}</h6>
                        @if($jasa->updated_at != $jasa->created_at)
                            <small class="text-muted">
                                Diperbarui: {{ $jasa->updated_at->format('d/m/Y H:i') }}
                            </small>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Riwayat Aktivitas -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Riwayat Aktivitas</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Jasa Didaftarkan</h6>
                                <p class="timeline-description">
                                    {{ $jasa->created_at->format('d F Y, H:i') }}
                                </p>
                            </div>
                        </div>

                        @if($jasa->status_verifikasi !== 'pending')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $jasa->status_verifikasi === 'disetujui' ? 'success' : 'danger' }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Jasa {{ $jasa->status_text }}</h6>
                                    <p class="timeline-description">
                                        {{ $jasa->updated_at->format('d F Y, H:i') }}
                                        @if($jasa->keterangan_admin)
                                            <br><em>"{{ $jasa->keterangan_admin }}"</em>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Foto Jasa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui Jasa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menyetujui jasa <strong>"{{ $jasa->nama_jasa }}"</strong>?</p>
                <div class="mb-3">
                    <label for="approve_keterangan" class="form-label">Keterangan (Opsional)</label>
                    <textarea class="form-control" id="approve_keterangan" rows="3" 
                              placeholder="Tambahkan keterangan jika diperlukan"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="approveForm" method="POST" action="{{ route('admin.jasa.approve', $jasa->id) }}" style="display: inline;">
                    @csrf
                    <input type="hidden" name="keterangan" id="approve_keterangan_input">
                    <button type="submit" class="btn btn-success">Setujui</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Jasa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menolak jasa <strong>"{{ $jasa->nama_jasa }}"</strong>?</p>
                <div class="mb-3">
                    <label for="reject_keterangan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="reject_keterangan" rows="3" 
                              placeholder="Jelaskan alasan penolakan" required></textarea>
                    <div class="form-text">Alasan ini akan dikirim ke penyedia jasa</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="rejectForm" method="POST" action="{{ route('admin.jasa.reject', $jasa->id) }}" style="display: inline;">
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
function showImageModal(imageSrc, imageTitle) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalLabel').textContent = imageTitle;
    const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}

function approveJasa(id) {
    const approveModal = new bootstrap.Modal(document.getElementById('approveModal'));
    approveModal.show();
    
    // Update hidden input when textarea changes
    document.getElementById('approve_keterangan').addEventListener('input', function() {
        document.getElementById('approve_keterangan_input').value = this.value;
    });
}

function rejectJasa(id) {
    const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
    rejectModal.show();
    
    // Update hidden input when textarea changes
    document.getElementById('reject_keterangan').addEventListener('input', function() {
        document.getElementById('reject_keterangan_input').value = this.value;
    });
}

// Form validation for reject
document.getElementById('rejectForm').addEventListener('submit', function(e) {
    const keterangan = document.getElementById('reject_keterangan').value.trim();
    if (!keterangan) {
        e.preventDefault();
        alert('Alasan penolakan wajib diisi.');
        document.getElementById('reject_keterangan').focus();
    }
});
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    height: 100%;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 5px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
}

.timeline-description {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 0;
}

.avatar-xl {
    width: 80px;
    height: 80px;
}
</style>
@endsection
