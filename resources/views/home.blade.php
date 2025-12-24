@extends('layouts.public')

@section('title', 'TB.BANU SNI - Pusat Material Bangunan Terlengkap')

@push('styles')
<style>
/* Hero Section */
.hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 4rem 0;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 50%;
    height: 100%;
    background: radial-gradient(circle at 70% 30%, rgba(59, 130, 246, 0.12) 0%, transparent 50%);
    pointer-events: none;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #93c5fd;
    margin-bottom: 1.25rem;
}

.hero-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 2.25rem;
    font-weight: 800;
    color: white;
    line-height: 1.2;
    margin-bottom: 1rem;
}

.hero-title span {
    background: linear-gradient(135deg, #60a5fa 0%, #93c5fd 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-desc {
    font-size: 1rem;
    color: #94a3b8;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    max-width: 480px;
}

.hero-search {
    display: flex;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 5px;
    max-width: 460px;
}

.hero-search input {
    flex: 1;
    background: transparent;
    border: none;
    padding: 10px 14px;
    font-size: 0.9rem;
    color: white;
    outline: none;
    min-width: 0;
}

.hero-search input::placeholder {
    color: rgba(255, 255, 255, 0.4);
}

.hero-search button {
    padding: 10px 20px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.875rem;
    cursor: pointer;
    transition: background 0.2s;
    white-space: nowrap;
}

.hero-search button:hover {
    background: #1d4ed8;
}

.hero-features {
    display: flex;
    gap: 1.25rem;
    margin-top: 1.25rem;
    flex-wrap: wrap;
}

.hero-feature {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: #64748b;
}

.hero-feature i {
    color: #10b981;
    font-size: 0.85rem;
}

/* Stats Grid */
.hero-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 1.25rem 1rem;
    text-align: center;
}

.stat-number {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: white;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 0.75rem;
    color: #64748b;
}

/* Categories Section */
.categories {
    padding: 3.5rem 0;
    background: #f8fafc;
}

.section-header {
    text-align: center;
    margin-bottom: 2rem;
}

.section-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.5rem;
}

.section-desc {
    font-size: 0.9rem;
    color: #64748b;
    max-width: 400px;
    margin: 0 auto;
}

.category-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.25rem 0.75rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.25s ease;
    height: 100%;
    min-height: 120px;
}

.category-card:hover {
    border-color: #bfdbfe;
    box-shadow: 0 4px 16px rgba(37, 99, 235, 0.1);
    transform: translateY(-3px);
}

.category-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    border-radius: 10px;
    font-size: 1.25rem;
    color: #2563eb;
    margin-bottom: 0.75rem;
    transition: all 0.25s;
}

.category-card:hover .category-icon {
    background: #2563eb;
    color: white;
}

.category-name {
    font-weight: 600;
    font-size: 0.8rem;
    color: #334155;
    text-align: center;
    line-height: 1.3;
}

/* Products Section */
.products {
    padding: 3.5rem 0;
    background: white;
}

.section-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.section-header-flex .section-title {
    margin-bottom: 0;
}

.section-header-flex .section-desc {
    margin: 0;
    text-align: left;
}

.btn-view-all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: white;
    color: #334155;
    font-weight: 600;
    font-size: 0.85rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-view-all:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

/* Product Grid */
.product-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
}

@media (max-width: 991px) {
    .product-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 767px) {
    .product-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 575px) {
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
    }
}

/* Product Card */
.product-card {
    display: block;
    position: relative;
    background: #f1f5f9;
    border-radius: 8px;
    overflow: hidden;
    text-decoration: none;
    transition: all 0.2s ease;
}

.product-card:hover {
    transform: scale(1.02);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    z-index: 10;
}

.product-image {
    position: relative;
    width: 100%;
    padding-top: 100%;
    background: #e2e8f0;
    overflow: hidden;
}

.product-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.08);
}

.product-badge {
    position: absolute;
    top: 6px;
    left: 6px;
    padding: 3px 6px;
    background: #2563eb;
    color: white;
    font-size: 0.6rem;
    font-weight: 700;
    text-transform: uppercase;
    border-radius: 3px;
    z-index: 2;
}

.product-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 8px;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
    opacity: 0;
    transition: opacity 0.2s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.product-name {
    font-weight: 600;
    font-size: 0.75rem;
    color: white;
    line-height: 1.3;
    margin-bottom: 2px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-price {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 0.8rem;
    color: #93c5fd;
}

/* UMKM Section */
.umkm-section {
    padding: 3.5rem 0;
    background: #0f172a;
}

.umkm-section .section-title {
    color: white;
}

.umkm-section .section-desc {
    color: #64748b;
}

.umkm-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.25s ease;
}

.umkm-card:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
}

.umkm-logo {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    object-fit: cover;
    flex-shrink: 0;
}

.umkm-info h6 {
    font-weight: 700;
    font-size: 0.9rem;
    color: white;
    margin-bottom: 2px;
}

.umkm-info p {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 4px;
}

.umkm-info p i {
    font-size: 0.75rem;
}

/* CTA Section */
.cta {
    padding: 3.5rem 0;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    text-align: center;
}

.cta-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: white;
    margin-bottom: 0.5rem;
}

.cta-desc {
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 1.5rem;
}

.cta-buttons {
    display: flex;
    gap: 0.75rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-cta-primary {
    padding: 12px 24px;
    background: white;
    color: #1d4ed8;
    font-weight: 700;
    font-size: 0.9rem;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-cta-primary:hover {
    background: #f8fafc;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    color: #1d4ed8;
}

.btn-cta-outline {
    padding: 12px 24px;
    background: transparent;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-cta-outline:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
}

/* Responsive */
@media (min-width: 992px) {
    .hero {
        padding: 5rem 0;
    }
    
    .hero-title {
        font-size: 2.75rem;
    }
    
    .section-title {
        font-size: 1.75rem;
    }
    
    .cta-title {
        font-size: 1.75rem;
    }
}

@media (max-width: 767px) {
    .hero {
        padding: 3rem 0;
    }
    
    .hero-title {
        font-size: 1.75rem;
    }
    
    .hero-stats {
        margin-top: 2rem;
    }
    
    .stat-card {
        padding: 1rem 0.75rem;
    }
    
    .stat-number {
        font-size: 1.25rem;
    }
    
    .categories,
    .products,
    .umkm-section,
    .cta {
        padding: 2.5rem 0;
    }
    
    .section-title {
        font-size: 1.25rem;
    }
    
    .cta-title {
        font-size: 1.25rem;
    }
}
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 hero-content">
                <div class="hero-badge">
                    <i class="bi bi-patch-check-fill"></i>
                    Platform Material Bangunan #1
                </div>
                <h1 class="hero-title">Bangun Impian dengan<br><span>Material Terbaik</span></h1>
                <p class="hero-desc">Temukan ribuan produk material bangunan dari mitra UMKM lokal terpercaya. Harga transparan, kualitas terjamin.</p>
                <form action="{{ route('catalog.index') }}" class="hero-search">
                    <input type="text" name="search" placeholder="Cari semen, cat, pipa, keramik...">
                    <button type="submit"><i class="bi bi-search me-1"></i>Cari</button>
                </form>
                <div class="hero-features">
                    <div class="hero-feature"><i class="bi bi-check-circle-fill"></i><span>Terverifikasi</span></div>
                    <div class="hero-feature"><i class="bi bi-check-circle-fill"></i><span>Pengiriman Cepat</span></div>
                    <div class="hero-feature"><i class="bi bi-check-circle-fill"></i><span>Harga Kompetitif</span></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-stats">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_products'] }}+</div>
                        <div class="stat-label">Produk Tersedia</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_umkm'] }}+</div>
                        <div class="stat-label">Mitra UMKM</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total_categories'] ?? '10' }}+</div>
                        <div class="stat-label">Kategori</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Layanan Online</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="categories">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Kategori Pilihan</h2>
            <p class="section-desc">Temukan material yang Anda butuhkan</p>
        </div>
        <div class="row g-2 g-md-3 justify-content-center">
            @foreach($categories as $category)
            <div class="col-4 col-md-3 col-lg-2">
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="category-card">
                    <div class="category-icon"><i class="{{ $category->icon ?? 'bi-box' }}"></i></div>
                    <span class="category-name">{{ $category->nama }}</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Products -->
<section class="products">
    <div class="container">
        <div class="section-header-flex">
            <div>
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-desc d-none d-md-block">Rekomendasi produk terbaik minggu ini</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn-view-all">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="product-grid">
            @forelse($featuredProducts->take(10) as $product)
            <a href="{{ route('catalog.show', $product) }}" class="product-card">
                <div class="product-image">
                    <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" loading="lazy">
                    @if($product->created_at->diffInDays(now()) < 7)
                    <span class="product-badge">Baru</span>
                    @endif
                    <div class="product-overlay">
                        <h6 class="product-name">{{ $product->nama }}</h6>
                        <span class="product-price">{{ $product->formatted_price }}</span>
                    </div>
                </div>
            </a>
            @empty
            <div class="text-center py-5" style="grid-column: 1 / -1;">
                <i class="bi bi-box-seam" style="font-size: 3rem; color: #cbd5e1;"></i>
                <h6 class="mt-3 fw-bold">Belum ada produk</h6>
                <p class="text-muted small">Produk unggulan akan segera tersedia</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- UMKM -->
<section class="umkm-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Mitra UMKM Terpercaya</h2>
            <p class="section-desc">Bekerjasama dengan toko lokal terbaik</p>
        </div>
        <div class="row g-2 g-md-3 justify-content-center">
            @foreach($umkms as $umkm)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('umkm.public.show', $umkm) }}" class="umkm-card">
                    <img src="{{ $umkm->logo ? $umkm->logo_url : 'https://ui-avatars.com/api/?name='.urlencode($umkm->nama_usaha).'&background=3b82f6&color=fff&size=96' }}" class="umkm-logo" alt="{{ $umkm->nama_usaha }}" loading="lazy">
                    <div class="umkm-info">
                        <h6>{{ Str::limit($umkm->nama_usaha, 25) }}</h6>
                        <p><i class="bi bi-geo-alt-fill"></i> {{ $umkm->kota }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2 class="cta-title">Mulai Belanja Material Sekarang</h2>
        <p class="cta-desc">Dapatkan harga terbaik dari UMKM lokal untuk proyek Anda</p>
        <div class="cta-buttons">
            <a href="{{ route('catalog.index') }}" class="btn-cta-primary">
                <i class="bi bi-basket me-2"></i>Belanja Sekarang
            </a>
            @guest
            <a href="{{ route('register') }}" class="btn-cta-outline">
                <i class="bi bi-shop me-2"></i>Daftar Mitra
            </a>
            @endguest
        </div>
    </div>
</section>
@endsection
