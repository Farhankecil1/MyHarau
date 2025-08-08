@extends('penyedia-jasa.layouts.form')

@section('title', 'Daftar Akomodasi Anda')

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h4 class="mb-0">
            <i class="fas fa-hotel"></i> Daftarkan Akomodasi Anda
        </h4>
    </div>
    
    <div class="card-body">
        <form method="POST" action="{{ route('penyedia-jasa.akomodasi.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Informasi Dasar -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle text-primary"></i> Informasi Dasar
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama') }}" 
                                           required
                                           placeholder="Contoh: Villa Bunga Melati">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipe" class="form-label">Tipe <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tipe') is-invalid @enderror" 
                                            id="tipe" 
                                            name="tipe" 
                                            required>
                                        <option value="">Pilih Tipe</option>
                                        <option value="Penginapan" {{ old('tipe') == 'Penginapan' ? 'selected' : '' }}>Penginapan</option>
                                        <option value="Kendaraan" {{ old('tipe') == 'Kendaraan' ? 'selected' : '' }}>Kendaraan</option>
                                    </select>
                                    @error('tipe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                              id="deskripsi" 
                                              name="deskripsi" 
                                              rows="4" 
                                              required
                                              placeholder="Jelaskan fasilitas dan keunggulan">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" 
                                              name="alamat" 
                                              rows="3" 
                                              required
                                              placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Detail Berdasarkan Tipe -->
                        <div class="row mb-4" id="detail-penginapan" style="display: none;">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-bed text-success"></i> Detail Penginapan
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_penginapan" class="form-label">Jenis Penginapan</label>
                                    <select class="form-select @error('jenis_penginapan') is-invalid @enderror" 
                                            id="jenis_penginapan" 
                                            name="jenis_penginapan">
                                        <option value="">Pilih Jenis</option>
                                        <option value="Hotel" {{ old('jenis_penginapan') == 'Hotel' ? 'selected' : '' }}>Hotel</option>
                                        <option value="Homestay" {{ old('jenis_penginapan') == 'Homestay' ? 'selected' : '' }}>Homestay</option>
                                        <option value="Villa" {{ old('jenis_penginapan') == 'Villa' ? 'selected' : '' }}>Villa</option>
                                        <option value="Guest House" {{ old('jenis_penginapan') == 'Guest House' ? 'selected' : '' }}>Guest House</option>
                                    </select>
                                    @error('jenis_penginapan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kamar_tersedia" class="form-label">Kamar Tersedia</label>
                                    <input type="number" 
                                           class="form-control @error('kamar_tersedia') is-invalid @enderror" 
                                           id="kamar_tersedia" 
                                           name="kamar_tersedia" 
                                           value="{{ old('kamar_tersedia') }}" 
                                           min="1"
                                           placeholder="5">
                                    @error('kamar_tersedia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4" id="detail-kendaraan" style="display: none;">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-car text-info"></i> Detail Kendaraan
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jenis_kendaraan" class="form-label">Jenis Kendaraan</label>
                                    <select class="form-select @error('jenis_kendaraan') is-invalid @enderror" 
                                            id="jenis_kendaraan" 
                                            name="jenis_kendaraan">
                                        <option value="">Pilih Jenis</option>
                                        <option value="Motor" {{ old('jenis_kendaraan') == 'Motor' ? 'selected' : '' }}>Motor</option>
                                        <option value="Mobil" {{ old('jenis_kendaraan') == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                        <option value="Bus" {{ old('jenis_kendaraan') == 'Bus' ? 'selected' : '' }}>Bus</option>
                                        <option value="Truck" {{ old('jenis_kendaraan') == 'Truck' ? 'selected' : '' }}>Truck</option>
                                    </select>
                                    @error('jenis_kendaraan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="unit_tersedia" class="form-label">Unit Tersedia</label>
                                    <input type="number" 
                                           class="form-control @error('unit_tersedia') is-invalid @enderror" 
                                           id="unit_tersedia" 
                                           name="unit_tersedia" 
                                           value="{{ old('unit_tersedia') }}" 
                                           min="1"
                                           placeholder="3">
                                    @error('unit_tersedia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Harga dan Kontak -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-money-bill-wave text-warning"></i> Harga dan Kontak
                                </h5>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" 
                                               class="form-control @error('harga') is-invalid @enderror" 
                                               id="harga" 
                                               name="harga" 
                                               value="{{ old('harga') }}" 
                                               required
                                               min="0"
                                               placeholder="500000">
                                    </div>
                                    @error('harga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="kapasitas" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('kapasitas') is-invalid @enderror" 
                                           id="kapasitas" 
                                           name="kapasitas" 
                                           value="{{ old('kapasitas') }}" 
                                           required
                                           min="1"
                                           placeholder="4">
                                    @error('kapasitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('telepon') is-invalid @enderror" 
                                           id="telepon" 
                                           name="telepon" 
                                           value="{{ old('telepon') }}" 
                                           required
                                           placeholder="081234567890">
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Fasilitas -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-star text-info"></i> Fasilitas
                                </h5>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="fasilitas" class="form-label">Fasilitas yang Tersedia</label>
                                    <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                                              id="fasilitas" 
                                              name="fasilitas" 
                                              rows="4"
                                              placeholder="Contoh: WiFi gratis, AC, TV, dll">{{ old('fasilitas') }}</textarea>
                                    @error('fasilitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Foto -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-camera text-secondary"></i> Foto Akomodasi
                                </h5>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Upload Foto <span class="text-danger">*</span></label>
                                    <input type="file" 
                                           class="form-control @error('foto') is-invalid @enderror" 
                                           id="foto" 
                                           name="foto" 
                                           accept="image/*"
                                           required>
                                    <div class="form-text">Pilih 1 foto utama. Format: JPG, PNG. Maksimal 2MB</div>
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <!-- Preview -->
                                    <div id="fotoPreview" class="mt-2" style="display: none;">
                                        <img id="previewImage" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save"></i> Daftarkan Akomodasi
                                    </button>
                                </div>
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Data akan diverifikasi oleh admin sebelum ditampilkan
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tipeSelect = document.getElementById('tipe');
    const detailPenginapan = document.getElementById('detail-penginapan');
    const detailKendaraan = document.getElementById('detail-kendaraan');
    
    // Initial state
    toggleTipeDetail();
    
    // Listen for changes
    tipeSelect.addEventListener('change', toggleTipeDetail);
    
    function toggleTipeDetail() {
        const selectedTipe = tipeSelect.value;
        
        if (selectedTipe === 'Penginapan') {
            detailPenginapan.style.display = 'block';
            detailKendaraan.style.display = 'none';
            
            // Set required for penginapan fields
            document.getElementById('jenis_penginapan').setAttribute('required', 'required');
            document.getElementById('kamar_tersedia').setAttribute('required', 'required');
            
            // Remove required for kendaraan fields
            document.getElementById('jenis_kendaraan').removeAttribute('required');
            document.getElementById('unit_tersedia').removeAttribute('required');
            
        } else if (selectedTipe === 'Kendaraan') {
            detailPenginapan.style.display = 'none';
            detailKendaraan.style.display = 'block';
            
            // Set required for kendaraan fields
            document.getElementById('jenis_kendaraan').setAttribute('required', 'required');
            document.getElementById('unit_tersedia').setAttribute('required', 'required');
            
            // Remove required for penginapan fields
            document.getElementById('jenis_penginapan').removeAttribute('required');
            document.getElementById('kamar_tersedia').removeAttribute('required');
            
        } else {
            detailPenginapan.style.display = 'none';
            detailKendaraan.style.display = 'none';
            
            // Remove all required
            document.getElementById('jenis_penginapan').removeAttribute('required');
            document.getElementById('kamar_tersedia').removeAttribute('required');
            document.getElementById('jenis_kendaraan').removeAttribute('required');
            document.getElementById('unit_tersedia').removeAttribute('required');
        }
    }
    
    // Preview foto
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('fotoPreview');
        const previewImage = document.getElementById('previewImage');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
            console.log('File terpilih:', file.name);
        } else {
            preview.style.display = 'none';
        }
    });
    
    // Format input harga
    document.getElementById('harga').addEventListener('input', function(e) {
        // Remove non-numeric characters
        this.value = this.value.replace(/[^0-9]/g, '');
    });
});
</script>
@endsection
