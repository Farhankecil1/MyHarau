@extends('seller.master')

@section('head')
<!-- CSS untuk Bootstrap, Leaflet dan tampilan responsif -->
<style>

 /* Mobile Order List Styles */

 
 .mobile-order-list .order-card {
        transition: all 0.2s ease;
        border: none;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    
    .mobile-order-list .order-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    
    /* Modal Responsive Styles */
    @media (max-width: 767px) {
        .modal-footer .btn {
            margin-bottom: 8px;
            width: 100%;
        }
        
        .route-info {
            padding: 10px;
        }
        
        .modal-dialog {
            margin: 10px;
            max-width: calc(100% - 20px);
        }
    }
    
    /* Loading Spinner for Route */
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(0, 0, 0, 0.1);
        border-radius: 50%;
        border-top-color: #0d6efd;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .map-container {
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .map-search-box {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1000;
        background: white;
        padding: 5px;
        border-radius: 4px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    
    .leaflet-container {
        border-radius: 0.25rem;
    }
    
    .location-info {
        margin-top: 10px;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 4px;
        font-size: 0.9rem;
    }
    
    .badge {
        font-size: 0.85rem;
    }

    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
        .modal-dialog.modal-lg {
            margin: 0.5rem;
            max-width: 100%;
        }
        
        .map-controls {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .table-responsive {
            font-size: 0.9rem;
        }
        
        .modal-body {
            padding: 0.75rem;
        }
        
        .location-info .row {
            flex-direction: column;
        }
        
        .location-info .col-md-4 {
            margin-top: 10px;
        }
        
        #map-container img {
            max-width: 100%;
        }
        
        .card-body {
            padding: 0.75rem;
        }
        
        .product-info-mobile {
            font-size: 0.85rem;
        }
    }
    
    /* Styling untuk rute */
    .route-control {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 999;
        background: white;
        padding: 8px;
        border-radius: 4px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    
    .route-info {
        margin-top: 10px;
        padding: 8px 12px;
        background-color: #e9f7ef;
        border-left: 3px solid #2ecc71;
        border-radius: 3px;
        font-size: 0.9rem;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 1rem;
        height: 1rem;
        border: 2px solid rgba(0, 0, 0, 0.1);
        border-left-color: #09f;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('content')
<div class="pagetitle">
    <h1>Daftar Pesanan</h1>
</div>
<!-- End Page Title -->

<section class="section daftarPesanan">
    <!-- Alert Success -->
    <div id="alert-success" class="alert alert-success alert-dismissible fade show" style="display: none;" role="alert">
        <span id="alert-message"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Tabel Data Pesanan -->
    <div class="card">
        <div class="card-body">
            <!-- Mobile Card View (for small screens) -->
            <div class="d-md-none mobile-order-list">
                @foreach ($pesanan as $item)
                <div class="card mb-3 order-card">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <span>Order #{{ $item->id }}</span>
                        <span class="badge {{ $item->payment_status === 'Berhasil' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($item->payment_status) }}
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex mb-2">
                            <img src="{{ asset('storage/produk/' . $item->product->product_img) }}"
                                alt="{{ $item->product->product_name }}" 
                                class="me-2 rounded" style="width: 60px; height: 60px; object-fit: cover;">
                            <div>
                                <h6 class="mb-1">{{ $item->product->product_name }}</h6>
                                <p class="mb-0 text-muted small">{{ \Carbon\Carbon::parse($item->payment_date)->format('d-m-Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 text-muted">Harga:</div>
                            <div class="col-6 text-end">Rp {{ number_format($item->product->product_price, 0, ',', '.') }}</div>
                            
                            <div class="col-6 text-muted">Jumlah:</div>
                            <div class="col-6 text-end">{{ $item->quantity }}</div>
                            
                            <div class="col-6 fw-bold">Total:</div>
                            <div class="col-6 text-end fw-bold">Rp {{ number_format($item->total_paid, 0, ',', '.') }}</div>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detail{{ $item->id }}">
                                <i class="bi bi-eye-fill text-white"></i> Detail
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Desktop Table View (for medium screens and up) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover datatable">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Status Pembayaran</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/produk/' . $item->product->product_img) }}"
                                        alt="{{ $item->product->product_name }}" 
                                        class="me-2 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    <span>{{ $item->product->product_name }}</span>
                                </div>
                            </td>
                            <td>Rp {{ number_format($item->product->product_price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->total_paid, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $item->payment_status === 'Berhasil' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($item->payment_status) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->payment_date)->format('d-m-Y H:i') }}</td>
                            <td>
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detail{{ $item->id }}">
                                    <i class="bi bi-eye-fill text-white"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach ($pesanan as $item)
    <!-- Modal Detail Pesanan -->
    <div class="modal fade" id="detail{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">Detail Pesanan #{{ $item->id }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <img src="{{ asset('storage/produk/' . $item->product->product_img) }}" alt="Produk"
                                class="img-fluid rounded shadow-sm mb-3" style="width: 100%; height: 250px; object-fit: cover;">
                        </div>
                        <div class="col-md-7">
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-person-circle me-2"></i>Informasi Pembeli</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-wrap align-items-center mb-2">
                                        <h5 class="fw-bold mb-0 me-2">{{ $item->user->name ?? 'User tidak diketahui' }}</h5>
                                        <span class="badge bg-secondary">{{ $item->user->phone_number }}</span>
                                    </div>
                                    <p class="mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $item->user->address }}</p>
                                </div>
                            </div>

                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-box-seam me-2"></i>Informasi Produk</h6>
                                </div>
                                <div class="card-body product-info-mobile">
                                    <h5 class="fw-bold text-primary mb-3">{{ $item->product->product_name }}</h5>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td>Harga Produk</td>
                                                <td class="text-end fw-bold">Rp {{ number_format($item->product->product_price * $item->quantity, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Kuantitas</td>
                                                <td class="text-end">{{ $item->quantity }} item</td>
                                            </tr>
                                            <tr>
                                                <td>Ongkos Kirim</td>
                                                <td class="text-end">Rp {{ number_format(2000, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Biaya Admin</td>
                                                <td class="text-end">Rp {{ number_format(2000, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="fw-bold">Total Pembayaran</td>
                                                <td class="text-end fw-bold text-success">Rp {{ number_format($item->total_paid, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Metode Pembayaran</td>
                                                <td class="text-end"><span class="badge bg-info">{{ ucfirst($item->payment_method) }}</span></td>
                                            </tr>
                                            <tr>
                                                <td>Status Pembayaran</td>
                                                <td class="text-end">
                                                    <span class="badge {{ $item->payment_status === 'Berhasil' ? 'bg-success' : 'bg-warning' }}">
                                                        {{ ucfirst($item->payment_status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>  Metode Pengiriman </td>
                                                <td class="text-end"><span class="badge bg-info">{{ ucfirst($item->delivery_method) }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Peta Lokasi - Awalnya tersembunyi -->
                    <div id="map-container-{{ $item->id }}" class="mt-3" style="display: none;">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Lokasi Pengiriman</h6>
                                @if($item->user->latitude && $item->user->longitude)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>Lokasi tersedia
                                </span>
                                @else
                                <span class="badge bg-warning">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Gunakan pencarian untuk menemukan lokasi
                                </span>
                                @endif
                            </div>
                            <div class="card-body p-0">
                                <div class="map-container">
                                    <div id="map-{{ $item->id }}" style="height: 350px;"></div>
                                    <!-- Kontrol Rute -->
                                    <div class="route-control">
                                        <button class="btn btn-primary btn-sm find-route-btn" id="find-route-btn-{{ $item->id }}" 
                                            onclick="findRoute({{ $item->id }})">
                                            <i class="bi bi-signpost-2 me-1"></i>Cari Rute
                                        </button>
                                        <div id="route-loader-{{ $item->id }}" style="display: none;">
                                            <span class="loading-spinner me-2"></span>Mencari rute...
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Info Rute -->
                                <div id="route-info-{{ $item->id }}" class="route-info" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                        <div>
                                            <h6 class="mb-1"><i class="bi bi-signpost-2-fill text-success me-2"></i>Informasi Rute</h6>
                                            <p class="mb-0" id="route-distance-{{ $item->id }}">Jarak: -</p>
                                            <p class="mb-0" id="route-duration-{{ $item->id }}">Estimasi waktu: -</p>
                                        </div>
                                        <a href="#" class="btn btn-sm btn-outline-primary mt-2 mt-md-0" id="open-maps-link-{{ $item->id }}" 
                                           target="_blank" onclick="openInGoogleMaps({{ $item->id }})">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Maps
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="location-info p-3">
                                    <div class="row">
                                        <div class="col-md-8 mb-3 mb-md-0">
                                            <p class="mb-1"><i class="bi bi-house-door-fill me-2 text-primary"></i><strong>Alamat:</strong> {{ $item->user->address }}</p>
                                            <p class="mb-1"><i class="bi bi-person-fill me-2 text-primary"></i><strong>Penerima:</strong> {{ $item->user->name }}</p>
                                            <p class="mb-0"><i class="bi bi-telephone-fill me-2 text-primary"></i><strong>Kontak:</strong> {{ $item->user->phone_number }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-1"><i class="bi bi-geo-fill me-2 text-danger"></i><strong>Koordinat:</strong></p>
                                            <div class="input-group input-group-sm mb-1">
                                                <span class="input-group-text">Lat</span>
                                                <input type="text" class="form-control" id="display-lat-{{ $item->id }}" readonly>
                                            </div>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">Lng</span>
                                                <input type="text" class="form-control" id="display-lng-{{ $item->id }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="w-100 d-flex flex-wrap justify-content-between">
                        <button type="button" class="btn btn-secondary mb-2 mb-md-0" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Tutup
                        </button>
                        
                        @if($item->payment_status == 'Berhasil' && $item->status != 2)
                            @if($item->status == 0)
                                <form action="{{ route('update.status.pesanan', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i>Konfirmasi Pembayaran
                                    </button>
                                </form>
                            @elseif($item->status == 1)
                                <div class="d-flex flex-column flex-md-row">
                                    <button type="button" class="btn btn-primary mb-2 mb-md-0 me-md-2" id="show-map-btn-{{ $item->id }}" onclick="showMap({{ $item->id }})">
                                        <i class="bi bi-truck me-1"></i>Atur Pengiriman
                                    </button>
                                    <form action="{{ route('update.status.pesanan', ['id' => $item->id]) }}" method="POST" class="d-inline" id="pengiriman-form-{{ $item->id }}" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="lat" id="lat-{{ $item->id }}">
                                        <input type="hidden" name="lng" id="lng-{{ $item->id }}">
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-send me-1"></i>Konfirmasi Pengiriman
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @elseif($item->status == 2)
                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="bi bi-hourglass-split me-1"></i>Menunggu Konfirmasi
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        showConfirmButton: true,
        confirmButtonText: 'OK'
    });
</script>
@endif


    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>
    
    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
        
    <!-- Leaflet Search Plugin untuk geocoding -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    
    <!-- Leaflet Routing Machine untuk rute -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    
    <script>
        // Fungsi untuk menampilkan alert sukses
        function showAlert(message) {
            const alertDiv = document.getElementById('alert-success');
            const alertMessage = document.getElementById('alert-message');
            alertMessage.innerText = message;
            alertDiv.style.display = 'block';
            
            // Auto-hide setelah 5 detik
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 5000);
        }

        // Fungsi untuk menampilkan peta dan form pengiriman
        function showMap(orderId) {
            // Sembunyikan tombol Atur Pengiriman
            document.getElementById('show-map-btn-' + orderId).style.display = 'none';
            
            // Tampilkan container peta dan form pengiriman
            document.getElementById('map-container-' + orderId).style.display = 'block';
            document.getElementById('pengiriman-form-' + orderId).style.display = 'inline';
            
            // Inisialisasi peta
            initMap(orderId);
        }

        // Maps object storage
        const maps = {};
        const markers = {};
        const routeControls = {};
        let currentPosition = null;

        // Fungsi untuk inisialisasi peta dengan Leaflet
        function initMap(orderId) {
            // Default lokasi (jika geocoding gagal)
            @foreach ($pesanan as $item)
            @if($item->user->latitude && $item->user->longitude)
            // Gunakan koordinat dari database jika tersedia
            const lat{{ $item->id }} = {{ $item->user->latitude ?? '-6.2088' }};
            const lng{{ $item->id }} = {{ $item->user->longitude ?? '106.8456' }};
            @else
            // Koordinat default jika tidak ada di database
            const lat{{ $item->id }} = -6.2088; // Jakarta
            const lng{{ $item->id }} = 106.8456;
            @endif
            @endforeach
            
            // Ambil koordinat yang sesuai dengan orderId
            const userLat = eval('lat' + orderId);
            const userLng = eval('lng' + orderId);
            
            // Get user address from data
            @foreach ($pesanan as $item)
            const address{{ $item->id }} = "{{ $item->user->address }}";
            @endforeach
            const userAddress = eval('address' + orderId);
            
            // Inisialisasi map dengan Leaflet
            if (!maps[orderId]) {
                maps[orderId] = L.map('map-' + orderId).setView([userLat, userLng], 15);
                
                // Tambahkan tile layer (OpenStreetMap)
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(maps[orderId]);
                
                // Tambahkan marker untuk lokasi user
                markers[orderId] = L.marker([userLat, userLng], {
                    draggable: true,
                    title: "Lokasi Pengiriman"
                }).addTo(maps[orderId]);
                
                // Tambahkan popup dengan alamat
                markers[orderId].bindPopup("<strong>Alamat Pengiriman:</strong><br>" + userAddress).openPopup();
                
                // Update form values saat marker dipindahkan
                markers[orderId].on('dragend', function(e) {
                    const newLat = markers[orderId].getLatLng().lat;
                    const newLng = markers[orderId].getLatLng().lng;
                    document.getElementById('lat-' + orderId).value = newLat;
                    document.getElementById('lng-' + orderId).value = newLng;
                    document.getElementById('display-lat-' + orderId).value = newLat;
                    document.getElementById('display-lng-' + orderId).value = newLng;
                    
                    // Jika ada rute, perbarui rute
                    if (routeControls[orderId]) {
                        updateRoute(orderId, currentPosition, [newLat, newLng]);
                    }
                });
                
                // Set initial values
                document.getElementById('lat-' + orderId).value = userLat;
                document.getElementById('lng-' + orderId).value = userLng;
                document.getElementById('display-lat-' + orderId).value = userLat;
                document.getElementById('display-lng-' + orderId).value = userLng;
                
                // Tambahkan geocoder control untuk pencarian alamat
                const geocoder = L.Control.geocoder({
                    defaultMarkGeocode: false
                }).on('markgeocode', function(e) {
                    const bbox = e.geocode.bbox;
                    const poly = L.polygon([
                        bbox.getSouthEast(),
                        bbox.getNorthEast(),
                        bbox.getNorthWest(),
                        bbox.getSouthWest()
                    ]);
                    maps[orderId].fitBounds(poly.getBounds());
                    
                    // Update marker position
                    markers[orderId].setLatLng(e.geocode.center);
                    
                    // Update form values
                    const newLat = e.geocode.center.lat;
                    const newLng = e.geocode.center.lng;
                    document.getElementById('lat-' + orderId).value = newLat;
                    document.getElementById('lng-' + orderId).value = newLng;
                    document.getElementById('display-lat-' + orderId).value = newLat;
                    document.getElementById('display-lng-' + orderId).value = newLng;
                    
                    // Jika ada rute, perbarui rute
                    if (routeControls[orderId]) {
                        updateRoute(orderId, currentPosition, [newLat, newLng]);
                    }
                }).addTo(maps[orderId]);
                
                // Tambahkan tombol lokasi saya
                L.control.locate({
                    position: 'topright',
                    strings: {
                        title: "Lokasi Saya"
                    },
                    locateOptions: {
                        enableHighAccuracy: true
                    }
                }).addTo(maps[orderId]);
                
                // Refresh map setelah modal terbuka (penting untuk rendering peta dengan benar)
                $('#detail' + orderId).on('shown.bs.modal', function () {
                    setTimeout(function() {
                        maps[orderId].invalidateSize();
                    }, 100);
                });
            }
        }
        
        // Fungsi untuk mencari rute dari posisi saat ini ke lokasi user
        function findRoute(orderId) {
            // Tampilkan loading
            document.getElementById('find-route-btn-' + orderId).style.display = 'none';
            document.getElementById('route-loader-' + orderId).style.display = 'block';
            
            // Dapatkan lokasi user dari marker
            const userLat = parseFloat(document.getElementById('lat-' + orderId).value);
            const userLng = parseFloat(document.getElementById('lng-' + orderId).value);
            const userLocation = [userLat, userLng];
            
            // Dapatkan lokasi saat ini menggunakan Geolocation API
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        // Lokasi ditemukan
                        const myLat = position.coords.latitude;
                        const myLng = position.coords.longitude;
                        currentPosition = [myLat, myLng];
                        
                        // Tambahkan marker untuk lokasi saat ini
                        const currentLocationMarker = L.marker([myLat, myLng], {
                            icon: L.divIcon({
                                html: '<div style="background-color: #4285F4; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white;"></div>',
                                className: 'current-location-marker',
                                iconSize: [16, 16],
                                iconAnchor: [8, 8]
                            })
                        }).addTo(maps[orderId]);
                        
                        currentLocationMarker.bindPopup("<strong>Lokasi Anda</strong>").openPopup();
                        
                        // Tampilkan rute
                        showRoute(orderId, currentPosition, userLocation);
                    },
                    function(error) {
                        // Error mendapatkan lokasi
                        console.error("Error mendapatkan lokasi:", error);
                        alert("Tidak dapat menemukan lokasi Anda. Gunakan lokasi default.");
                        
                        // Gunakan lokasi default (Jakarta)
                        currentPosition = [-6.2088, 106.8456];
                        showRoute(orderId, currentPosition, userLocation);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                alert("Geolocation tidak didukung oleh browser Anda.");
                document.getElementById('find-route-btn-' + orderId).style.display = 'block';
                document.getElementById('route-loader-' + orderId).style.display = 'none';
            }
        }
        
        // Fungsi untuk menampilkan rute
        function showRoute(orderId, from, to) {
            // Hapus rute yang ada jika ada
            if (routeControls[orderId]) {
                maps[orderId].removeControl(routeControls[orderId]);
            }
            
            // Tambahkan rute baru
            routeControls[orderId] = L.Routing.control({
                waypoints: [
                    L.latLng(from[0], from[1]),
                    L.latLng(to[0], to[1])
                ],
                routeWhileDragging: true,
                showAlternatives: true,
                fitSelectedRoutes: true,
                lineOptions: {
                    styles: [{color: '#3388ff', opacity: 0.8, weight: 6}]
                },
                altLineOptions: {
                    styles: [{color: '#888', opacity: 0.5, weight: 5}]
                },
                createMarker: function() { return null; }, // Tidak menambahkan marker baru karena sudah ada
                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1',
                    profile: 'driving'
                })
            }).addTo(maps[orderId]);
            
            // Event saat rute selesai dihitung
            routeControls[orderId].on('routesfound', function(e) {
                const routes = e.routes;
                const summary = routes[0].summary;
                
                // Format jarak dan durasi
                const distance = (summary.totalDistance / 1000).toFixed(1); // km
                const duration = Math.round(summary.totalTime / 60); // menit
                
                // Tampilkan informasi rute
                document.getElementById('route-info-' + orderId).style.display = 'block';
                document.getElementById('route-distance-' + orderId).innerHTML = '<i class="bi bi-signpost me-1"></i><strong>Jarak:</strong> ' + distance + ' km';
                document.getElementById('route-duration-' + orderId).innerHTML = '<i class="bi bi-clock me-1"></i><strong>Estimasi waktu:</strong> ' + duration + ' menit';
                
                // Link untuk membuka di Google Maps
                const userLat = parseFloat(document.getElementById('lat-' + orderId).value);
                const userLng = parseFloat(document.getElementById('lng-' + orderId).value);
                document.getElementById('open-maps-link-' + orderId).setAttribute('data-lat', userLat);
                document.getElementById('open-maps-link-' + orderId).setAttribute('data-lng', userLng);
                
                // Sembunyikan loading
                document.getElementById('route-loader-' + orderId).style.display = 'none';
                document.getElementById('find-route-btn-' + orderId).style.display = 'block';
            });
            
            // Error handling
            routeControls[orderId].on('routingerror', function(e) {
                console.error('Routing error:', e.error);
                alert('Error dalam menghitung rute: ' + e.error.message);
                
                // Sembunyikan loading
                document.getElementById('route-loader-' + orderId).style.display = 'none';
                document.getElementById('find-route-btn-' + orderId).style.display = 'block';
            });
        }
        
        // Fungsi untuk memperbarui rute saat lokasi berubah
        function updateRoute(orderId, from, to) {
            if (routeControls[orderId]) {
                routeControls[orderId].setWaypoints([
                    L.latLng(from[0], from[1]),
                    L.latLng(to[0], to[1])
                ]);
            }
        }
        
        // Fungsi untuk membuka Google Maps
        function openInGoogleMaps(orderId) {
            const userLat = document.getElementById('open-maps-link-' + orderId).getAttribute('data-lat');
            const userLng = document.getElementById('open-maps-link-' + orderId).getAttribute('data-lng');
            
            if (currentPosition && userLat && userLng) {
                const mapsUrl = `https://www.google.com/maps/dir/${currentPosition[0]},${currentPosition[1]}/${userLat},${userLng}`;
                window.open(mapsUrl, '_blank');
            } else {
                alert('Lokasi tidak tersedia.');
            }
            
            // Mencegah event default
            return false;
        }
        
        // Cek jika ada parameter success di URL untuk menampilkan alert
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('success')) {
                showAlert(urlParams.get('message') || 'Operasi berhasil dilakukan');
            }
        }
    </script>
    
    <!-- Leaflet Locate Control untuk mendeteksi lokasi pengguna -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol/dist/L.Control.Locate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol/dist/L.Control.Locate.min.js"></script>
</section>
@endsection