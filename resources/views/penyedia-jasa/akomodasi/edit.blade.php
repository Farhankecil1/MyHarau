@extends('penyedia-jasa.layouts.app')

@section('title', 'Edit Akomodasi')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-edit"></i> Edit Akomodasi Anda
                        </h4>
                        <div>
                            <span class="badge bg-{{ $akomodasi->status == 'pending' ? 'warning' : ($akomodasi->status == 'approved' ? 'success' : 'danger') }} me-2">
                                Status: {{ ucfirst($akomodasi->status) }}
                            </span>
                            <form method="POST" action="{{ route('penyedia-jasa.logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle"></i> {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('penyedia-jasa.akomodasi.update', $akomodasi->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Informasi Dasar -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle text-primary"></i> Informasi Dasar
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_akomodasi" class="form-label">Nama Akomodasi <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nama_akomodasi') is-invalid @enderror" 
                                           id="nama_akomodasi" 
                                           name="nama_akomodasi" 
                                           value="{{ old('nama_akomodasi', $akomodasi->nama_akomodasi) }}" 
                                           required>
                                    @error('nama_akomodasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kategori') is-invalid @enderror" 
                                            id="kategori" 
                                            name="kategori" 
                                            required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Hotel" {{ old('kategori', $akomodasi->kategori) == 'Hotel' ? 'selected' : '' }}>Hotel</option>
                                        <option value="Homestay" {{ old('kategori', $akomodasi->kategori) == 'Homestay' ? 'selected' : '' }}>Homestay</option>
                                        <option value="Villa" {{ old('kategori', $akomodasi->kategori) == 'Villa' ? 'selected' : '' }}>Villa</option>
                                        <option value="Penginapan" {{ old('kategori', $akomodasi->kategori) == 'Penginapan' ? 'selected' : '' }}>Penginapan</option>
                                        <option value="Guest House" {{ old('kategori', $akomodasi->kategori) == 'Guest House' ? 'selected' : '' }}>Guest House</option>
                                    </select>
                                    @error('kategori')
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
                                              required>{{ old('deskripsi', $akomodasi->deskripsi) }}</textarea>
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
                                              required>{{ old('alamat', $akomodasi->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Harga dan Kapasitas -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-money-bill-wave text-success"></i> Harga dan Kapasitas
                                </h5>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="harga_per_malam" class="form-label">Harga per Malam <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" 
                                               class="form-control @error('harga_per_malam') is-invalid @enderror" 
                                               id="harga_per_malam" 
                                               name="harga_per_malam" 
                                               value="{{ old('harga_per_malam', $akomodasi->harga_per_malam) }}" 
                                               required
                                               min="0">
                                    </div>
                                    @error('harga_per_malam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="kapasitas_tamu" class="form-label">Kapasitas Tamu <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('kapasitas_tamu') is-invalid @enderror" 
                                           id="kapasitas_tamu" 
                                           name="kapasitas_tamu" 
                                           value="{{ old('kapasitas_tamu', $akomodasi->kapasitas_tamu) }}" 
                                           required
                                           min="1">
                                    @error('kapasitas_tamu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="jumlah_kamar" class="form-label">Jumlah Kamar <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('jumlah_kamar') is-invalid @enderror" 
                                           id="jumlah_kamar" 
                                           name="jumlah_kamar" 
                                           value="{{ old('jumlah_kamar', $akomodasi->jumlah_kamar) }}" 
                                           required
                                           min="1">
                                    @error('jumlah_kamar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Fasilitas -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-star text-warning"></i> Fasilitas
                                </h5>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="fasilitas" class="form-label">Fasilitas yang Tersedia</label>
                                    <textarea class="form-control @error('fasilitas') is-invalid @enderror" 
                                              id="fasilitas" 
                                              name="fasilitas" 
                                              rows="4">{{ old('fasilitas', $akomodasi->fasilitas) }}</textarea>
                                    @error('fasilitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Kontak -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-phone text-info"></i> Informasi Kontak
                                </h5>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="kontak_person" class="form-label">Nama Kontak Person <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('kontak_person') is-invalid @enderror" 
                                           id="kontak_person" 
                                           name="kontak_person" 
                                           value="{{ old('kontak_person', $akomodasi->kontak_person) }}" 
                                           required>
                                    @error('kontak_person')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="nomor_telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nomor_telepon') is-invalid @enderror" 
                                           id="nomor_telepon" 
                                           name="nomor_telepon" 
                                           value="{{ old('nomor_telepon', $akomodasi->nomor_telepon) }}" 
                                           required>
                                    @error('nomor_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="email_kontak" class="form-label">Email Kontak <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           class="form-control @error('email_kontak') is-invalid @enderror" 
                                           id="email_kontak" 
                                           name="email_kontak" 
                                           value="{{ old('email_kontak', $akomodasi->email_kontak) }}" 
                                           required>
                                    @error('email_kontak')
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
                            
                            <!-- Foto Utama Saat Ini -->
                            @if($akomodasi->foto_utama)
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Foto Utama Saat Ini</label>
                                    <div class="border rounded p-2">
                                        <img src="{{ asset('storage/' . $akomodasi->foto_utama) }}" 
                                             alt="Foto Utama" 
                                             class="img-fluid rounded"
                                             style="max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="foto_utama" class="form-label">Ganti Foto Utama</label>
                                    <input type="file" 
                                           class="form-control @error('foto_utama') is-invalid @enderror" 
                                           id="foto_utama" 
                                           name="foto_utama" 
                                           accept="image/*">
                                    <div class="form-text">Kosongkan jika tidak ingin mengganti. Format: JPG, PNG. Maksimal 2MB</div>
                                    @error('foto_utama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Foto Tambahan Saat Ini -->
                            @if($akomodasi->foto_tambahan)
                                @php $fotoTambahan = json_decode($akomodasi->foto_tambahan, true); @endphp
                                @if($fotoTambahan && count($fotoTambahan) > 0)
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Foto Tambahan Saat Ini</label>
                                        <div class="row">
                                            @foreach($fotoTambahan as $foto)
                                            <div class="col-md-3 mb-2">
                                                <img src="{{ asset('storage/' . $foto) }}" 
                                                     alt="Foto Tambahan" 
                                                     class="img-fluid rounded"
                                                     style="height: 150px; object-fit: cover;">
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endif
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="foto_tambahan" class="form-label">Ganti Foto Tambahan</label>
                                    <input type="file" 
                                           class="form-control @error('foto_tambahan') is-invalid @enderror" 
                                           id="foto_tambahan" 
                                           name="foto_tambahan[]" 
                                           accept="image/*"
                                           multiple>
                                    <div class="form-text">Kosongkan jika tidak ingin mengganti. Pilih beberapa foto. Format: JPG, PNG. Maksimal 2MB per foto</div>
                                    @error('foto_tambahan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-map-marker-alt text-danger"></i> Lokasi (Opsional)
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="latitude" class="form-label">Latitude</label>
                                    <input type="number" 
                                           class="form-control @error('latitude') is-invalid @enderror" 
                                           id="latitude" 
                                           name="latitude" 
                                           value="{{ old('latitude', $akomodasi->latitude) }}" 
                                           step="any">
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="longitude" class="form-label">Longitude</label>
                                    <input type="number" 
                                           class="form-control @error('longitude') is-invalid @enderror" 
                                           id="longitude" 
                                           name="longitude" 
                                           value="{{ old('longitude', $akomodasi->longitude) }}" 
                                           step="any">
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-warning btn-lg">
                                        <i class="fas fa-save"></i> Update Akomodasi
                                    </button>
                                </div>
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Perubahan akan diverifikasi kembali oleh admin
                                    </small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
