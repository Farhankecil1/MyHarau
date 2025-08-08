@extends('seller.master')

@section('content')
<div class="pagetitle">
    <h1>Edit Toko</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Edit Toko</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<!-- Tambahkan Leaflet CSS langsung di view -->
<style>
    #map { 
        height: 400px; 
        width: 100%;
        margin-bottom: 20px;
        z-index: 0;
    }
    .leaflet-container {
        z-index: 0;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Informasi Toko</h5>

                    @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('update.toko') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <label for="nama_toko" class="col-sm-2 col-form-label">Nama Toko</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="nama_toko" name="nama_toko" 
                                    value="{{ $toko->nama_toko ?? old('nama_toko') }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                    rows="5">{{ $toko->deskripsi ?? old('deskripsi') }}</textarea>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="alamat" name="alamat" 
                                    rows="3" required>{{ $toko->alamat ?? old('alamat') }}</textarea>
                            </div>
                        </div>

                        <!-- Tambahan Form Lokasi dengan Peta -->
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Lokasi Toko</label>
                            <div class="col-sm-10">
                                <div class="mb-3">
                                    <button type="button" id="getLocationBtn" class="btn btn-info">
                                        <i class="bi bi-geo-alt"></i> Gunakan Lokasi Saat Ini
                                    </button>
                                    <div class="form-text">Klik tombol untuk menggunakan lokasi Anda saat ini, atau pilih lokasi secara manual pada peta.</div>
                                </div>
                                
                                <div id="map" class="mb-3"></div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="latitude" class="form-label">Latitude</label>
                                        <input type="text" class="form-control" id="latitude" name="latitude" 
                                            value="{{ $toko->latitude ?? old('latitude') }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="longitude" class="form-label">Longitude</label>
                                        <input type="text" class="form-control" id="longitude" name="longitude" 
                                            value="{{ $toko->longitude ?? old('longitude') }}" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="no_telepon" class="col-sm-2 col-form-label">No. Telepon</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="no_telepon" name="no_telepon" 
                                    value="{{ $toko->no_telepon ?? old('no_telepon') }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="no_dana" class="col-sm-2 col-form-label">No. Dana</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="no_dana" name="no_dana" 
                                    value="{{ $toko->no_dana ?? old('no_dana') }}" placeholder="Masukkan nomor DANA Anda">
                                <div class="form-text">Format: Nomor handphone yang terdaftar di DANA</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="qris" class="col-sm-2 col-form-label">QRIS</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" id="qris" name="qris">
                                <div class="form-text">Upload gambar QR Code QRIS Anda</div>
                                @if(isset($toko) && $toko->qris)
                                <div class="mt-3">
                                    <p>QRIS saat ini:</p>
                                    <img src="{{ asset('storage/' . $toko->qris) }}" alt="QRIS Toko" 
                                        style="max-width: 200px; max-height: 200px;">
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="logo_toko" class="col-sm-2 col-form-label">Logo Toko</label>
                            <div class="col-sm-10">
                                <input class="form-control" type="file" id="logo_toko" name="logo_toko">
                                <div class="form-text">Upload logo baru untuk mengganti logo lama.</div>
                                @if(isset($toko) && $toko->logo_toko)
                                <div class="mt-3">
                                    <p>Logo saat ini:</p>
                                    <img src="{{ asset('storage/' . $toko->logo_toko) }}" alt="Logo Toko" 
                                        style="max-width: 200px; max-height: 200px;">
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tambahkan script Leaflet JS langsung di view -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    // Tunggu hingga halaman sepenuhnya dimuat
    window.addEventListener('load', function() {
        // Nilai default untuk peta (tengah Indonesia)
        let defaultLat = -0.7893;
        let defaultLng = 113.9213;
        let zoomLevel = 5;
        
        // Jika toko sudah memiliki koordinat, gunakan sebagai default
        @if(isset($toko) && $toko->latitude && $toko->longitude)
            defaultLat = {{ $toko->latitude }};
            defaultLng = {{ $toko->longitude }};
            zoomLevel = 15;
        @endif
        
        // Inisialisasi peta
        const map = L.map('map').setView([defaultLat, defaultLng], zoomLevel);
        
        // Tambahkan layer peta dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Tambahkan marker (penanda)
        let marker;
        if (defaultLat !== -0.7893 || defaultLng !== 113.9213) {
            marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);
            document.getElementById('latitude').value = defaultLat;
            document.getElementById('longitude').value = defaultLng;
        }
        
        // Fungsi untuk menangani klik pada peta
        function onMapClick(e) {
            if (marker) {
                map.removeLayer(marker);
            }
            
            // Buat marker baru di lokasi yang diklik
            marker = L.marker(e.latlng, {draggable: true}).addTo(map);
            
            // Update nilai input latitude dan longitude
            document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
            document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
            
            // Event saat marker di-drag
            marker.on('dragend', function(event) {
                const position = marker.getLatLng();
                document.getElementById('latitude').value = position.lat.toFixed(6);
                document.getElementById('longitude').value = position.lng.toFixed(6);
            });
        }
        
        // Tambahkan event listener untuk klik pada peta
        map.on('click', onMapClick);
        
        // Event saat marker yang sudah ada di-drag
        if (marker) {
            marker.on('dragend', function(event) {
                const position = marker.getLatLng();
                document.getElementById('latitude').value = position.lat.toFixed(6);
                document.getElementById('longitude').value = position.lng.toFixed(6);
            });
        }
        
        // Tombol untuk mendapatkan lokasi saat ini
        document.getElementById('getLocationBtn').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const currentLat = position.coords.latitude;
                        const currentLng = position.coords.longitude;
                        
                        // Update peta dan marker
                        map.setView([currentLat, currentLng], 15);
                        
                        if (marker) {
                            map.removeLayer(marker);
                        }
                        
                        marker = L.marker([currentLat, currentLng], {draggable: true}).addTo(map);
                        
                        // Update input fields
                        document.getElementById('latitude').value = currentLat.toFixed(6);
                        document.getElementById('longitude').value = currentLng.toFixed(6);
                        
                        // Event saat marker di-drag
                        marker.on('dragend', function(event) {
                            const position = marker.getLatLng();
                            document.getElementById('latitude').value = position.lat.toFixed(6);
                            document.getElementById('longitude').value = position.lng.toFixed(6);
                        });
                    },
                    function(error) {
                        // Tangani error
                        let errorMessage;
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = "Izin untuk mengakses lokasi ditolak.";
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = "Informasi lokasi tidak tersedia.";
                                break;
                            case error.TIMEOUT:
                                errorMessage = "Permintaan untuk mendapatkan lokasi timeout.";
                                break;
                            case error.UNKNOWN_ERROR:
                                errorMessage = "Terjadi kesalahan yang tidak diketahui.";
                                break;
                        }
                        alert("Error: " + errorMessage);
                    }
                );
            } else {
                alert("Geolocation tidak didukung oleh browser ini.");
            }
        });
        
        // Perbaiki masalah rendering peta setelah halaman dimuat
        setTimeout(function() {
            map.invalidateSize();
        }, 500);
    });
</script>
@endsection