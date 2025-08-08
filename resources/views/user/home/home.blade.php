@extends('user.user')

@section('content')
<!-- Mobile Search Modal -->
<div class="modal fade" id="mobileSearchModal" tabindex="-1" aria-labelledby="mobileSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="mobileSearchModalLabel">Cari Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control form-control-lg" placeholder="Cari produk di sini..." aria-label="Cari produk">
                    <button class="btn btn-success" type="button"><i class="bi bi-search"></i></button>
                </div>
                <div class="recent-searches">
                    <h6 class="mb-3">Pencarian Terkini</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark border">Kerajinan tangan</span>
                        <span class="badge bg-light text-dark border">Makanan organik</span>
                        <span class="badge bg-light text-dark border">Pakaian tradisional</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hero Section for Marketplace -->
<section class="marketplace-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="hero-title">Marketplace <span class="text-success">MyHarau</span></h1>
                    <p class="hero-subtitle">Temukan produk lokal dari pelaku UMKM di sekitar Lembah Harau. Dukung ekonomi lokal dengan berbelanja produk berkualitas dari para pelaku usaha di sekitar Anda.</p>
                    
                    <!-- Desktop Search -->
                    <div class="search-box d-none d-md-block">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" placeholder="Cari produk di sini..." aria-label="Cari produk">
                            <button class="btn btn-success" type="button"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    
                    <!-- Mobile Search Button -->
                    <div class="d-md-none">
                        <button class="btn btn-success btn-lg w-100" data-bs-toggle="modal" data-bs-target="#mobileSearchModal">
                            <i class="bi bi-search me-2"></i>Cari Produk
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image">
                    <img src="{{ asset('assets/img/marketplace-hero.png') }}" alt="Marketplace MyHarau" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filter Toggle -->
<div class="mobile-filter-toggle d-lg-none sticky-top bg-white border-bottom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center py-3">
            <button class="btn btn-outline-success btn-sm" data-bs-toggle="offcanvas" data-bs-target="#mobileFilters">
                <i class="bi bi-funnel me-2"></i>Filter
            </button>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                    Urutkan
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-clock me-2"></i>Terbaru</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-up me-2"></i>Harga Terendah</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-down me-2"></i>Harga Tertinggi</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-fire me-2"></i>Terlaris</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Filters Offcanvas -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileFilters" aria-labelledby="mobileFiltersLabel">
    <div class="offcanvas-header bg-success text-white">
        <h5 class="offcanvas-title" id="mobileFiltersLabel">Filter Produk</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="filter-content">
            <!-- Categories -->
            <div class="filter-section">
                <h6 class="filter-title">Kategori Produk</h6>
                <div class="category-list">
                    @php
                        $kategoriList = [
                            ['nama' => 'Semua Produk', 'icon' => 'bi-grid-3x3-gap'],
                            ['nama' => 'Makanan dan Minuman', 'icon' => 'bi-egg-fried'],
                            ['nama' => 'Pakaian', 'icon' => 'bi-bag-heart'],
                            ['nama' => 'Aksesoris', 'icon' => 'bi-gem'],
                            ['nama' => 'Kerajinan Tangan', 'icon' => 'bi-brush'],
                            ['nama' => 'Peralatan Rumah Tangga', 'icon' => 'bi-house-gear'],
                            ['nama' => 'Produk Pertanian', 'icon' => 'bi-basket'],
                            ['nama' => 'Tanaman Hias', 'icon' => 'bi-flower1'],
                            ['nama' => 'Produk Kecantikan', 'icon' => 'bi-droplet'],
                            ['nama' => 'Souvenir', 'icon' => 'bi-gift'],
                            ['nama' => 'Lainnya', 'icon' => 'bi-box'],
                        ];
                    @endphp

                    @foreach ($kategoriList as $index => $kategori)
                        @php
                            $jumlah = $index == 0 ? $produk->count() : $produk->where('category', $kategori['nama'])->count();
                            $isActive = request('category') == $kategori['nama'] || ($index == 0 && !request('category'));
                        @endphp
                        <a href="{{ $index == 0 ? route('user.home') : route('user.home', ['category' => $kategori['nama']]) }}"
                           class="category-item {{ $isActive ? 'active' : '' }}">
                            <div class="category-info">
                                <i class="bi {{ $kategori['icon'] }}"></i>
                                <span>{{ $kategori['nama'] }}</span>
                            </div>
                            <span class="category-count">{{ $jumlah }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Price Filter -->
            <div class="filter-section">
                <h6 class="filter-title">Rentang Harga</h6>
                <div class="price-filter">
                    <div class="row g-2">
                        <div class="col">
                            <input type="text" class="form-control" placeholder="Min" aria-label="Minimum price">
                        </div>
                        <div class="col-auto d-flex align-items-center">
                            <span>-</span>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" placeholder="Max" aria-label="Maximum price">
                        </div>
                    </div>
                    <button class="btn btn-success w-100 mt-3">Terapkan Filter</button>
                </div>
            </div>
            
            <!-- Popular Tags -->
            <div class="filter-section">
                <h6 class="filter-title">Tags Populer</h6>
                <div class="tags">
                    <a href="#" class="tag">Organik</a>
                    <a href="#" class="tag">Hand Made</a>
                    <a href="#" class="tag">Lokal</a>
                    <a href="#" class="tag">Tradisional</a>
                    <a href="#" class="tag">Hemat</a>
                    <a href="#" class="tag">Eksklusif</a>
                </div>
            </div>

            <!-- Location Filter -->
            <div class="filter-section">
                <button id="produk-terdekat-btn-mobile" class="btn btn-outline-success w-100" onclick="getLocation()">
                    <i class="bi bi-geo-alt me-2"></i>Produk Terdekat
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Section -->
<section class="main-content">
    <div class="container">
        <div class="row">
            <!-- Desktop Sidebar Filters -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="filter-sidebar">
                    <!-- Categories -->
                    <div class="filter-section">
                        <h6 class="filter-title">Kategori Produk</h6>
                        <div class="category-list">
                            @foreach ($kategoriList as $index => $kategori)
                                @php
                                    $jumlah = $index == 0 ? $produk->count() : $produk->where('category', $kategori['nama'])->count();
                                    $isActive = request('category') == $kategori['nama'] || ($index == 0 && !request('category'));
                                @endphp
                                <a href="{{ $index == 0 ? route('user.home') : route('user.home', ['category' => $kategori['nama']]) }}"
                                   class="category-item {{ $isActive ? 'active' : '' }}">
                                    <div class="category-info">
                                        <i class="bi {{ $kategori['icon'] }}"></i>
                                        <span>{{ $kategori['nama'] }}</span>
                                    </div>
                                    <span class="category-count">{{ $jumlah }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="filter-section">
                        <h6 class="filter-title">Rentang Harga</h6>
                        <div class="price-filter">
                            <div class="row g-2">
                                <div class="col">
                                    <input type="text" class="form-control" placeholder="Min" aria-label="Minimum price">
                                </div>
                                <div class="col-auto d-flex align-items-center">
                                    <span>-</span>
                                </div>
                                <div class="col">
                                    <input type="text" class="form-control" placeholder="Max" aria-label="Maximum price">
                                </div>
                            </div>
                            <button class="btn btn-success w-100 mt-3">Terapkan Filter</button>
                        </div>
                    </div>
                    
                    <!-- Popular Tags -->
                    <div class="filter-section">
                        <h6 class="filter-title">Tags Populer</h6>
                        <div class="tags">
                            <a href="#" class="tag">Organik</a>
                            <a href="#" class="tag">Hand Made</a>
                            <a href="#" class="tag">Lokal</a>
                            <a href="#" class="tag">Tradisional</a>
                            <a href="#" class="tag">Hemat</a>
                            <a href="#" class="tag">Eksklusif</a>
                        </div>
                    </div>

                    <!-- Location Filter -->
                    <div class="filter-section">
                        <button id="produk-terdekat-btn" class="btn btn-outline-success w-100" onclick="getLocation()">
                            <i class="bi bi-geo-alt me-2"></i>Produk Terdekat
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Product List -->
            <div class="col-lg-9">
                <!-- Breadcrumb & Sort Options (Desktop Only) -->
                <div class="content-header d-none d-lg-flex">
                    <div class="breadcrumb-section">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('user.home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    {{ request('category') ? request('category') : 'Semua Produk' }}
                                </li>
                            </ol>
                        </nav>
                        <div class="product-count">Menampilkan {{ $produk->count() }} produk</div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Urutkan
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-clock me-2"></i>Terbaru</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-up me-2"></i>Harga Terendah</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-down me-2"></i>Harga Tertinggi</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-fire me-2"></i>Terlaris</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Mobile Category Chips -->
                <div class="category-chips d-lg-none">
                    <div class="chips-container">
                        <a href="{{ route('user.home') }}" class="chip {{ !request('category') ? 'active' : '' }}">Semua</a>
                        @foreach (array_slice($kategoriList, 1, 6) as $kategori)
                            <a href="{{ route('user.home', ['category' => $kategori['nama']]) }}" 
                               class="chip {{ request('category') == $kategori['nama'] ? 'active' : '' }}">
                                {{ Str::limit($kategori['nama'], 12) }}
                            </a>
                        @endforeach
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="products-grid" id="produk-list">
                    @forelse ($produk as $item)
                        <div class="product-card-wrapper" data-lat="{{ $item->latitude }}" data-lng="{{ $item->longitude }}">
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="{{ asset('storage/produk/' . $item->product_img) }}" alt="{{ $item->product_name }}">
                                    <div class="product-overlay">
                                        <button class="overlay-btn wishlist-btn" title="Tambah ke wishlist">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                        <button class="overlay-btn cart-btn" title="Tambah ke keranjang">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </div>
                                    @if($item->sales > 50)
                                        <span class="product-badge">Terlaris</span>
                                    @endif
                                </div>
                                <div class="product-info">
                                    <h6 class="product-title">{{ $item->product_name }}</h6>
                                    <div class="product-price">Rp {{ number_format($item->product_price, 0, ',', '.') }}</div>
                                    <div class="product-meta">
                                        <span class="sales-count">{{ $item->sales }} terjual</span>
                                        @if(isset($item->distance))
                                            <span class="distance">
                                                <i class="bi bi-geo-alt"></i>
                                                {{ number_format($item->distance, 1) }}km
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <a href="/produk/{{ $item->id }}" class="stretched-link"></a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="bi bi-search"></i>
                            </div>
                            <h5>Produk tidak ditemukan</h5>
                            <p>Coba gunakan kata kunci lain atau ubah filter pencarian Anda</p>
                        </div>
                    @endforelse
                </div>
                
                <!-- Load More Button (Mobile) -->
                <div class="load-more d-lg-none text-center mt-4">
                    <button class="btn btn-outline-success">Muat Lebih Banyak</button>
                </div>
                
                <!-- Pagination (Desktop) -->
                <nav class="pagination-nav d-none d-lg-block" aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Featured Sellers -->
<section class="featured-sellers">
    <div class="container">
        <div class="section-header">
            <h2>Penjual Unggulan</h2>
            <p>Temui para pelaku UMKM terbaik di sekitar Lembah Harau</p>
        </div>
        <div class="sellers-grid">
            <!-- Seller 1 -->
            <div class="seller-card">
                <div class="seller-avatar">
                    <img src="{{ asset('assets/img/seller1.jpg') }}" alt="Harau Signature">
                </div>
                <div class="seller-info">
                    <h5>Harau Signature</h5>
                    <p>Menjual berbagai aksesoris dan pakaian minang</p>
                    <div class="seller-stats">
                        <div class="stat">
                            <i class="bi bi-star-fill"></i>
                            <span>4.8</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-bag"></i>
                            <span>23 Produk</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-people"></i>
                            <span>1.2k Pengikut</span>
                        </div>
                    </div>
                    <button class="btn btn-success w-100">Kunjungi Toko</button>
                </div>
            </div>
            
            <!-- Seller 2 -->
            <div class="seller-card">
                <div class="seller-avatar">
                    <img src="{{ asset('assets/img/seller2.jpg') }}" alt="Rasa Nusantara">
                </div>
                <div class="seller-info">
                    <h5>Rasa Nusantara</h5>
                    <p>Spesialis makanan dan minuman tradisional</p>
                    <div class="seller-stats">
                        <div class="stat">
                            <i class="bi bi-star-fill"></i>
                            <span>4.9</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-bag"></i>
                            <span>45 Produk</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-people"></i>
                            <span>2.8k Pengikut</span>
                        </div>
                    </div>
                    <button class="btn btn-success w-100">Kunjungi Toko</button>
                </div>
            </div>
            
            <!-- Seller 3 -->
            <div class="seller-card">
                <div class="seller-avatar">
                    <img src="{{ asset('assets/img/seller3.jpg') }}" alt="Kriya Lokal">
                </div>
                <div class="seller-info">
                    <h5>Kriya Lokal</h5>
                    <p>Kerajinan tangan dan souvenir khas daerah</p>
                    <div class="seller-stats">
                        <div class="stat">
                            <i class="bi bi-star-fill"></i>
                            <span>4.7</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-bag"></i>
                            <span>18 Produk</span>
                        </div>
                        <div class="stat">
                            <i class="bi bi-people"></i>
                            <span>890 Pengikut</span>
                        </div>
                    </div>
                    <button class="btn btn-success w-100">Kunjungi Toko</button>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    :root {
        --primary-color: #28a745;
        --primary-hover: #218838;
        --secondary-color: #6c757d;
        --light-gray: #f8f9fa;
        --border-color: #e9ecef;
        --text-dark: #343a40;
        --text-muted: #6c757d;
        --shadow-sm: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        --shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        --border-radius: 0.75rem;
        --border-radius-sm: 0.5rem;
    }

    /* Hero Section */
    .marketplace-hero {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .marketplace-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23000" opacity="0.02"/><circle cx="75" cy="75" r="1" fill="%23000" opacity="0.02"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .hero-subtitle {
        font-size: 1.125rem;
        color: var(--text-muted);
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .search-box .input-group {
        box-shadow: var(--shadow);
        border-radius: var(--border-radius);
        overflow: hidden;
    }

    .search-box .form-control {
        border: none;
        padding: 1rem 1.5rem;
        font-size: 1.1rem;
    }

    .search-box .btn {
        padding: 1rem 1.5rem;
        border: none;
    }

    .hero-image {
        position: relative;
        z-index: 2;
    }

    .hero-image img {
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
    }

    /* Mobile Filter Toggle */
    .mobile-filter-toggle {
        z-index: 1020;
        box-shadow: var(--shadow-sm);
    }

    /* Filter Sidebar */
    .filter-sidebar {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-sm);
        padding: 1.5rem;
        position: sticky;
        top: 2rem;
    }

    .filter-section {
        margin-bottom: 2rem;
    }

    .filter-section:last-child {
        margin-bottom: 0;
    }

    .filter-title {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border-color);
    }

    /* Category Items */
    .category-list {
        display: flex;
        flex-direction: column;
    }

    .category-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        margin-bottom: 0.5rem;
        border-radius: var(--border-radius-sm);
        text-decoration: none;
        color: var(--text-dark);
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .category-item:hover {
        background-color: var(--light-gray);
        transform: translateX(5px);
        color: var(--text-dark);
    }

    .category-item.active {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .category-item.active:hover {
        background-color: var(--primary-hover);
        color: white;
    }

    .category-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .category-info i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
    }

    .category-count {
        background-color: var(--light-gray);
        color: var(--text-muted);
        padding: 0.25rem 0.5rem;
        border-radius: 1rem;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .category-item.active .category-count {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
    }

    /* Price Filter */
    .price-filter .form-control {
        border-radius: var(--border-radius-sm);
        border: 1px solid var(--border-color);
        padding: 0.75rem;
    }

    .price-filter .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    /* Tags */
    .tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .tag {
        background-color: var(--light-gray);
        color: var(--text-dark);
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }

    .tag:hover {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-2px);
    }

    /* Main Content */
    .main-content {
        padding: 2rem 0;
    }

    .content-header {
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .breadcrumb {
        margin-bottom: 0.5rem;
    }

    .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: var(--text-muted);
    }

    .product-count {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    /* Mobile Category Chips */
    .category-chips {
        margin-bottom: 1.5rem;
        padding: 0 1rem;
    }

    .chips-container {
        display: flex;
        gap: 0.75rem;
        overflow-x: auto;
        padding: 0.5rem 0;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .chips-container::-webkit-scrollbar {
        display: none;
    }

    .chip {
        background-color: white;
        color: var(--text-dark);
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        white-space: nowrap;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }

    .chip.active {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .chip:hover {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    /* Products Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .product-card-wrapper {
        position: relative;
    }

    .product-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow);
    }

    .product-image {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-overlay {
        position: absolute;
        top: 1rem;
        right: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        opacity: 0;
        transform: translateX(20px);
        transition: all 0.3s ease;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
        transform: translateX(0);
    }

    .overlay-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: white;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .overlay-btn:hover {
        background-color: var(--primary-color);
        color: white;
        transform: scale(1.1);
    }

    .product-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background-color: var(--primary-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .product-info {
        padding: 1.25rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-price {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.75rem;
    }

    .product-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-top: auto;
    }

    .distance {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 3rem 1rem;
        color: var(--text-muted);
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state h5 {
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    /* Featured Sellers */
    .featured-sellers {
        background-color: var(--light-gray);
        padding: 4rem 0;
    }

    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .section-header p {
        font-size: 1.125rem;
        color: var(--text-muted);
    }

    .sellers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .seller-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 2rem;
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .seller-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
    }

    .seller-avatar {
        margin-bottom: 1.5rem;
    }

    .seller-avatar img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 4px solid var(--primary-color);
        object-fit: cover;
    }

    .seller-info h5 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .seller-info p {
        color: var(--text-muted);
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }

    .seller-stats {
        display: flex;
        justify-content: space-around;
        margin-bottom: 1.5rem;
        padding: 1rem 0;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }

    .stat {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .stat i {
        color: var(--primary-color);
    }

    /* Mobile Responsive */
    @media (max-width: 991.98px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .marketplace-hero {
            padding: 3rem 0;
        }

        .main-content {
            padding: 1rem 0;
        }

        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1rem;
            padding: 0 1rem;
        }

        .product-image {
            height: 150px;
        }

        .product-info {
            padding: 1rem;
        }

        .product-title {
            font-size: 0.875rem;
            -webkit-line-clamp: 2;
        }

        .product-price {
            font-size: 1rem;
        }

        .product-meta {
            font-size: 0.75rem;
        }

        .seller-card {
            padding: 1.5rem;
        }

        .seller-stats {
            flex-direction: column;
            gap: 0.75rem;
            align-items: center;
        }

        .section-header h2 {
            font-size: 2rem;
        }

        .section-header p {
            font-size: 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .hero-title {
            font-size: 2rem;
        }

        .marketplace-hero {
            padding: 2rem 0;
        }

        .products-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .sellers-grid {
            grid-template-columns: 1fr;
        }

        .product-overlay {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .hero-title {
            font-size: 1.75rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
        }

        .products-grid {
            gap: 0.75rem;
        }

        .product-image {
            height: 120px;
        }

        .product-info {
            padding: 0.75rem;
        }

        .product-title {
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
    }

    /* Filter Content for Mobile */
    .filter-content {
        padding: 0;
    }

    .filter-content .filter-section {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .filter-content .filter-section:last-child {
        border-bottom: none;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .product-card-wrapper {
        animation: fadeInUp 0.6s ease forwards;
    }

    .product-card-wrapper:nth-child(even) {
        animation-delay: 0.1s;
    }

    .product-card-wrapper:nth-child(3n) {
        animation-delay: 0.2s;
    }

    /* Custom Scrollbar */
    .chips-container {
        scrollbar-width: thin;
        scrollbar-color: var(--primary-color) var(--light-gray);
    }

    .chips-container::-webkit-scrollbar {
        height: 4px;
    }

    .chips-container::-webkit-scrollbar-track {
        background: var(--light-gray);
        border-radius: 2px;
    }

    .chips-container::-webkit-scrollbar-thumb {
        background: var(--primary-color);
        border-radius: 2px;
    }
</style>

<script>
    // Fungsi untuk mengambil lokasi pengguna
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            showAlert("Geolocation tidak didukung oleh browser ini.", "warning");
        }
    }

    // Menampilkan posisi dan mengirim ke server
    function showPosition(position) {
        let latitude = position.coords.latitude;
        let longitude = position.coords.longitude;
        
        // Menampilkan loading indicator
        const buttons = document.querySelectorAll('[id^="produk-terdekat-btn"]');
        buttons.forEach(btn => {
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mencari...';
            btn.disabled = true;
        });
        
        // Menambahkan parameter latitude dan longitude ke URL untuk mengirim data
        window.location.href = `?latitude=${latitude}&longitude=${longitude}`;
    }

    // Menampilkan error jika lokasi tidak ditemukan
    function showError(error) {
        let message = "";
        switch(error.code) {
            case error.PERMISSION_DENIED:
                message = "Permintaan untuk mendapatkan lokasi ditolak oleh pengguna.";
                break;
            case error.POSITION_UNAVAILABLE:
                message = "Informasi lokasi tidak tersedia.";
                break;
            case error.TIMEOUT:
                message = "Permintaan untuk mendapatkan lokasi pengguna habis waktu.";
                break;
            case error.UNKNOWN_ERROR:
                message = "Terjadi kesalahan yang tidak diketahui.";
                break;
        }
        showAlert(message, "danger");
    }

    // Function to show alerts
    function showAlert(message, type = "info") {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', alertHtml);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.remove();
            }
        }, 5000);
    }
    
    // Add to wishlist and cart functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Prevent click propagation on overlay buttons
        const overlayButtons = document.querySelectorAll('.overlay-btn');
        overlayButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const isWishlist = this.classList.contains('wishlist-btn');
                const icon = this.querySelector('i');
                
                if (isWishlist) {
                    // Toggle wishlist
                    if (icon.classList.contains('bi-heart')) {
                        icon.classList.remove('bi-heart');
                        icon.classList.add('bi-heart-fill');
                        this.style.backgroundColor = '#dc3545';
                        this.style.color = 'white';
                        showAlert('Produk ditambahkan ke wishlist!', 'success');
                    } else {
                        icon.classList.remove('bi-heart-fill');
                        icon.classList.add('bi-heart');
                        this.style.backgroundColor = 'white';
                        this.style.color = '#343a40';
                        showAlert('Produk dihapus dari wishlist!', 'info');
                    }
                } else {
                    // Add to cart
                    this.style.backgroundColor = '#28a745';
                    this.style.color = 'white';
                    showAlert('Produk ditambahkan ke keranjang!', 'success');
                    
                    // Reset button after 2 seconds
                    setTimeout(() => {
                        this.style.backgroundColor = 'white';
                        this.style.color = '#343a40';
                    }, 2000);
                }
            });
        });

        // Smooth scroll for category chips
        const chipsContainer = document.querySelector('.chips-container');
        if (chipsContainer) {
            let isDown = false;
            let startX;
            let scrollLeft;

            chipsContainer.addEventListener('mousedown', (e) => {
                isDown = true;
                startX = e.pageX - chipsContainer.offsetLeft;
                scrollLeft = chipsContainer.scrollLeft;
            });

            chipsContainer.addEventListener('mouseleave', () => {
                isDown = false;
            });

            chipsContainer.addEventListener('mouseup', () => {
                isDown = false;
            });

            chipsContainer.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - chipsContainer.offsetLeft;
                const walk = (x - startX) * 2;
                chipsContainer.scrollLeft = scrollLeft - walk;
            });
        }

        // Load more functionality for mobile
        const loadMoreBtn = document.querySelector('.load-more button');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function() {
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memuat...';
                this.disabled = true;
                
                // Simulate loading
                setTimeout(() => {
                    this.innerHTML = 'Muat Lebih Banyak';
                    this.disabled = false;
                    showAlert('Tidak ada produk lagi untuk dimuat.', 'info');
                }, 2000);
            });
        }

        // Enhanced search functionality
        const searchInputs = document.querySelectorAll('input[placeholder*="Cari produk"]');
        searchInputs.forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = this.value.trim();
                    if (searchTerm) {
                        window.location.href = `?search=${encodeURIComponent(searchTerm)}`;
                    }
                }
            });
        });

        // Price filter functionality
        const applyFilterBtns = document.querySelectorAll('button:contains("Terapkan Filter")');
        applyFilterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const section = this.closest('.filter-section');
                const minInput = section.querySelector('input[placeholder="Min"]');
                const maxInput = section.querySelector('input[placeholder="Max"]');
                
                const minPrice = minInput.value.trim();
                const maxPrice = maxInput.value.trim();
                
                if (minPrice || maxPrice) {
                    let url = new URL(window.location);
                    if (minPrice) url.searchParams.set('min_price', minPrice);
                    if (maxPrice) url.searchParams.set('max_price', maxPrice);
                    window.location.href = url.toString();
                } else {
                    showAlert('Masukkan rentang harga terlebih dahulu.', 'warning');
                }
            });
        });
    });

    // Handle mobile filter offcanvas
    document.addEventListener('DOMContentLoaded', function() {
        const mobileFilters = document.getElementById('mobileFilters');
        if (mobileFilters) {
            mobileFilters.addEventListener('hidden.bs.offcanvas', function() {
                // Reset any temporary states when filter is closed
                console.log('Mobile filters closed');
            });
        }
    });
</script>
@endsection