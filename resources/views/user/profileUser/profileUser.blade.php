@extends('user.user')

@section('content')
    <!-- Include Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>
    
    <!-- Include Leaflet Geocoder CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    
    <!-- Include Leaflet Locate Control CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.css" />
    
    <!-- Include Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    
    <section class="section profile">
        <div class="container">
            <!-- Pesan Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <!-- Kartu Profil -->
                <div class="col-xl-4">
                    <div class="card mt-4" style="padding-top: 20px;">
                        <div class="card-body profile-card d-flex flex-column align-items-center">
                            <img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Foto Profil"
                                class="rounded-circle img-thumbnail" style="width: 150px;">
                            <h2 class="mt-3">{{ $user->name }}</h2>
                            <p class="text-muted">{{ $user->getRoleName() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Detail Profil -->
                <div class="col-xl-8">
                    <div class="card mt-4" style="padding-top: 20px;">
                        <div class="card-body">
                            <!-- Navigasi Tab -->
                            <ul class="nav nav-tabs nav-justified">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab"
                                        data-bs-target="#profile-overview">Ringkasan</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit
                                        Profil</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-location">Atur
                                        Lokasi</button>
                                </li>
                            </ul>

                            <!-- Konten Tab -->
                            <div class="tab-content mt-3">
                                <!-- Tab Ringkasan -->
                                <div class="tab-pane fade show active" id="profile-overview">
                                    <h5 class="card-title">Detail Profil</h5>
                                    <ul class="list-group">
                                        <li class="list-group-item"><strong>Nama Lengkap:</strong> {{ $user->name }}</li>
                                        <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
                                        <li class="list-group-item"><strong>No. Telepon:</strong>
                                            {{ $user->phone_number ?? 'Belum Diatur' }}</li>
                                        <li class="list-group-item"><strong>No. KTP:</strong>
                                            {{ $user->ktp_number ?? 'Belum Diatur' }}</li>
                                        <li class="list-group-item"><strong>Alamat:</strong>
                                            {{ $user->address ?? 'Belum Diatur' }}</li>
                                        <li class="list-group-item"><strong>Lokasi:</strong>
                                            @if($user->latitude && $user->longitude)
                                                <a href="https://www.openstreetmap.org/?mlat={{ $user->latitude }}&mlon={{ $user->longitude }}&zoom=15" target="_blank">
                                                    Lihat di Peta
                                                </a>
                                            @else
                                                Belum Diatur
                                            @endif
                                        </li>
                                    </ul>
                                </div>

                                <!-- Tab Edit Profil -->
                                <div class="tab-pane fade" id="profile-edit">
                                    <h5 class="card-title">Edit Profil</h5>
                                    <form action="{{ route('user.profile.update') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama Lengkap</label>
                                            <input name="name" type="text" class="form-control" id="name"
                                                value="{{ old('name', $user->name) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input name="email" type="email" class="form-control" id="email"
                                                value="{{ old('email', $user->email) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">No. Telepon</label>
                                            <input name="phone_number" type="text" class="form-control" id="phone_number"
                                                value="{{ old('phone_number', $user->phone_number) }}"
                                                placeholder="Contoh: 08123456789">
                                        </div>
                                        <div class="mb-3">
                                            <label for="ktp_number" class="form-label">No. KTP</label>
                                            <input name="ktp_number" type="text" class="form-control" id="ktp_number"
                                                value="{{ old('ktp_number', $user->ktp_number) }}"
                                                placeholder="16 digit nomor KTP" maxlength="16">
                                        </div>
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Alamat Lengkap</label>
                                            <textarea name="address" class="form-control" id="address" rows="3"
                                                placeholder="Alamat lengkap termasuk RT/RW, Kelurahan, Kecamatan">{{ old('address', $user->address) }}</textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                                    </form>
                                </div>

                                <!-- Tab Lokasi -->
                                <div class="tab-pane fade" id="profile-location">
                                    <h5 class="card-title">Atur Lokasi Anda</h5>
                                    <p class="text-muted mb-3">Klik pada peta untuk menentukan lokasi atau gunakan tombol pencarian lokasi otomatis.</p>
                                    
                                    <form action="{{ route('user.location.update') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <button type="button" id="get-location-btn" class="btn btn-secondary mb-3">
                                                <i class="bi bi-geo-alt"></i> Gunakan Lokasi Saat Ini
                                            </button>
                                            <div id="map" style="height: 400px; width: 100%; border-radius: 8px;"></div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="latitude" class="form-label">Lintang (Latitude)</label>
                                                <input name="latitude" type="text" class="form-control" id="latitude" 
                                                    value="{{ $user->latitude }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="longitude" class="form-label">Bujur (Longitude)</label>
                                                <input name="longitude" type="text" class="form-control" id="longitude"
                                                    value="{{ $user->longitude }}" readonly>
                                            </div>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100">Simpan Lokasi</button>
                                    </form>
                                </div>
                            </div><!-- End Tabs Content -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Include Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    
    <!-- Include Leaflet Geocoder JS -->
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    
    <!-- Include Leaflet Locate Control JS -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.js"></script>
    
    <!-- Script Peta Leaflet -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hanya inisialisasi peta ketika tab lokasi ditampilkan
            const tabEl = document.querySelector('button[data-bs-target="#profile-location"]');
            if (tabEl) {
                tabEl.addEventListener('shown.bs.tab', initMap);
            }
            
            // Jika tab lokasi aktif secara default, inisialisasi peta
            if (document.querySelector('#profile-location.active')) {
                initMap();
            }
            
            // Setup event listener untuk tombol lokasi saat ini
            const locationBtn = document.getElementById('get-location-btn');
            if (locationBtn) {
                locationBtn.addEventListener('click', getCurrentLocation);
            }
        });
        
        let map;
        let marker;
        let locationCircle;
        
        function initMap() {
            // Jangan inisialisasi dua kali
            if (map) return;
            
            // Koordinat default (Indonesia - Jakarta)
            const defaultLat = {{ $user->latitude ?? -6.2088 }};
            const defaultLng = {{ $user->longitude ?? 106.8456 }};
            
            // Inisialisasi peta
            map = L.map('map').setView([defaultLat, defaultLng], 13);
            
            // Tambahkan layer tile OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Tambahkan kontrol pencarian
            const geocoder = L.Control.geocoder({
                defaultMarkGeocode: false,
                placeholder: 'Cari lokasi...',
                errorMessage: 'Lokasi tidak ditemukan'
            }).on('markgeocode', function(e) {
                const bbox = e.geocode.bbox;
                const poly = L.polygon([
                    bbox.getSouthEast(),
                    bbox.getNorthEast(),
                    bbox.getNorthWest(),
                    bbox.getSouthWest()
                ]);
                
                map.fitBounds(poly.getBounds());
                placeMarker(e.geocode.center);
            }).addTo(map);
            
            // Tambahkan kontrol lokasi
            L.control.locate({
                position: 'topright',
                strings: {
                    title: "Tampilkan lokasi saya",
                    popup: "Anda berada di sekitar {distance} {unit} dari titik ini",
                    outsideMapBoundsMsg: "Anda berada di luar batas peta"
                },
                locateOptions: {
                    enableHighAccuracy: true
                }
            }).addTo(map);
            
            // Tambahkan marker jika user sudah memiliki lokasi
            if (defaultLat != -6.2088 || defaultLng != 106.8456) {
                marker = L.marker([defaultLat, defaultLng], {
                    draggable: true
                }).addTo(map);
                
                // Update koordinat ketika marker dipindah
                marker.on('dragend', function(event) {
                    const latlng = marker.getLatLng();
                    document.getElementById('latitude').value = latlng.lat.toFixed(6);
                    document.getElementById('longitude').value = latlng.lng.toFixed(6);
                });
            }
            
            // Klik pada peta untuk menentukan marker
            map.on('click', function(e) {
                placeMarker(e.latlng);
            });
            
            // Perbaiki rendering peta
            setTimeout(function() {
                map.invalidateSize();
            }, 0);
        }
        
        function getCurrentLocation() {
            // Periksa apakah geolocation tersedia
            if (navigator.geolocation) {
                // Tampilkan status loading
                const locationBtn = document.getElementById('get-location-btn');
                if (locationBtn) {
                    locationBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mendapatkan lokasi...';
                    locationBtn.disabled = true;
                }
                
                // Dapatkan posisi saat ini
                navigator.geolocation.getCurrentPosition(function(position) {
                    // Callback sukses
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;
                    
                    // Pusatkan peta pada lokasi
                    map.setView([lat, lng], 16);
                    
                    // Tempatkan marker
                    placeMarker(L.latLng(lat, lng));
                    
                    // Tambahkan lingkaran akurasi
                    if (locationCircle) {
                        map.removeLayer(locationCircle);
                    }
                    
                    locationCircle = L.circle([lat, lng], {
                        radius: accuracy,
                        color: '#4285F4',
                        fillColor: '#4285F4',
                        fillOpacity: 0.15
                    }).addTo(map);
                    
                    // Reset tombol
                    if (locationBtn) {
                        locationBtn.innerHTML = '<i class="bi bi-geo-alt"></i> Gunakan Lokasi Saat Ini';
                        locationBtn.disabled = false;
                    }
                }, function(error) {
                    // Callback error
                    let errorMessage = "";
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = "Izin lokasi ditolak. Silakan aktifkan akses lokasi di pengaturan browser Anda.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = "Informasi lokasi tidak tersedia.";
                            break;
                        case error.TIMEOUT:
                            errorMessage = "Permintaan lokasi habis waktu.";
                            break;
                        default:
                            errorMessage = "Terjadi kesalahan yang tidak diketahui.";
                            break;
                    }
                    
                    alert(errorMessage);
                    
                    // Reset tombol
                    if (locationBtn) {
                        locationBtn.innerHTML = '<i class="bi bi-geo-alt"></i> Gunakan Lokasi Saat Ini';
                        locationBtn.disabled = false;
                    }
                }, {
                    // Opsi
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            } else {
                alert("Geolokasi tidak didukung oleh browser ini.");
            }
        }
        
        function placeMarker(latlng) {
            // Hapus marker yang sudah ada
            if (marker) {
                map.removeLayer(marker);
            }
            
            // Tambahkan marker baru
            marker = L.marker(latlng, {
                draggable: true
            }).addTo(map);
            
            // Update field form
            document.getElementById('latitude').value = latlng.lat.toFixed(6);
            document.getElementById('longitude').value = latlng.lng.toFixed(6);
            
            // Update koordinat ketika marker dipindah
            marker.on('dragend', function(event) {
                const latlng = marker.getLatLng();
                document.getElementById('latitude').value = latlng.lat.toFixed(6);
                document.getElementById('longitude').value = latlng.lng.toFixed(6);
            });
        }

        // Validasi input KTP hanya angka
        document.addEventListener('DOMContentLoaded', function() {
            const ktpInput = document.getElementById('ktp_number');
            if (ktpInput) {
                ktpInput.addEventListener('input', function(e) {
                    // Hanya izinkan angka
                    this.value = this.value.replace(/[^0-9]/g, '');
                    
                    // Batasi maksimal 16 digit
                    if (this.value.length > 16) {
                        this.value = this.value.slice(0, 16);
                    }
                });
            }

            // Validasi nomor telepon
            const phoneInput = document.getElementById('phone_number');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    // Hanya izinkan angka, +, dan -
                    this.value = this.value.replace(/[^0-9+\-]/g, '');
                });
            }
        });
    </script>
@endsection