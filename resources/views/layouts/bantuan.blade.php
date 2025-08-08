<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('meta')
    <title>@yield('title', 'Lapor Harau - Platform Pelayanan dan Pengaduan Terpadu')</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bantuan.css') }}">
    
    <!-- Custom CSS -->
    <style>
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
        
        /* Footer */
        .footer {
            background-color: #f8f9fa;
            padding: 2rem 0;
            border-top: 1px solid #dee2e6;
        }
        
        /* Chat Button & Window */
        .chat-button {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0d6efd 0%, #0099ff 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            z-index: 999;
            transition: all 0.3s ease;
        }
        
        .chat-button:hover {
            transform: scale(1.1);
        }
        
        .chat-window {
            position: fixed;
            bottom: 100px;
            right: 20px;
            width: 350px;
            height: 450px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .chat-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0099ff 100%);
            color: white;
            padding: 15px;
        }
        
        .chat-close {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .chat-close:hover {
            transform: scale(1.2);
        }
        
        .chat-body {
            flex: 1;
            overflow-y: auto;
        }
        
        .chat-input {
            border-top: 1px solid #dee2e6;
            background-color: #f8f9fa;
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
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .chat-button {
                bottom: 70px;
                width: 50px;
                height: 50px;
            }
            
            .chat-window {
                width: 300px;
                height: 400px;
                bottom: 80px;
            }
        }
    </style>
    
    @yield('css')
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h1>
                        <i class="bi bi-megaphone-fill me-2"></i>
                        LAPOR HARAU
                    </h1>
                    <p class="mb-0">Platform Layanan Informasi & Pengaduan Terpadu</p>
                </div>
                <div class="col-md-6">
                    <div class="input-group mt-3 mt-md-0">
                        <input type="text" class="form-control search-box" placeholder="Cari informasi atau layanan...">
                        <button class="btn btn-light" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link " href="{{ url('/') }}"><i class="bi bi-house-fill me-1"></i>Halaman utama</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('bantuan') }}"><i class="bi bi-question-circle-fill me-1"></i>Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('laporan.pilih') }}"><i class="bi bi-file-earmark-text-fill me-1"></i> Buat Laporan</a>
                    </li>
                
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-info-circle-fill me-1"></i> Panduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bantuan.petaLayanan') }}"><i class="bi bi-map-fill me-1"></i> Peta Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-person-lines-fill me-1"></i> Kontak</a>
                    </li>
                </ul>
                @guest
                <div class="d-flex ms-3">
                    <a href="{{ route('login') }}" class="btn btn-outline-success me-2"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-gradient"><i class="bi bi-person-plus-fill me-1"></i> Daftar</a>
                </div>
                @else
                <div class="d-flex ms-3">
                    <a href="{{ route('user.profile') }}" class="btn btn-outline-success me-2">
                        <i class="bi bi-person-circle me-1"></i>Profil
                    </a>
                    @yield('user-menu')
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
                @endguest
            </div>
        </div>
    </nav>
    
    <!-- Breadcrumb Section -->
    @yield('breadcrumb')
    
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
    
    <!-- Chat Button -->
    <div class="chat-button" id="openChat">
        <i class="bi bi-chat-dots-fill"></i>
    </div>

    <!-- Chat Window -->
    <div class="chat-window d-none" id="chatWindow">
        <div class="chat-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Pusat Bantuan</h5>
                <small>Bantuan 24/7</small>
            </div>
            <div class="chat-close" id="closeChat">
                <i class="bi bi-x-lg"></i>
            </div>
        </div>

        <div class="chat-body p-3">
            <p>Pilih kategori bantuan:</p>
            <ul class="list-group">
                <li class="list-group-item">
                    <a href="{{ route('bantuan.chat') }}" target="_blank" class="text-decoration-none">
                        🚗 Pusat Bantuan Kendaraan Harau
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="#" class="text-decoration-none text-muted">
                        🏡 Bantuan Akomodasi (Coming Soon)
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="#" class="text-decoration-none text-muted">
                        🛠️ Bantuan Perbaikan (Coming Soon)
                    </a>
                </li>
            </ul>
        </div>

        <div class="chat-input p-2 d-flex">
            <input type="text" class="form-control me-2" placeholder="Ketik pesan Anda...">
            <button class="btn btn-primary"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>

    <!-- Additional Content Sections -->
    @yield('additional-content')

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h5><i class="bi bi-megaphone-fill me-2"></i>LAPOR HARAU</h5>
                    <p class="small mb-0">&copy; 2025 Lapor Harau. Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>

    <!-- Chat Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Chat functionality
            const openChatBtn = document.getElementById("openChat");
            const closeChatBtn = document.getElementById("closeChat");
            const chatWindow = document.getElementById("chatWindow");
            
            // Check if elements exist before adding event listeners
            if (openChatBtn && closeChatBtn && chatWindow) {
                openChatBtn.addEventListener("click", function() {
                    chatWindow.classList.remove("d-none");
                });
                
                closeChatBtn.addEventListener("click", function() {
                    chatWindow.classList.add("d-none");
                });
            }
            
            // Handle chat form submit
            const chatInput = document.querySelector(".chat-input input");
            const chatSendBtn = document.querySelector(".chat-input button");
            
            if (chatInput && chatSendBtn) {
                chatSendBtn.addEventListener("click", function() {
                    const message = chatInput.value.trim();
                    if (message) {
                        // Add user message to chat
                        const chatBody = document.querySelector(".chat-body");
                        const userMsg = document.createElement("div");
                        userMsg.className = "d-flex justify-content-end mb-2";
                        userMsg.innerHTML = `
                            <div class="bg-primary text-white p-2 rounded">
                                ${message}
                            </div>
                        `;
                        chatBody.appendChild(userMsg);
                        
                        // Clear input
                        chatInput.value = "";
                        
                        // Simulate auto-response
                        setTimeout(function() {
                            const autoMsg = document.createElement("div");
                            autoMsg.className = "d-flex mb-2";
                            autoMsg.innerHTML = `
                                <div class="bg-light p-2 rounded">
                                    Terimakasih atas pesan Anda. Tim kami akan segera menghubungi Anda.
                                </div>
                            `;
                            chatBody.appendChild(autoMsg);
                            
                            // Scroll to bottom
                            chatBody.scrollTop = chatBody.scrollHeight;
                        }, 1000);
                        
                        // Scroll to bottom
                        chatBody.scrollTop = chatBody.scrollHeight;
                    }
                });
                
                // Allow sending message with Enter key
                chatInput.addEventListener("keypress", function(e) {
                    if (e.key === "Enter") {
                        chatSendBtn.click();
                    }
                });
            }
        });
    </script>

    <!-- Custom Scripts dari View -->
    @yield('script')
    @stack('scripts')
</body>
</html>