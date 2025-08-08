@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Daftar Laporan Saya</h4>
                </div>

                <div class="card-body">
                    @if(isset($laporanList) && count($laporanList) > 0)
                        <div class="alert alert-info mb-4">
                            <p class="mb-0">Menampilkan daftar laporan untuk nomor HP: <strong>{{ $noHp }}</strong></p>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Tanggal</th>
                                        <th>Tujuan</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($laporanList as $laporan)
                                        <tr>
                                            <td>{{ $laporan->kode_laporan }}</td>
                                            <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $laporan->tujuan_nama }}</td>
                                            <td>{{ Str::limit($laporan->judul, 30) }}</td>
                                            <td>{{ $laporan->kategori }}</td>
                                            <td>
                                                <span class="badge bg-{{ $laporan->status_color }}">{{ $laporan->status }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $laporanList->links() }}
                        </div>
                    @elseif(isset($laporanList))
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5>Tidak ada laporan ditemukan</h5>
                            <p class="text-muted">Tidak ada laporan yang terdaftar dengan nomor HP: <strong>{{ $noHp }}</strong></p>
                            <a href="{{ route('laporan.pilih') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-plus-circle me-1"></i> Buat Laporan Baru
                            </a>
                        </div>
                    @else
                        <div class="text-center mb-4">
                            <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                            <h5>Masukkan nomor HP Anda</h5>
                            <p class="text-muted">Kami akan menampilkan semua laporan yang terdaftar dengan nomor HP Anda</p>
                        </div>

                        <form method="POST" action="{{ route('laporan.daftar') }}">
                            @csrf
                            <div class="mb-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control form-control-lg @error('no_hp') is-invalid @enderror" 
                                        id="no_hp" name="no_hp" placeholder="Masukkan nomor HP" 
                                        value="{{ old('no_hp') }}" required>
                                    @error('no_hp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-search me-1"></i> Cari Laporan
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        
                        @if(isset($laporanList))
                            <a href="{{ route('laporan.pilih') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-1"></i> Laporan Baru
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection