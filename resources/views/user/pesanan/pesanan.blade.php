@extends('user.user')

@section('content')
<div class="container mt-4">
    <div class="d-flex align-items-center mb-4">
        <i class="fas fa-shopping-bag text-primary me-2 fs-4"></i>
        <h3 class="mb-0 text-dark fw-bold">Pesanan Saya</h3>
    </div>

    <!-- Enhanced Tab Navigation -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-pills nav-fill" id="pesananTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-0 border-0 py-3" id="pending-tab" data-bs-toggle="tab" 
                            data-bs-target="#pending" type="button" role="tab" aria-controls="pending" aria-selected="true">
                        <i class="fas fa-clock text-warning me-2"></i>
                        <span class="fw-semibold">Pending</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-0 border-0 py-3" id="dikemas-tab" data-bs-toggle="tab" 
                            data-bs-target="#dikemas" type="button" role="tab" aria-controls="dikemas" aria-selected="false">
                        <i class="fas fa-box text-info me-2"></i>
                        <span class="fw-semibold">Dikemas</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-0 border-0 py-3" id="dikirim-tab" data-bs-toggle="tab" 
                            data-bs-target="#dikirim" type="button" role="tab" aria-controls="dikirim" aria-selected="false">
                        <i class="fas fa-truck text-primary me-2"></i>
                        <span class="fw-semibold">Dikirim</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-0 border-0 py-3" id="selesai-tab" data-bs-toggle="tab" 
                            data-bs-target="#selesai" type="button" role="tab" aria-controls="selesai" aria-selected="false">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <span class="fw-semibold">Selesai</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="pesananTabContent">
        <!-- Tab Pending -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel" aria-labelledby="pending-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-semibold">#</th>
                                    <th class="border-0 fw-semibold">Produk</th>
                                    <th class="border-0 fw-semibold">Detail</th>
                                    <th class="border-0 fw-semibold">Total Harga</th>
                                    <th class="border-0 fw-semibold">Status</th>
                                    <th class="border-0 fw-semibold">Pengiriman</th>
                                    <th class="border-0 fw-semibold">Tanggal</th>
                                    <th class="border-0 fw-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesanan as $item)
                                    @if ($item->payment_status == "Pending")
                                        <tr>
                                            <td class="align-middle">{{ $loop->iteration }}</td>
                                            <td class="align-middle">
                                                <img src="{{ asset('storage/produk/' . $item->product->product_img) }}" 
                                                     class="img-thumbnail rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            </td>
                                            <td class="align-middle">
                                                <div>
                                                    <h6 class="mb-1 fw-semibold">{{ $item->product->product_name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($item->product->product_desc, 50) }}</small>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="fw-bold text-dark">Rp. {{ number_format($item->total_paid, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-warning text-dark px-3 py-2">
                                                    <i class="fas fa-clock me-1"></i>{{ ucfirst($item->payment_status) }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                @if($item->delivery_method == 'kirim_ke_alamat')
                                                    <span class="badge bg-primary px-2 py-1">
                                                        <i class="fas fa-shipping-fast me-1"></i>Kirim ke Alamat
                                                    </span>
                                                @elseif($item->delivery_method == 'ambil_di_tempat')
                                                    <span class="badge bg-success px-2 py-1">
                                                        <i class="fas fa-store me-1"></i>Ambil di Tempat
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary px-2 py-1">{{ ucfirst($item->delivery_method) }}</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                                            data-bs-target="#detail{{ $item->id }}" title="Detail Pesanan">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @if($item->product->latitude && $item->product->longitude)
                                                        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                                                data-bs-target="#location{{ $item->id }}" title="Lihat Lokasi">
                                                            <i class="fas fa-map-marker-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p class="mb-0">Tidak ada pesanan yang pending.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Tab Dikemas -->
        <div class="tab-pane fade" id="dikemas" role="tabpanel" aria-labelledby="dikemas-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-semibold">#</th>
                                    <th class="border-0 fw-semibold">Produk</th>
                                    <th class="border-0 fw-semibold">Detail</th>
                                    <th class="border-0 fw-semibold">Total Harga</th>
                                    <th class="border-0 fw-semibold">Status</th>
                                    <th class="border-0 fw-semibold">Pengiriman</th>
                                    <th class="border-0 fw-semibold">Tanggal</th>
                                    <th class="border-0 fw-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesanan as $item)
                                    @if ($item->payment_status == "Berhasil" && ($item->status == 1 || $item->status == 0))
                                        <tr>
                                            <td class="align-middle">{{ $loop->iteration }}</td>
                                            <td class="align-middle">
                                                <img src="{{ asset('storage/produk/' . $item->product->product_img) }}" 
                                                     class="img-thumbnail rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            </td>
                                            <td class="align-middle">
                                                <div>
                                                    <h6 class="mb-1 fw-semibold">{{ $item->product->product_name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($item->product->product_desc, 50) }}</small>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="fw-bold text-dark">Rp. {{ number_format($item->total_paid, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-info text-white px-3 py-2">
                                                    <i class="fas fa-box me-1"></i>Dikemas
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                @if($item->delivery_method == 'kirim_ke_alamat')
                                                    <span class="badge bg-primary px-2 py-1">
                                                        <i class="fas fa-shipping-fast me-1"></i>Kirim ke Alamat
                                                    </span>
                                                @elseif($item->delivery_method == 'ambil_di_tempat')
                                                    <span class="badge bg-success px-2 py-1">
                                                        <i class="fas fa-store me-1"></i>Ambil di Tempat
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary px-2 py-1">{{ ucfirst($item->delivery_method) }}</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                                            data-bs-target="#detail{{ $item->id }}" title="Detail Pesanan">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @if($item->product->latitude && $item->product->longitude)
                                                        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                                                data-bs-target="#location{{ $item->id }}" title="Lihat Lokasi">
                                                            <i class="fas fa-map-marker-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-box fa-3x mb-3"></i>
                                                <p class="mb-0">Tidak ada pesanan yang dikemas.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Dikirim -->
        <div class="tab-pane fade" id="dikirim" role="tabpanel" aria-labelledby="dikirim-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-semibold">#</th>
                                    <th class="border-0 fw-semibold">Produk</th>
                                    <th class="border-0 fw-semibold">Detail</th>
                                    <th class="border-0 fw-semibold">Total Harga</th>
                                    <th class="border-0 fw-semibold">Status</th>
                                    <th class="border-0 fw-semibold">Pengiriman</th>
                                    <th class="border-0 fw-semibold">Tanggal</th>
                                    <th class="border-0 fw-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesanan as $item)
                                    @if ($item->payment_status == "Berhasil" && $item->status == 2)
                                        <tr>
                                            <td class="align-middle">{{ $loop->iteration }}</td>
                                            <td class="align-middle">
                                                <img src="{{ asset('storage/produk/' . $item->product->product_img) }}" 
                                                     class="img-thumbnail rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            </td>
                                            <td class="align-middle">
                                                <div>
                                                    <h6 class="mb-1 fw-semibold">{{ $item->product->product_name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($item->product->product_desc, 50) }}</small>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="fw-bold text-dark">Rp. {{ number_format($item->total_paid, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-primary px-3 py-2">
                                                    <i class="fas fa-truck me-1"></i>Dikirim
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                @if($item->delivery_method == 'kirim_ke_alamat')
                                                    <span class="badge bg-primary px-2 py-1">
                                                        <i class="fas fa-shipping-fast me-1"></i>Kirim ke Alamat
                                                    </span>
                                                @elseif($item->delivery_method == 'ambil_di_tempat')
                                                    <span class="badge bg-success px-2 py-1">
                                                        <i class="fas fa-store me-1"></i>Ambil di Tempat
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary px-2 py-1">{{ ucfirst($item->delivery_method) }}</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                                            data-bs-target="#detail{{ $item->id }}" title="Detail Pesanan">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @if($item->product->latitude && $item->product->longitude)
                                                        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                                                data-bs-target="#location{{ $item->id }}" title="Lihat Lokasi">
                                                            <i class="fas fa-map-marker-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-truck fa-3x mb-3"></i>
                                                <p class="mb-0">Tidak ada pesanan yang dikirim.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab Selesai -->
        <div class="tab-pane fade" id="selesai" role="tabpanel" aria-labelledby="selesai-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-semibold">#</th>
                                    <th class="border-0 fw-semibold">Produk</th>
                                    <th class="border-0 fw-semibold">Detail</th>
                                    <th class="border-0 fw-semibold">Total Harga</th>
                                    <th class="border-0 fw-semibold">Status</th>
                                    <th class="border-0 fw-semibold">Pengiriman</th>
                                    <th class="border-0 fw-semibold">Tanggal</th>
                                    <th class="border-0 fw-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesanan as $item)
                                    @if ($item->payment_status == "Berhasil" && $item->status == 3)
                                        <tr>
                                            <td class="align-middle">{{ $loop->iteration }}</td>
                                            <td class="align-middle">
                                                <img src="{{ asset('storage/produk/' . $item->product->product_img) }}" 
                                                     class="img-thumbnail rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            </td>
                                            <td class="align-middle">
                                                <div>
                                                    <h6 class="mb-1 fw-semibold">{{ $item->product->product_name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($item->product->product_desc, 50) }}</small>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="fw-bold text-dark">Rp. {{ number_format($item->total_paid, 0, ',', '.') }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-success px-3 py-2">
                                                    <i class="fas fa-check-circle me-1"></i>Selesai
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                @if($item->delivery_method == 'kirim_ke_alamat')
                                                    <span class="badge bg-primary px-2 py-1">
                                                        <i class="fas fa-shipping-fast me-1"></i>Kirim ke Alamat
                                                    </span>
                                                @elseif($item->delivery_method == 'ambil_di_tempat')
                                                    <span class="badge bg-success px-2 py-1">
                                                        <i class="fas fa-store me-1"></i>Ambil di Tempat
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary px-2 py-1">{{ ucfirst($item->delivery_method) }}</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</small>
                                            </td>
                                            <td class="align-middle">
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                                            data-bs-target="#detail{{ $item->id }}" title="Detail Pesanan">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @if($item->product->latitude && $item->product->longitude)
                                                        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                                                data-bs-target="#location{{ $item->id }}" title="Lihat Lokasi">
                                                            <i class="fas fa-map-marker-alt"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                                <p class="mb-0">Tidak ada pesanan yang selesai.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach ($pesanan as $item)
<!-- Enhanced Modal Detail Pesanan -->
<div class="modal fade" id="detail{{ $item->id }}" tabindex="-1" aria-labelledby="detailLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-primary text-white">
                <h1 class="modal-title fs-5 fw-bold" id="detailLabel{{ $item->id }}">
                    <i class="fas fa-receipt me-2"></i>Detail Pesanan #{{ $item->id }}
                </h1>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-5">
                        <img src="{{ asset('storage/produk/' . $item->product->product_img) }}" alt="Produk"
                            class="img-fluid rounded shadow-sm mb-3" style="width: 100%; height: 250px; object-fit: cover;">
                    </div>
                    <div class="col-md-7">
                        <h5 class="fw-bold text-dark mb-3">{{ $item->product->product_name }}</h5>
                        <p class="text-muted mb-3">{{ $item->product->product_desc }}</p>
                        
                        <div class="card bg-light border-0 p-3">
                            <div class="row mb-2">
                                <div class="col-6">Harga Produk:</div>
                                <div class="col-6 text-end fw-semibold">Rp. {{ number_format($item->product->product_price, 0, ',', '.') }}</div>
                            </div>
                            
                            <div class="row mb-2">
                                <div class="col-6">Metode Pengiriman:</div>
                                <div class="col-6 text-end">
                                    @if($item->delivery_method == 'kirim_ke_alamat')
                                        <span class="badge bg-primary">Kirim ke Alamat</span>
                                    @elseif($item->delivery_method == 'ambil_di_tempat')
                                        <span class="badge bg-success">Ambil di Tempat</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($item->delivery_method) }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($item->delivery_method == 'kirim_ke_alamat')
                            <div class="row mb-2">
                                <div class="col-6">Ongkos Kirim:</div>
                                <div class="col-6 text-end">Rp. {{ number_format(2000, 0, ',', '.') }}</div>
                            </div>
                            @endif
                            
                            <div class="row mb-2">
                                <div class="col-6">Biaya Admin:</div>
                                <div class="col-6 text-end">Rp. {{ number_format(2000, 0, ',', '.') }}</div>
                            </div>
                            
                            <hr class="my-2">
                            
                            <div class="row mb-2">
                                <div class="col-6 fw-bold">Total Harga:</div>
                                <div class="col-6 text-end fw-bold text-primary fs-5">Rp. {{ number_format($item->total_paid, 0, ',', '.') }}</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-6">Metode Pembayaran:</div>
                                <div class="col-6 text-end">
                                    <span class="badge bg-info">{{ ucfirst($item->payment_method) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                @if($item->status == 2 || $item->status == 3)
                    <form action="{{ route('user.updatePackage', ['id' => $item->id]) }}" method="POST" class="me-2">
                        @csrf
                        <button type="submit" class="btn btn-warning text-white @if($item->status == 3) disabled @endif">
                            <i class="fas fa-check me-1"></i>Diterima
                        </button>
                    </form>
                @endif
                <a href="{{ route('user.payment.payment', ['id' => $item->id]) }}" 
                    class="btn btn-success @if($item->payment_status != 'Pending') disabled @endif">
                    <i class="fas fa-credit-card me-1"></i>Selesaikan Pembayaran
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lokasi Produk -->
@if($item->product->latitude && $item->product->longitude)
<div class="modal fade" id="location{{ $item->id }}" tabindex="-1" aria-labelledby="locationLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-success text-white">
                <h1 class="modal-title fs-5 fw-bold" id="locationLabel{{ $item->id }}">
                    <i class="fas fa-map-marker-alt me-2"></i>Lokasi Produk: {{ $item->product->product_name }}
                </h1>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Embedded Google Maps -->
                <iframe width="100%" height="400" frameborder="0" style="border:0"
                    src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&q={{ $item->product->latitude }},{{ $item->product->longitude }}&zoom=15"
                    allowfullscreen>
                </iframe>

            </div>
            <div class="modal-footer bg-light">
                <div class="d-flex justify-content-between w-100 align-items-center">
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-map-pin me-1"></i>
                            Koordinat: {{ $item->product->latitude }}, {{ $item->product->longitude }}
                        </small>
                    </div>
                    <div>
                        <a href="https://www.google.com/maps?q={{ $item->product->latitude }},{{ $item->product->longitude }}" 
                           target="_blank" class="btn btn-success btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>Buka di Google Maps
                        </a>
                        <a href="https://maps.google.com/maps?daddr={{ $item->product->latitude }},{{ $item->product->longitude }}" 
                           target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-directions me-1"></i>Petunjuk Arah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

<!-- Custom CSS untuk tampilan yang lebih menarik -->
<style>
.nav-pills .nav-link {
    color: #6c757d;
    transition: all 0.3s ease;
}

.nav-pills .nav-link.active {
    background: linear-gradient(45deg, #cdcdcd, #cdcdcd);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
}

.nav-pills .nav-link:hover:not(.active) {
    background-color: #f8f9fa;
    transform: translateY(-1px);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
    transform: scale(1.01);
    transition: all 0.2s ease;
}

.img-thumbnail {
    transition: transform 0.2s ease;
}

.img-thumbnail:hover {
    transform: scale(1.05);
}

.badge {
    font-size: 0.75em;
    font-weight: 500;
}

.btn-group .btn {
    transition: all 0.2s ease;
}

.btn-group .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.modal-content {
    border-radius: 15px;
    overflow: hidden;
}

.modal-header {
    border-bottom: none;
}

.modal-footer {
    border-top: 1px solid #dee2e6;
}

.card {
    transition: all 0.3s ease;
    border-radius: 12px;
}

.card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-bottom: 5px;
    }
    
    .nav-pills .nav-link {
        font-size: 0.875rem;
        padding: 0.5rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

/* Loading animation untuk iframe maps */
iframe {
    background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
    background-size: 400% 400%;
    animation: loading 2s ease-in-out infinite;
}

@keyframes loading {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>

<!-- JavaScript untuk fitur tambahan -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tooltip untuk tombol-tombol
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Animasi smooth untuk tab switching
    var triggerTabList = [].slice.call(document.querySelectorAll('#pesananTab button'));
    triggerTabList.forEach(function (triggerEl) {
        var tabTrigger = new bootstrap.Tab(triggerEl);
        
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault();
            tabTrigger.show();
        });
    });

    // Auto refresh untuk status pesanan (opsional)
    // setInterval(function() {
    //     // Code untuk refresh status pesanan via AJAX
    //     console.log('Checking for order updates...');
    // }, 30000); // 30 detik

    // Konfirmasi sebelum update status
    document.querySelectorAll('form[action*="updatePackage"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin telah menerima pesanan ini?')) {
                e.preventDefault();
            }
        });
    });
});

// Fungsi untuk copy koordinat ke clipboard
function copyCoordinates(lat, lng) {
    const coordinates = lat + ', ' + lng;
    navigator.clipboard.writeText(coordinates).then(function() {
        // Tampilkan notifikasi sukses
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <strong class="me-auto">Berhasil</strong>
                </div>
                <div class="toast-body">
                    Koordinat berhasil disalin: ${coordinates}
                </div>
            </div>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 3000);
    });
}
</script>

@endsection