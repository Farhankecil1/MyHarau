<!-- resources/views/home.blade.php -->
@extends('layouts.apps')
    
@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2 text-center mb-5">
        <h1 class="display-4 fw-bold mb-4">Selamat Datang di Platform Pelaporan</h1>
        <p class="lead">Bantu kami meningkatkan layanan publik dengan melaporkan masalah yang Anda temui.</p>
        <div class="mt-4">
            <a href="{{ route('report.create') }}" class="btn btn-gradient btn-lg px-4 me-3">
                <i class="bi bi-file-earmark-plus me-2"></i> Buat Laporan
            </a>
            <a href="{{ route('guide') }}" class="btn btn-outline-secondary btn-lg px-4">
                <i class="bi bi-info-circle me-2"></i> Pelajari Cara Kerja
            </a>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-text text-success" style="font-size: 3rem;"></i>
                <h3 class="mt-4">Buat Laporan</h3>
                <p class="text-muted">Laporkan masalah dengan detail lengkap dan lokasi yang jelas.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-graph-up text-success" style="font-size: 3rem;"></i>
                <h3 class="mt-4">Pantau Progres</h3>
                <p class="text-muted">Lacak status laporan dan dapatkan notifikasi perkembangan.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-people text-success" style="font-size: 3rem;"></i>
                <h3 class="mt-4">Berpartisipasi</h3>
                <p class="text-muted">Dukung laporan lain dan berikan komentar yang membangun.</p>
            </div>
        </div>
    </div>
</div>
@endsection