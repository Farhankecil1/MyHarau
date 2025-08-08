@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Cek Status Laporan</h4>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="text-center mb-4">
                        <i class="fas fa-search fa-3x text-primary mb-3"></i>
                        <h5>Masukkan kode laporan Anda</h5>
                        <p class="text-muted">Kode laporan terdiri dari 8 karakter yang Anda dapatkan saat membuat laporan</p>
                    </div>

                    <form method="POST" action="{{ route('laporan.cek-status') }}">
                        @csrf
                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-ticket-alt"></i></span>
                                <input type="text" class="form-control form-control-lg text-center @error('kode_laporan') is-invalid @enderror" 
                                       id="kode_laporan" name="kode_laporan" placeholder="Mis. ABCD1234" 
                                       value="{{ old('kode_laporan') }}" required>
                                @error('kode_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-search me-1"></i> Cek Status
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p>Tidak ingat kode laporan Anda?</p>
                        <a href="{{ route('laporan.daftar') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-1"></i> Lihat Daftar Laporan Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection