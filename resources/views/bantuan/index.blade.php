@extends('layouts.bantuan')

@section('content')
    <!-- Hero Section -->
    <div class="container mt-4">
        <div class="hero-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <h1 class="display-4 fw-bold">Suara Anda, Perubahan Untuk Harau</h1>
                        <p class="lead">Laporkan masalah, sampaikan aspirasi, dan pantau progres penanganan secara transparan.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('laporan.pilih') }}" class="btn btn-gradient btn-lg">
                                <i class="bi bi-plus-circle me-2"></i>Buat Laporan
                            </a>
                            <a href="{{ route('laporan.cek-status') }}" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-search me-2"></i>Cek Status
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Emergency Services -->
    <div class="container mb-5">
        <h3 class="section-title">Layanan Darurat</h3>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-card police">
                    <div class="feature-icon police">
                        <i class="bi bi-shield-fill"></i>
                    </div>
                    <h4>Polsek Harau</h4>
                    <p>Laporkan gangguan keamanan, kejahatan, atau situasi darurat kepolisian di sekitar Harau.</p>
                    <div class="d-flex mt-3">
                        <a href="tel:110" class="btn btn-police me-2">
                            <i class="bi bi-telephone-fill me-2"></i>110
                        </a>
                        <a href="{{ route('laporan.create', ['tujuan' => 'polsek']) }}" class="btn btn-outline-primary">
                            <i class="bi bi-chat-text-fill me-2"></i>Lapor
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-card health">
                    <div class="feature-icon health">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <h4>Puskesmas Harau</h4>
                    <p>Dapatkan bantuan medis, informasi kesehatan, dan layanan darurat dari Puskesmas terdekat.</p>
                    <div class="d-flex mt-3">
                        <a href="tel:119" class="btn btn-health me-2">
                            <i class="bi bi-telephone-fill me-2"></i>119
                        </a>
                        <a href="{{ route('laporan.create', ['tujuan' => 'puskesmas']) }}" class="btn btn-outline-danger">
                            <i class="bi bi-chat-text-fill me-2"></i>Konsultasi
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="feature-card emergency">
                    <div class="feature-icon emergency">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4>Damkar & SAR</h4>
                    <p>Laporkan kebakaran, bencana alam, dan kondisi darurat lainnya yang membutuhkan evakuasi.</p>
                    <div class="d-flex mt-3">
                        <a href="tel:113" class="btn btn-emergency me-2">
                            <i class="bi bi-telephone-fill me-2"></i>113
                        </a>
                        <a href="{{ route('laporan.create', ['tujuan' => 'pemadam']) }}" class="btn btn-outline-danger">
                            <i class="bi bi-chat-text-fill me-2"></i>Lapor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- FAQ Section -->
    <div class="container mb-5">
        <h3 class="section-title">Pertanyaan yang Sering Diajukan</h3>
        <div class="row">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Bagaimana cara membuat laporan?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Klik tombol "Buat Laporan" di beranda</li>
                                    <li>Pilih kategori dan tujuan laporan</li>
                                    <li>Isi formulir dengan lengkap dan jelas</li>
                                    <li>Lampirkan foto atau dokumen pendukung</li>
                                    <li>Submit laporan dan dapatkan nomor tiket</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Berapa lama waktu penanganan laporan?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Waktu penanganan bervariasi berdasarkan jenis laporan:
                                <ul>
                                    <li><strong>Darurat:</strong> Respon dalam 1-2 jam</li>
                                    <li><strong>Prioritas Tinggi:</strong> 1-3 hari kerja</li>
                                    <li><strong>Prioritas Sedang:</strong> 3-7 hari kerja</li>
                                    <li><strong>Prioritas Rendah:</strong> 7-14 hari kerja</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Apakah identitas pelapor akan dirahasiakan?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, identitas pelapor akan dijaga kerahasiaannya. Hanya petugas yang berwenang yang dapat mengakses informasi identitas untuk keperluan tindak lanjut laporan.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Bagaimana cara melacak status laporan saya?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anda dapat melacak status laporan dengan cara:
                                <ul>
                                    <li>Menggunakan nomor tiket di menu "Cek Status"</li>
                                    <li>Login ke akun Anda untuk melihat riwayat laporan</li>
                                    <li>Menerima notifikasi email/SMS untuk setiap update status</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="help-sidebar">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-headset fs-1 text-primary mb-3"></i>
                            <h5>Butuh Bantuan Lebih?</h5>
                            <p class="text-muted">Tim support kami siap membantu Anda 24/7</p>
                            <div class="d-grid gap-2">
                                <a href="https://wa.me/6281234567890" class="btn btn-success">
                                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                                </a>
                                <a href="mailto:bantuan@harau.go.id" class="btn btn-outline-primary">
                                    <i class="bi bi-envelope me-2"></i>Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Tips -->
    <div class="container mb-5">
        <h3 class="section-title">Tips Pelaporan Efektif</h3>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="bi bi-camera-fill"></i>
                    </div>
                    <div class="tip-content">
                        <h5>Sertakan Foto atau Video</h5>
                        <p>Dokumentasi visual akan mempercepat proses verifikasi dan penanganan laporan Anda.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div class="tip-content">
                        <h5>Berikan Lokasi yang Jelas</h5>
                        <p>Cantumkan alamat lengkap, nama jalan, atau landmark terdekat untuk memudahkan petugas.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <div class="tip-content">
                        <h5>Sebutkan Waktu Kejadian</h5>
                        <p>Informasi tanggal dan waktu kejadian sangat membantu dalam proses investigasi.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="tip-card">
                    <div class="tip-icon">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div class="tip-content">
                        <h5>Deskripsikan dengan Detail</h5>
                        <p>Jelaskan masalah secara rinci dan objektif untuk membantu petugas memahami situasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--
    <div class="container mb-5">
        <div class="stats-section">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-primary">1,247</h3>
                        <p class="stat-label">Total Laporan</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-success">1,089</h3>
                        <p class="stat-label">Laporan Selesai</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-warning">128</h3>
                        <p class="stat-label">Dalam Proses</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-item">
                        <h3 class="stat-number text-info">87%</h3>
                        <p class="stat-label">Tingkat Kepuasan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
 Statistics -->
    

@endsection