<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'HarauBooking')</title>

    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #28a745;
            --primary-dark: #218838;
            --primary-light: #48c774;
            --accent-color: #20c997;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
            --light-text: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            padding-top: 60px;
            padding-bottom: 70px; /* Add padding for mobile bottom nav */
        }

        /* Navbar Styles */
        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
        }

        .navbar-brand span {
            color: var(--primary-color);
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-text) !important;
            padding: 0.5rem 1rem !important;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .nav-link.active {
            color: var(--primary-color) !important;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        /* User Actions */
        .btn-outline-success {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-success:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-success, .bg-success {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-success:hover {
            background-color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .text-success {
            color: var(--primary-color) !important;
        }

        /* Card Styles */
        .card {
            border-radius: 0.5rem;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        /* Footer */
        footer {
            background-color: #ffffff;
            padding: 30px 0;
            border-top: 1px solid #ddd;
            margin-top: 60px;
        }

        .footer-heading {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.2rem;
        }

        .footer-links {
            list-style: none;
            padding-left: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: #6c757d;
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--primary-color);
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #f8f9fa;
            color: var(--primary-color);
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }

        /* Profile dropdown */
        .profile-dropdown {
            position: relative;
        }

        .profile-toggle {
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            margin-right: 8px;
            transition: all 0.3s ease;
        }

        .profile-toggle:hover .profile-icon {
            background-color: var(--primary-light);
            color: white;
        }

        /* Cart button */
        .btn-cart {
            position: relative;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #e9ecef;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .btn-cart:hover {
            background-color: var(--primary-light);
            color: white;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #dc3545;
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Bottom Navigation */
        .mobile-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: white;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .mobile-nav-item {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.8rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .mobile-nav-item i {
            font-size: 1.4rem;
            margin-bottom: 3px;
        }

        .mobile-nav-item.active {
            color: var(--primary-color);
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-collapse {
                background-color: white;
                padding: 1rem;
                border-radius: 0.5rem;
                margin-top: 0.5rem;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .user-actions {
                margin-top: 1rem;
                display: flex;
                justify-content: center;
            }
            
            /* Hide normal navbar menu on mobile */
            .navbar-nav.mx-auto {
                display: none;
            }
            
            /* Show mobile bottom navigation */
            .mobile-nav {
                display: flex;
            }
        }
    </style>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="//code.tidio.co/8fq4qio8drg5hfi9jrsbqqgj41as2tla.js" async></script>
</head>

<body>
   <!-- Header/Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
    <div class="container">
        <!-- Logo - always visible -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <strong>Harau<span>Booking</span></strong>
        </a>
        
        <!-- Remove hamburger menu for mobile -->
        <!-- <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button> -->
        
        <!-- Navigation links (desktop only) -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}"><i class="bi bi-house-fill me-1"></i>Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/home') }}"><i class="bi bi-cart me-1"></i>Belanja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/akomodasi') }}"><i class="bi bi-building me-1"></i>Akomodasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/bantuan') }}"><i class="bi bi-question-circle me-1"></i>Bantuan</a>
                </li>
            </ul>
        </div>
        
        <!-- Mobile and desktop actions group -->
        <div class="d-flex align-items-center ms-auto">
            <!-- Cart button (always visible) -->
            <a href="{{ url('keranjang') }}" class="btn-cart me-3">
                <i class="bi bi-cart3"></i>
                <span class="cart-badge">3</span>
            </a>
            
            <!-- Account button (always visible) -->
            <div class="dropdown">
                <div class="profile-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                    <div class="profile-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    <span class="d-none d-lg-block"></span>
                    <i class="bi bi-chevron-down ms-1 d-none d-lg-block"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="{{route('user.profile')}}">
                        <i class="bi bi-person-circle me-2 text-success"></i>Profil Saya</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('user.pesanan') }}">
                        <i class="bi bi-bag-check me-2 text-success"></i>Pesanan Saya</a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a class="dropdown-item" href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2 text-danger"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

    <!-- Main Content -->
    <main>
        <div class="container py-4">
            @yield('content')
        </div>
    </main>

    <!-- Mobile Bottom Navigation -->
<div class="mobile-nav">
    <a href="{{ url('/') }}" class="mobile-nav-item {{ Request::is('/') ? 'active' : '' }}">
        <i class="bi bi-house-fill"></i>
        <span>Beranda</span>
    </a>
    <a href="{{ url('/home') }}" class="mobile-nav-item {{ Request::is('home') ? 'active' : '' }}">
        <i class="bi bi-cart"></i>
        <span>Belanja</span>
    </a>
    <a href="{{ url('/akomodasi') }}" class="mobile-nav-item {{ Request::is('akomodasi') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Akomodasi</span>
    </a>
    <a href="{{ url('/bantuan') }}" class="mobile-nav-item {{ Request::is('bantuan') ? 'active' : '' }}">
        <i class="bi bi-question-circle"></i>
        <span>Bantuan</span>
    </a>

</div>

    <!-- Profile Offcanvas for Mobile -->
    <div class="offcanvas offcanvas-bottom h-auto" tabindex="-1" id="profileOffcanvas" aria-labelledby="profileOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="profileOffcanvasLabel">Akun Saya</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="list-group list-group-flush">
                <a href="{{route('user.profile')}}" class="list-group-item list-group-item-action">
                    <i class="bi bi-person-circle me-2 text-success"></i>Profil Saya
                </a>
                <a href="{{ route('user.pesanan') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-bag-check me-2 text-success"></i>Pesanan Saya
                </a>
                <a href="{{ url('keranjang') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-cart3 me-2 text-success"></i>Keranjang Saya <span class="badge bg-danger rounded-pill">3</span>
                </a>
                <a href="#" class="list-group-item list-group-item-action text-danger" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <h5 class="footer-heading">HarauMart</h5>
                    <p class="text-muted mb-4">Kami menyediakan berbagai pilihan akomodasi dan kebutuhan untuk liburan Anda di Lembah Harau.</p>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                
                
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="footer-heading">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="#">Cara Pemesanan</a></li>
                        <li><a href="#">Metode Pembayaran</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="footer-heading">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="bi bi-geo-alt me-2 text-success"></i> Lembah Harau, Sumatera Barat</li>
                        <li><i class="bi bi-telephone me-2 text-success"></i> +62 812 3456 7890</li>
                        <li><i class="bi bi-envelope me-2 text-success"></i> info@haraumart.com</li>
                        <li><i class="bi bi-clock me-2 text-success"></i> Senin - Jumat: 09:00 - 17:00</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} HarauMart. Semua Hak Dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>