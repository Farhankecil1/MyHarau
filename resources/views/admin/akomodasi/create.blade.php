@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Tambah Akomodasi</h2>

    <form action="{{ route('admin.akomodasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">  
            <label>Nama Akomodasi</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>

        <div class="mb-3">
            <label>Tipe</label>
            <select name="tipe" class="form-control" required id="tipeSelect">
                <option value="">-- Pilih Tipe --</option>
                <option value="Penginapan" {{ old('tipe') == 'Penginapan' ? 'selected' : '' }}>Penginapan</option>
                <option value="Kendaraan" {{ old('tipe') == 'Kendaraan' ? 'selected' : '' }}>Kendaraan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga') }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}" required>
        </div>

        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required>
        </div>

        {{-- Penginapan --}}
        <div id="penginapanFields" style="display: {{ old('tipe') == 'Penginapan' ? 'block' : 'none' }};">
            <div class="mb-3">
                <label>Jenis Penginapan</label>
                <input type="text" name="jenis_penginapan" class="form-control" value="{{ old('jenis_penginapan') }}">
            </div>
            <div class="mb-3">
                <label>Fasilitas</label>
                <input type="text" name="fasilitas" class="form-control" value="{{ old('fasilitas') }}">
            </div>
            <div class="mb-3">
                <label>Kamar Tersedia</label>
                <input type="number" name="kamar_tersedia" class="form-control" value="{{ old('kamar_tersedia', 0) }}" min="0">
                <small class="form-text text-muted">Jumlah kamar yang tersedia untuk dipesan</small>
            </div>
        </div>

        {{-- Kendaraan --}}
        <div id="kendaraanFields" style="display: {{ old('tipe') == 'Kendaraan' ? 'block' : 'none' }};">
            <div class="mb-3">
                <label>Jenis Kendaraan</label>
                <input type="text" name="jenis_kendaraan" class="form-control" value="{{ old('jenis_kendaraan') }}">
            </div>
            <div class="mb-3">
                <label>Kapasitas</label>
                <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas') }}">
            </div>
            <div class="mb-3">
                <label>Unit Tersedia</label>
                <input type="number" name="unit_tersedia" class="form-control" value="{{ old('unit_tersedia', 0) }}" min="0">
                <small class="form-text text-muted">Jumlah unit kendaraan yang tersedia untuk disewa</small>
            </div>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.akomodasi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
    document.getElementById('tipeSelect').addEventListener('change', function () {
        const tipe = this.value;
        document.getElementById('penginapanFields').style.display = (tipe === 'Penginapan') ? 'block' : 'none';
        document.getElementById('kendaraanFields').style.display = (tipe === 'Kendaraan') ? 'block' : 'none';
    });
</script>
@endsection