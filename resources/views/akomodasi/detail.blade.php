@extends('layouts.akomodasi')

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow">
        <div class="card-body p-0">
            <div class="row g-0">
                <!-- Image Section -->
                <div class="col-md-6">
                    @if($akomodasi->foto)
                        <div class="position-relative h-100">
                            <img src="{{ asset('storage/' . $akomodasi->foto) }}" class="img-fluid rounded-start h-100 w-100 object-fit-cover" alt="{{ $akomodasi->nama }}">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-primary">{{ $akomodasi->tipe }}</span>
                            </div>
                        </div>
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center h-100 rounded-start">
                            <i class="bi bi-image text-secondary" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                </div>
                
                <!-- Details Section -->
                <div class="col-md-6">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="mb-0 fw-bold">{{ $akomodasi->nama }}</h2>
                            <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-4">
                            <p class="mb-3">{{ $akomodasi->deskripsi }}</p>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Alamat</small>
                                            <span>{{ $akomodasi->alamat }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-telephone text-primary me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Telepon</small>
                                            <span>{{ $akomodasi->telepon }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Type-specific details -->
                            @if($akomodasi->tipe == 'Penginapan')
                                <div class="border rounded p-3 bg-light mb-4">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <small class="text-muted d-block">Jenis Penginapan</small>
                                            <span class="fw-medium">{{ $akomodasi->jenis_penginapan }}</span>
                                        </div>
                                        <div class="col-md-8">
                                            <small class="text-muted d-block">Fasilitas</small>
                                            <span class="fw-medium">{{ $akomodasi->fasilitas }}</span>
                                        </div>
                                    </div>
                                </div>
                            @elseif($akomodasi->tipe == 'Kendaraan')
                                <div class="border rounded p-3 bg-light mb-4">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Jenis Kendaraan</small>
                                            <span class="fw-medium">{{ $akomodasi->jenis_kendaraan }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Kapasitas</small>
                                            <span class="fw-medium">{{ $akomodasi->kapasitas }} orang</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Price and booking section -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div>
                                    <small class="text-muted">Harga</small>
                                    <h4 class="text-primary mb-0">Rp {{ number_format($akomodasi->harga, 0, ',', '.') }}
                                        <span class="fs-6 text-muted fw-normal">
                                            /{{ $akomodasi->tipe == 'Penginapan' ? 'malam' : 'hari' }}
                                        </span>
                                    </h4>
                                </div>
                                <a href="{{ route('bayar.form', $akomodasi->id) }}" class="btn btn-primary">
                                    <i class="bi bi-calendar-check me-1"></i> Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection