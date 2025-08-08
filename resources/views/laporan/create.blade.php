@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Buat Laporan Baru - {{ ucfirst(request('tujuan')) }}</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="tujuan" value="{{ request('tujuan') }}">

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Laporan</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                         <div class="mb-3">
                        <label for="email" class="form-label">Email <small class="text-muted">(Opsional)</small></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Email akan digunakan untuk mengirimkan update status laporan Anda.</div>
                    </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori Laporan</label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                <option value="" selected disabled>Pilih kategori laporan</option>
                                @if(request('tujuan') == 'pengelola')
                                    <option value="Fasilitas" {{ old('kategori') == 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                                    <option value="Kebersihan" {{ old('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                    <option value="Pelayanan" {{ old('kategori') == 'Pelayanan' ? 'selected' : '' }}>Pelayanan</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                @elseif(request('tujuan') == 'polsek')
                                    <option value="Kriminal" {{ old('kategori') == 'Kriminal' ? 'selected' : '' }}>Kriminal</option>
                                    <option value="Gangguan Ketertiban" {{ old('kategori') == 'Gangguan Ketertiban' ? 'selected' : '' }}>Gangguan Ketertiban</option>
                                    <option value="Kecelakaan" {{ old('kategori') == 'Kecelakaan' ? 'selected' : '' }}>Kecelakaan</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                @elseif(request('tujuan') == 'puskesmas')
                                    <option value="Sakit Mendadak" {{ old('kategori') == 'Sakit Mendadak' ? 'selected' : '' }}>Sakit Mendadak</option>
                                    <option value="Kecelakaan" {{ old('kategori') == 'Kecelakaan' ? 'selected' : '' }}>Kecelakaan</option>
                                    <option value="Wabah Penyakit" {{ old('kategori') == 'Wabah Penyakit' ? 'selected' : '' }}>Wabah Penyakit</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                @elseif(request('tujuan') == 'pemadam')
                                    <option value="Kebakaran" {{ old('kategori') == 'Kebakaran' ? 'selected' : '' }}>Kebakaran</option>
                                    <option value="Risiko Kebakaran" {{ old('kategori') == 'Risiko Kebakaran' ? 'selected' : '' }}>Risiko Kebakaran</option>
                                    <option value="Hewan Berbahaya" {{ old('kategori') == 'Hewan Berbahaya' ? 'selected' : '' }}>Hewan Berbahaya</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                @endif
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal Kejadian</label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal') ?? date('Y-m-d') }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" required>
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Laporan</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="foto" class="form-label">Upload Foto (Opsional)</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tingkat_urgency" class="form-label">Tingkat Urgency</label>
                            <select class="form-select @error('tingkat_urgency') is-invalid @enderror" id="tingkat_urgency" name="tingkat_urgency" required>
                                <option value="" selected disabled>Pilih tingkat urgency</option>
                                <option value="Rendah" {{ old('tingkat_urgency') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="Sedang" {{ old('tingkat_urgency') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="Tinggi" {{ old('tingkat_urgency') == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                                <option value="Darurat" {{ old('tingkat_urgency') == 'Darurat' ? 'selected' : '' }}>Darurat</option>
                            </select>
                            @error('tingkat_urgency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('laporan.pilih') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection