@extends('layouts.bantuan')

@section('meta')
<meta name="description" content="Peta layanan publik di Kabupaten Harau - temukan lokasi bengkel, puskesmas, apotek, dan layanan lainnya di sekitar anda.">
@endsection

@section('title', 'Peta Layanan - Lapor Harau')

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
/* Perbaikan untuk service icon */
.service-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    color: white;
    font-weight: bold;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.4);
    border: 2px solid white;
    text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.3);
    font-size: 16px;
    transition: transform 0.2s ease;
}

.service-icon:hover {
    transform: scale(1.1);
}

/* Icon kecil untuk legenda */
.service-icon-small {
    display: inline-block;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    margin-right: 5px;
    border: 1px solid white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
}

/* Warna yang lebih cerah dan kontras */
.bengkel { background-color: #e74c3c; } /* Merah */
.puskesmas { background-color: #3498db; } /* Biru */
.tambalban { background-color: #f39c12; } /* Oranye */
.apotik { background-color: #2ecc71; } /* Hijau */
.spbu { background-color: #9b59b6; } /* Ungu */

/* Badge warna yang sesuai */
.badge.bengkel { background-color: #e74c3c; }
.badge.puskesmas { background-color: #3498db; }
.badge.tambalban { background-color: #f39c12; }
.badge.apotik { background-color: #2ecc71; }
.badge.spbu { background-color: #9b59b6; }

/* Popup style */
.leaflet-popup-content {
    min-width: 250px;
    padding: 5px;
}

.leaflet-popup-content h5 {
    margin-bottom: 10px;
    border-bottom: 1px solid #eee;
    padding-bottom: 8px;
    font-weight: 600;
}

/* User marker */
.user-marker {
    box-shadow: 0 0 0 5px rgba(52, 152, 219, 0.4);
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(52, 152, 219, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(52, 152, 219, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(52, 152, 219, 0);
    }
}

/* Service list item animation */
.service-list-item {
    transition: all 0.2s ease;
    border-left: 4px solid transparent;
}

.service-list-item:hover {
    transform: translateX(3px);
    background-color: #f8f9fa;
}

.service-list-item.bengkel:hover { border-left-color: #e74c3c; }
.service-list-item.puskesmas:hover { border-left-color: #3498db; }
.service-list-item.tambalban:hover { border-left-color: #f39c12; }
.service-list-item.apotik:hover { border-left-color: #2ecc71; }
.service-list-item.spbu:hover { border-left-color: #9b59b6; }

/* Responsif styling */
@media (max-width: 768px) {
    .service-icon {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .service-icon-small {
        width: 15px;
        height: 15px;
    }
    
    .leaflet-popup-content {
        min-width: 200px;
    }
}

@media (max-width: 576px) {
    .service-icon {
        width: 30px;
        height: 30px;
        font-size: 12px;
    }
    
    .service-list-item:hover {
        transform: translateX(2px);
    }
}
</style>
@endsection

@section('breadcrumb')
<div class="bg-light py-2">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/bantuan') }}">Bantuan</a></li>
                <li class="breadcrumb-item active" aria-current="page">Peta Layanan</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Layanan di Harau</h5>
                    <span id="location-badge" class="badge bg-warning">Mencari lokasi...</span>
                </div>
                <div class="card-body">
                    <div class="alert alert-info shadow-sm" id="location-status">
                        <i class="fas fa-location-arrow me-2"></i> Mencari lokasi Anda...
                    </div>

                    <div class="form-group mb-4">
                        <label for="layanan" class="form-label fw-bold">Layanan apa yang Anda butuhkan?</label>
                        <select class="form-select form-select-lg mb-3" id="layanan">
                            <option value="semua">Semua Layanan</option>
                            <option value="bengkel">Bengkel</option>
                            <option value="puskesmas">Puskesmas</option>
                            <option value="tambalban">Tambal Ban</option>
                            <option value="apotik">Apotik</option>
                            <option value="spbu">SPBU</option>
                        </select>
                    </div>

                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light">
                                <h6 class="mb-0">Radius Pencarian</h6>
                                <span class="badge bg-primary"><span id="radius-text">10</span> km</span>
                            </div>
                            <div class="p-3">
                                <input type="range" class="form-range" id="radius" min="1" max="20" value="10">
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>1 km</span>
                                    <span>10 km</span>
                                    <span>20 km</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="mb-3 fw-bold text-primary">Layanan Terdekat</h6>
                    <div id="nearest-services" class="list-group shadow-sm">
                        <!-- Daftar layanan terdekat akan muncul di sini -->
                        <div class="list-group-item text-center p-4">
                            <div class="spinner-border text-primary mb-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mb-0">Mencari layanan terdekat...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Peta Lokasi</h5>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 700px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
    // Data dummy untuk layanan di sekitar Harau, Sumatra Barat
    const dummyServices = [
        // Lokasi di sekitar Harau, Sumatra Barat (sekitar -0.1023, 100.6666)
        { name: "Bengkel Motor Payakumbuh", type: "bengkel", lat: -0.1084, lng: 100.6522, phone: "081234567890", address: "Jl. Soekarno-Hatta, Payakumbuh", operationalHours: "08:00 - 17:00" },
        { name: "Bengkel Sumber Jaya", type: "bengkel", lat: -0.0956, lng: 100.6713, phone: "081234567891", address: "Jl. Imam Bonjol, Harau", operationalHours: "07:30 - 18:00" },
        { name: "Bengkel Oto Parts", type: "bengkel", lat: -0.0875, lng: 100.6584, phone: "081234567892", address: "Jl. Raya Harau, Lima Puluh Kota", operationalHours: "08:00 - 16:30" },
        { name: "Puskesmas Harau", type: "puskesmas", lat: -0.1023, lng: 100.6666, phone: "0752-7654321", address: "Jl. Raya Harau, Lima Puluh Kota", operationalHours: "08:00 - 15:00" },
        { name: "Puskesmas Tanjung Pati", type: "puskesmas", lat: -0.1157, lng: 100.6748, phone: "0752-7654322", address: "Jl. Raya Tanjung Pati, Lima Puluh Kota", operationalHours: "08:00 - 14:00" },
        { name: "Tambal Ban Berkah", type: "tambalban", lat: -0.0934, lng: 100.6598, phone: "089876543210", address: "Jl. Raya Harau KM 3", operationalHours: "07:00 - 17:00" },
        { name: "Tambal Ban 24 Jam Saiyo", type: "tambalban", lat: -0.1102, lng: 100.6632, phone: "089876543211", address: "Jl. Soekarno-Hatta KM 4, Payakumbuh", operationalHours: "24 Jam" },
        { name: "Apotik Sehat Harau", type: "apotik", lat: -0.1013, lng: 100.6687, phone: "0752-5556677", address: "Jl. Raya Harau, Lima Puluh Kota", operationalHours: "08:00 - 21:00" },
        { name: "Apotek Payakumbuh", type: "apotik", lat: -0.1148, lng: 100.6525, phone: "0752-5556678", address: "Jl. Soekarno-Hatta, Payakumbuh", operationalHours: "07:00 - 22:00" },
        { name: "SPBU Pertamina Harau", type: "spbu", lat: -0.0967, lng: 100.6598, phone: "0752-4445566", address: "Jl. Raya Harau KM 2", operationalHours: "24 Jam" },
        { name: "SPBU Pertamina Payakumbuh", type: "spbu", lat: -0.1176, lng: 100.6487, phone: "0752-4445567", address: "Jl. Soekarno-Hatta, Payakumbuh", operationalHours: "24 Jam" },
        { name: "Bengkel Mobil Harau Jaya", type: "bengkel", lat: -0.0893, lng: 100.6725, phone: "081298765432", address: "Jl. Raya Tanjung Pati KM 5", operationalHours: "08:00 - 17:00" },
        { name: "Tambal Ban Minang", type: "tambalban", lat: -0.1242, lng: 100.6589, phone: "085234567890", address: "Jl. Ahmad Yani, Payakumbuh", operationalHours: "07:00 - 18:00" },
        { name: "Apotek Sehati", type: "apotik", lat: -0.0978, lng: 100.6456, phone: "0752-91234567", address: "Jl. Raya Bukittinggi-Payakumbuh KM 10", operationalHours: "08:00 - 21:30" },
    ];

    // Ikon dan deskripsi untuk setiap jenis layanan
    const serviceIcons = {
        bengkel: "<i class='fas fa-tools'></i>",
        puskesmas: "<i class='fas fa-hospital'></i>",
        tambalban: "<i class='fas fa-car-burst'></i>",
        apotik: "<i class='fas fa-pills'></i>",
        spbu: "<i class='fas fa-gas-pump'></i>"
    };
    
    const serviceNames = {
        bengkel: "Bengkel",
        puskesmas: "Puskesmas",
        tambalban: "Tambal Ban",
        apotik: "Apotik",
        spbu: "SPBU"
    };

    // Inisialisasi peta
    let map;
    let userMarker;
    let serviceMarkers = [];
    let userPosition = null;
    let radius = 10; // Default radius dalam km
    let defaultLocation = [-0.1023, 100.6666]; // Default lokasi Harau, Sumatra Barat

    document.addEventListener('DOMContentLoaded', function() {
        initializeMap();
    });

    function initializeMap() {
        // Inisialisasi peta dengan center di Harau, Sumatra Barat
        map = L.map('map', {
            zoomControl: false // Pindahkan kontrol zoom ke kanan
        }).setView(defaultLocation, 13);
        
        // Tambahkan zoom control di posisi kanan bawah
        L.control.zoom({
            position: 'bottomright'
        }).addTo(map);
        
        // Tambahkan layer peta dari OpenStreetMap dengan tampilan yang lebih bagus
        L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, Tiles style by <a href="https://www.hotosm.org/" target="_blank">HOT</a>'
        }).addTo(map);

        // Tampilkan loading status
        document.getElementById('location-badge').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari lokasi...';
        
        // Dapatkan lokasi pengguna dengan timeout 5 detik
        getUserLocation();

        // Event listeners
        document.getElementById('layanan').addEventListener('change', function() {
            showNearbyServices();
        });
        
        document.getElementById('radius').addEventListener('input', function() {
            radius = parseInt(this.value);
            document.getElementById('radius-text').textContent = radius;
            showNearbyServices();
        });
        
        addLocationControlButton();
    }

    function getUserLocation() {
        if ("geolocation" in navigator) {
            const geoOptions = {
                enableHighAccuracy: true,
                timeout: 5000,
                maximumAge: 0
            };
            
            navigator.geolocation.getCurrentPosition(
                // Success callback
                function(position) {
                    userPosition = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    
                    // Perbarui status lokasi
                    document.getElementById('location-status').innerHTML = `
                        <i class="fas fa-map-marker-alt me-2"></i> <strong>Lokasi ditemukan!</strong><br>
                        <small class="text-muted">Koordinat: ${userPosition.lat.toFixed(4)}, ${userPosition.lng.toFixed(4)}</small>
                    `;
                    document.getElementById('location-status').className = 'alert alert-success shadow-sm';
                    document.getElementById('location-badge').innerHTML = '<i class="fas fa-map-marker-alt"></i> Lokasi Aktif';
                    document.getElementById('location-badge').className = 'badge bg-success';
                    
                    // Tambahkan marker pengguna
                    addUserMarker(userPosition);
                    
                    // Tampilkan layanan terdekat
                    showNearbyServices();
                },
                
                // Error callback
                function(error) {
                    console.log("Geolocation error:", error);
                    document.getElementById('location-status').innerHTML = `
                        <i class="fas fa-exclamation-triangle me-2"></i> <strong>Perhatian:</strong><br>
                        Tidak dapat mendapatkan lokasi Anda. Menggunakan lokasi Harau sebagai default.<br>
                        <small class="text-muted">${error.message}</small>
                    `;
                    document.getElementById('location-status').className = 'alert alert-warning shadow-sm';
                    document.getElementById('location-badge').innerHTML = '<i class="fas fa-map-marker-alt"></i> Lokasi Default';
                    document.getElementById('location-badge').className = 'badge bg-warning';
                    
                    // Gunakan lokasi default Harau
                    userPosition = { lat: defaultLocation[0], lng: defaultLocation[1] };
                    addUserMarker(userPosition);
                    showNearbyServices();
                }, 
                geoOptions
            );
            
            // Tambahkan timeout fallback
            setTimeout(function() {
                if (userPosition === null) {
                    document.getElementById('location-status').innerHTML = `
                        <i class="fas fa-clock me-2"></i> <strong>Timeout:</strong><br>
                        Waktu pencarian lokasi habis. Menggunakan lokasi Harau sebagai default.
                    `;
                    document.getElementById('location-status').className = 'alert alert-warning shadow-sm';
                    document.getElementById('location-badge').innerHTML = '<i class="fas fa-map-marker-alt"></i> Lokasi Default';
                    document.getElementById('location-badge').className = 'badge bg-warning';
                    
                    // Gunakan lokasi default Harau
                    userPosition = { lat: defaultLocation[0], lng: defaultLocation[1] };
                    addUserMarker(userPosition);
                    showNearbyServices();
                }
            }, 6000);
        } else {
            document.getElementById('location-status').innerHTML = `
                <i class="fas fa-exclamation-circle me-2"></i> <strong>Browser tidak mendukung:</strong><br>
                Browser Anda tidak mendukung geolocation. Menggunakan lokasi Harau sebagai default.
            `;
            document.getElementById('location-status').className = 'alert alert-danger shadow-sm';
            document.getElementById('location-badge').innerHTML = '<i class="fas fa-map-marker-alt"></i> Lokasi Default';
            document.getElementById('location-badge').className = 'badge bg-warning';
            
            // Gunakan lokasi default Harau
            userPosition = { lat: defaultLocation[0], lng: defaultLocation[1] };
            addUserMarker(userPosition);
            showNearbyServices();
        }
    }

    function addLocationControlButton() {
        // Tambahkan tombol untuk memuat ulang lokasi pengguna
        const refreshLocationButton = document.createElement('div');
        refreshLocationButton.className = 'leaflet-control leaflet-bar';
        refreshLocationButton.innerHTML = `
            <a href="#" title="Temukan lokasi saya" style="font-size: 18px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-location-arrow"></i>
            </a>
        `;
        
        refreshLocationButton.querySelector('a').addEventListener('click', function(e) {
            e.preventDefault();
            
            if ("geolocation" in navigator) {
                document.getElementById('location-badge').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari lokasi...';
                document.getElementById('location-badge').className = 'badge bg-warning';
                
                navigator.geolocation.getCurrentPosition(function(position) {
                    userPosition = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    
                    document.getElementById('location-status').innerHTML = `
                        <i class="fas fa-map-marker-alt me-2"></i> <strong>Lokasi diperbarui!</strong><br>
                        <small class="text-muted">Koordinat: ${userPosition.lat.toFixed(4)}, ${userPosition.lng.toFixed(4)}</small>
                    `;
                    document.getElementById('location-status').className = 'alert alert-success shadow-sm';
                    document.getElementById('location-badge').innerHTML = '<i class="fas fa-map-marker-alt"></i> Lokasi Aktif';
                    document.getElementById('location-badge').className = 'badge bg-success';
                    
                    addUserMarker(userPosition);
                    showNearbyServices();
                }, function(error) {
                    document.getElementById('location-status').innerHTML = `
                        <i class="fas fa-exclamation-triangle me-2"></i> <strong>Perhatian:</strong><br>
                        Tidak dapat memperbarui lokasi Anda. ${error.message}
                    `;
                    document.getElementById('location-status').className = 'alert alert-warning shadow-sm';
                    document.getElementById('location-badge').innerHTML = '<i class="fas fa-map-marker-alt"></i> Gagal Perbarui';
                    document.getElementById('location-badge').className = 'badge bg-warning';
                });
            }
        });
        
        // Tambahkan kontrol custom ke peta
        const locationControl = L.Control.extend({
            options: {
                position: 'bottomright'
            },
            onAdd: function() {
                return refreshLocationButton;
            }
        });
        
        map.addControl(new locationControl());
    }

    // Fungsi untuk menambahkan marker pengguna
    function addUserMarker(position) {
        if (userMarker) {
            map.removeLayer(userMarker);
        }
        
        userMarker = L.marker([position.lat, position.lng], {
            icon: L.divIcon({
                className: 'user-marker',
                html: `<div style="background-color: #008000; width: 18px; height: 18px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 10px rgba(0,0,0,0.3);"></div>`,
                iconSize: [18, 18]
            }),
            zIndexOffset: 1000
        }).addTo(map);
        
        userMarker.bindPopup(`
            <div class="text-center">
                <h5><i class="fas fa-map-marker-alt text-primary me-2"></i> Lokasi Anda</h5>
                <p class="mb-0 text-muted small">${position.lat.toFixed(5)}, ${position.lng.toFixed(5)}</p>
            </div>
        `);
        
        map.setView([position.lat, position.lng], 13);
        
        // Tambahkan circle untuk menunjukkan radius
        if (window.radiusCircle) {
            map.removeLayer(window.radiusCircle);
        }
        
        window.radiusCircle = L.circle([position.lat, position.lng], {
            radius: radius * 1000, // konversi ke meter
            color: '##008000',
            weight: 2,
            fillColor: '#3498db',
            fillOpacity: 0.1,
            dashArray: '5, 5'
        }).addTo(map);
    }

    // Fungsi untuk menghitung jarak antar dua titik (dalam km)
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius bumi dalam km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = 
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
            Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    // Fungsi untuk menampilkan layanan terdekat
    function showNearbyServices() {
        if (!userPosition) return;
        
        // Hapus semua marker layanan yang ada
        serviceMarkers.forEach(marker => map.removeLayer(marker));
        serviceMarkers = [];
        
        // Perbarui radius circle
        if (window.radiusCircle) {
            map.removeLayer(window.radiusCircle);
        }
        
        window.radiusCircle = L.circle([userPosition.lat, userPosition.lng], {
            radius: radius * 1000, // konversi ke meter
            color: '#3498db',
            weight: 2,
            fillColor: '#3498db',
            fillOpacity: 0.1,
            dashArray: '5, 5'
        }).addTo(map);
        
        // Filter layanan berdasarkan jenis yang dipilih
        const selectedService = document.getElementById('layanan').value;
        let filteredServices = dummyServices;
        
        if (selectedService !== 'semua') {
            filteredServices = dummyServices.filter(service => service.type === selectedService);
        }
        
        // Hitung jarak untuk setiap layanan dan filter berdasarkan radius
        const nearbyServices = filteredServices.map(service => {
            const distance = calculateDistance(
                userPosition.lat, userPosition.lng,
                service.lat, service.lng
            );
            return { ...service, distance };
        }).filter(service => service.distance <= radius)
          .sort((a, b) => a.distance - b.distance);
        
        // Tambahkan marker untuk setiap layanan terdekat
        nearbyServices.forEach(service => {
            const marker = L.marker([service.lat, service.lng], {
                icon: L.divIcon({
                    className: `service-icon ${service.type}`,
                    html: serviceIcons[service.type],
                    iconSize: [40, 40]
                })
            }).addTo(map);
            
            marker.bindPopup(`
                <div class="popup-content">
                    <h5>${service.name}</h5>
                    <p>
                        <span class="badge ${service.type} me-1">${serviceNames[service.type]}</span>
                        <span class="badge bg-dark">${service.distance.toFixed(2)} km</span>
                    </p>
                    <p><i class="fas fa-map-marker-alt text-muted me-2"></i>${service.address}</p>
                    <p><i class="fas fa-phone text-muted me-2"></i>${service.phone}</p>
                    <p><i class="fas fa-clock text-muted me-2"></i>${service.operationalHours}</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="tel:${service.phone}" class="btn btn-sm btn-primary w-50">
                            <i class="fas fa-phone me-1 text-white"></i>
                            <span class="text-white">Hubungi</span>
                        </a>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${service.lat},${service.lng}" 
                           class="btn btn-sm btn-success w-50" target="_blank">
                           <i class="fas fa-directions me-1 text-white"></i> 
                           <span class="text-white">Arah</span>
                        </a>
                    </div>
                </div>
            `);
            
            serviceMarkers.push(marker);
        });
        
        // Tampilkan daftar layanan terdekat
       // Tampilkan daftar layanan terdekat
const nearestServicesList = document.getElementById('nearest-services');
nearestServicesList.innerHTML = '';

if (nearbyServices.length === 0) {
    nearestServicesList.innerHTML = `
        <div class="list-group-item text-center p-4">
            <i class="fas fa-search fa-2x text-muted mb-3"></i>
            <p class="mb-0">Tidak ada ${selectedService === 'semua' ? 'layanan' : serviceNames[selectedService]} ditemukan dalam radius ${radius} km.</p>
            <small class="text-muted">Coba perbesar radius pencarian</small>
        </div>
    `;
} else {
    // Limit to first 10 results for better UX
    const displayServices = nearbyServices.slice(0, 10);
    
    displayServices.forEach(service => {
        nearestServicesList.innerHTML += `
            <div class="list-group-item service-list-item ${service.type}" 
                 onclick="focusOnService(${service.lat}, ${service.lng})">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center">
                            <div class="service-icon-small ${service.type} me-2">
                                ${serviceIcons[service.type]}
                            </div>
                            <strong>${service.name}</strong>
                        </div>
                        <div class="small text-muted mt-1">
                            <i class="fas fa-map-marker-alt me-1"></i> ${service.address}
                        </div>
                    </div>
                    <span class="badge bg-primary rounded-pill">${service.distance.toFixed(1)} km</span>
                </div>
            </div>
        `;
    });

    // Show "more results" message if needed
    if (nearbyServices.length > 10) {
        nearestServicesList.innerHTML += `
            <div class="list-group-item text-center small text-muted">
                + ${nearbyServices.length - 10} hasil lainnya dalam radius ${radius} km
            </div>
        `;
    }
}
}

// Function to focus on a specific service when clicked in the list
function focusOnService(lat, lng) {
    map.setView([lat, lng], 15);
    
    // Find the marker and open its popup
    serviceMarkers.forEach(marker => {
        const markerLatLng = marker.getLatLng();
        if (markerLatLng.lat === lat && markerLatLng.lng === lng) {
            marker.openPopup();
        }
    });
}

// Add legend to the map
function addLegend() {
    const legend = L.control({position: 'bottomleft'});
    
    legend.onAdd = function() {
        const div = L.DomUtil.create('div', 'info legend');
        div.style.backgroundColor = 'white';
        div.style.padding = '10px';
        div.style.borderRadius = '5px';
        div.style.boxShadow = '0 0 15px rgba(0,0,0,0.2)';
        
        div.innerHTML = `
            <div style="text-align: center; font-weight: bold; margin-bottom: 5px;">Keterangan</div>
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                <div style="background-color: #008000; width: 15px; height: 15px; border-radius: 50%; border: 2px solid white; margin-right: 5px;"></div>
                <span>Lokasi Anda</span>
            </div>
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                <div class="service-icon-small bengkel"></div>
                <span>Bengkel</span>
            </div>
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                <div class="service-icon-small puskesmas"></div>
                <span>Puskesmas</span>
            </div>
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                <div class="service-icon-small tambalban"></div>
                <span>Tambal Ban</span>
            </div>
            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                <div class="service-icon-small apotik"></div>
                <span>Apotik</span>
            </div>
            <div style="display: flex; align-items: center;">
                <div class="service-icon-small spbu"></div>
                <span>SPBU</span>
            </div>
        `;
        
        return div;
    };
    
    legend.addTo(map);
}

// Call the legend function after map initialization
setTimeout(function() {
    addLegend();
}, 1000);
</script>
@endsection