@extends('layouts.bantuan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Pilih Tujuan Laporan</h4>
                </div>
                <div class="card-body">
                    <h5 class="text-center mb-4">Silahkan pilih kepada siapa laporan akan ditujukan</h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <a href="{{ route('laporan.create', ['tujuan' => 'pengelola']) }}" class="text-decoration-none">
                                <div class="card h-100 border-primary">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-building fa-3x text-primary"></i>
                                        </div>
                                        <h5 class="card-title">Pengelola Kampung Eropa Harau</h5>
                                        <p class="card-text text-muted">Laporkan masalah terkait fasilitas dan layanan Kampung Eropa Harau</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <a href="{{ route('laporan.create', ['tujuan' => 'polsek']) }}" class="text-decoration-none">
                                <div class="card h-100 border-danger">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-shield-alt fa-3x text-danger"></i>
                                        </div>
                                        <h5 class="card-title">Polsek</h5>
                                        <p class="card-text text-muted">Laporkan gangguan keamanan, kriminalitas, atau masalah hukum</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <a href="{{ route('laporan.create', ['tujuan' => 'puskesmas']) }}" class="text-decoration-none">
                                <div class="card h-100 border-success">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-hospital-alt fa-3x text-success"></i>
                                        </div>
                                        <h5 class="card-title">Puskesmas</h5>
                                        <p class="card-text text-muted">Laporkan masalah kesehatan atau kebutuhan bantuan medis</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <a href="{{ route('laporan.create', ['tujuan' => 'pemadam']) }}" class="text-decoration-none">
                                <div class="card h-100 border-warning">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <i class="fas fa-fire-extinguisher fa-3x text-warning"></i>
                                        </div>
                                        <h5 class="card-title">Pemadam Kebakaran</h5>
                                        <p class="card-text text-muted">Laporkan kebakaran atau kondisi darurat terkait api</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('bantuan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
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