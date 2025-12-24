<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TB.BANU SNI - Toko Bangunan Terpercaya')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* ============================================
           Public Layout Styles
           ============================================ */
        
        /* Navbar */
        .navbar-main {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            padding: 0.875rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar-main.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--slate-900);
            text-decoration: none;
            letter-spacing: -0.5px;
        }
        
        .navbar-brand:hover {
            color: var(--slate-900);
        }
        
        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-700) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            font-weight: 500;
            font-size: 0.925rem;
            color: var(--slate-600);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-600);
            background: var(--primary-50);
        }
        
        .nav-link.active {
            color: var(--primary-600);
            background: var(--primary-50);
            font-weight: 600;
        }
        
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        /* Mobile Menu */
        .mobile-toggle {
            display: none;
            padding: 0.5rem;
            background: none;
            border: none;
            color: var(--slate-700);
            font-size: 1.5rem;
            cursor: pointer;
            border-radius: 8px;
            transition: background 0.2s;
        }
        
        .mobile-toggle:hover {
            background: var(--slate-100);
        }
        
        @media (max-width: 991px) {
            .mobile-toggle {
                display: flex;
            }
            
            .nav-collapse {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: white;
                z-index: 1001;
                padding: 1.5rem;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .nav-collapse.show {
                transform: translateX(0);
            }
            
            .nav-menu {
                flex-direction: column;
                align-items: stretch;
                gap: 0.25rem;
                margin-top: 1.5rem;
            }
            
            .nav-link {
                padding: 1rem;
                font-size: 1rem;
            }
            
            .nav-actions {
                flex-direction: column;
                margin-top: 1.5rem;
                padding-top: 1.5rem;
                border-top: 1px solid var(--slate-200);
            }
            
            .nav-actions .btn-modern {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* Footer */
        .footer {
            background: var(--slate-900);
            color: var(--slate-400);
            padding: 4rem 0 2rem;
        }
        
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            color: white;
            margin-bottom: 1rem;
        }
        
        .footer-brand .brand-icon {
            background: white;
            color: var(--slate-900);
        }
        
        .footer-desc {
            color: var(--slate-400);
            font-size: 0.925rem;
            line-height: 1.7;
            max-width: 320px;
        }
        
        .footer-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: white;
            margin-bottom: 1.25rem;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: var(--slate-400);
            text-decoration: none;
            font-size: 0.925rem;
            transition: color 0.2s;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-contact li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.925rem;
        }
        
        .footer-contact i {
            color: var(--primary-400);
            margin-top: 2px;
        }
        
        .social-links {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            transition: all 0.2s;
        }
        
        .social-link:hover {
            background: var(--primary-600);
            border-color: var(--primary-600);
            color: white;
            transform: translateY(-2px);
        }
        
        .footer-bottom {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-bottom-text {
            font-size: 0.875rem;
            color: var(--slate-500);
        }
        
        .footer-bottom-links {
            display: flex;
            gap: 1.5rem;
        }
        
        .footer-bottom-links a {
            font-size: 0.875rem;
            color: var(--slate-500);
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .footer-bottom-links a:hover {
            color: white;
        }
        
        /* Alert Styles */
        .alert-modern {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            font-size: 0.925rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        
        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 1.25rem;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.2s;
        }
        
        .alert-close:hover {
            opacity: 1;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-main">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <div class="brand-icon">
                        <i class="bi bi-building-fill"></i>
                    </div>
                    TB.BANU SNI
                </a>
                
                <button class="mobile-toggle" onclick="toggleMobileMenu()" aria-label="Toggle menu">
                    <i class="bi bi-list"></i>
                </button>
                
                <div class="nav-collapse" id="navCollapse">
                    <div class="d-flex justify-content-end d-lg-none mb-3">
                        <button class="mobile-toggle" onclick="toggleMobileMenu()" aria-label="Close menu">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    
                    <ul class="nav-menu">
                        <li>
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house-door"></i>
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}" href="{{ route('catalog.index') }}">
                                <i class="bi bi-grid-3x3-gap"></i>
                                Katalog Produk
                            </a>
                        </li>
                    </ul>
                    
                    <div class="nav-actions">
                        @auth
                            @php
                                $dashboardRoute = auth()->user()->isAdmin() ? route('admin.dashboard') : route('umkm.dashboard');
                            @endphp
                            <a href="{{ $dashboardRoute }}" class="btn-modern btn-primary">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-modern btn-ghost">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn-modern btn-primary">
                                Daftar Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="container mt-4">
            <div class="alert-modern alert-success animate-slide-up">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="container mt-4">
            <div class="alert-modern alert-danger animate-slide-up">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>
    @endif
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <div class="brand-icon">
                            <i class="bi bi-building-fill"></i>
                        </div>
                        TB.BANU SNI
                    </div>
                    <p class="footer-desc">
                        Platform manajemen UMKM dan produk material bangunan terpercaya. 
                        Menghubungkan Anda dengan penyedia material bangunan lokal berkualitas.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">Navigasi</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}">Katalog Produk</a></li>
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                    </ul>
                </div>
                
                <div class="col-6 col-lg-3">
                    <h6 class="footer-title">Kategori</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('catalog.index', ['category' => 'semen']) }}">Semen & Kondensat</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'keramik-granit']) }}">Keramik & Granit</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'besi-baja']) }}">Besi & Baja</a></li>
                        <li><a href="{{ route('catalog.index') }}">Lihat Semua</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3">
                    <h6 class="footer-title">Hubungi Kami</h6>
                    <ul class="footer-contact">
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Bekasi, Jawa Barat<br>Indonesia</span>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <span>info@tbbanu.com</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <span>+62 812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="footer-bottom-text mb-0">&copy; {{ date('Y') }} TB.BANU SNI. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
    
    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            document.getElementById('navCollapse').classList.toggle('show');
            document.body.style.overflow = document.getElementById('navCollapse').classList.contains('show') ? 'hidden' : '';
        }
        
        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-main');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Auto-hide alerts
        document.querySelectorAll('.alert-modern').forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>
