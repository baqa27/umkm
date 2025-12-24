@extends('layouts.public')

@section('title', $umkm->nama_usaha . ' - TB.BANU SNI')

@push('styles')
<style>
/* Store Hero */
.store-hero {
    background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 50%, #0f172a 100%);
    padding: 4rem 0;
    position: relative;
    overflow: hidden;
}
.store-hero::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 50%;
    height: 100%;
    background: radial-gradient(circle at 70% 30%, rgba(59, 130, 246, 0.2) 0%, transparent 50%);
}
.hero-content { position: relative; z-index: 2; }
.store-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #93c5fd;
    margin-bottom: 1rem;
}
.store-name {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    color: white;
    margin-bottom: 0.5rem;
}
.store-location {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 2rem;
}
.hero-stats {
    display: flex;
    gap: 2.5rem;
    margin-bottom: 2rem;
}
.stat-item { text-align: center; }
.stat-number {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    color: white;
}
.stat-label {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
}
.hero-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
.btn-hero {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.5rem;
    font-weight: 600;
    font-size: 0.95rem;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
}
.btn-hero-primary {
    background: #2563eb;
    color: white;
}
.btn-hero-primary:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
    color: white;
}
.btn-hero-outline {
    background: transparent;
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
}
.btn-hero-outline:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
}

/* Info Bar */
.info-bar {
    background: white;
    border-bottom: 1px solid #e2e8f0;
    padding: 1rem 0;
}
.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9rem;
    color: #64748b;
}
.info-item i { color: #2563eb; font-size: 1.1rem; }

/* Main Content */
.store-content {
    background: #f8fafc;
    padding: 2.5rem 0 4rem;
}

/* Sidebar */
.sidebar-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    border: 1px solid #e2e8f0;
    margin-bottom: 1.25rem;
}
.sidebar-title {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #64748b;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #2563eb;
    display: inline-block;
}
.sidebar-text {
    font-size: 0.9rem;
    color: #64748b;
    line-height: 1.7;
}
.contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f1f5f9;
}
.contact-item:last-child { border-bottom: none; }
.contact-item i {
    color: #2563eb;
    font-size: 1rem;
    margin-top: 2px;
}
.contact-item span {
    font-size: 0.9rem;
    color: #475569;
}
.btn-whatsapp {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.875rem 1rem;
    background: #25D366;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s;
    margin-top: 1rem;
}
.btn-whatsapp:hover {
    background: #1ebe57;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
    color: white;
}

/* Category Pills */
.category-pills {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}
.category-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #64748b;
    text-decoration: none;
    transition: all 0.2s;
}
.category-pill:hover, .category-pill.active {
    background: #2563eb;
    color: white;
    border-color: #2563eb;
}

/* Products Header */
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.25rem;
}
.products-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: #0f172a;
}
.products-count {
    font-size: 0.85rem;
    color: #64748b;
}

/* Product Card */
.product-card {
    display: flex;
    flex-direction: column;
    background: white;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    transition: all 0.3s ease;
    height: 100%;
}
.product-card:hover {
    border-color: transparent;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
    transform: translateY(-4px);
}
.product-image {
    position: relative;
    aspect-ratio: 1;
    background: #f1f5f9;
    overflow: hidden;
}
.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.product-card:hover .product-image img { transform: scale(1.08); }
.product-badge {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    padding: 0.35rem 0.75rem;
    background: #2563eb;
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-radius: 6px;
}
.product-body {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}
.product-category {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2563eb;
    margin-bottom: 0.5rem;
}
.product-name {
    font-weight: 600;
    font-size: 0.95rem;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 0.75rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex-grow: 1;
}
.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-top: auto;
    padding-top: 0.75rem;
    border-top: 1px solid #f1f5f9;
}
.product-price {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    color: #0f172a;
}
.product-unit {
    font-size: 0.75rem;
    color: #64748b;
}
.product-stock {
    font-size: 0.75rem;
    font-weight: 500;
    color: #059669;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}
.product-stock.low { color: #d97706; }

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
}
.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 1.5rem;
}
.empty-state h5 {
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.5rem;
}
.empty-state p { color: #64748b; }

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .hero-stats { gap: 1.5rem; }
    .stat-number { font-size: 1.25rem; }
    .hero-actions { flex-direction: column; }
    .btn-hero { width: 100%; justify-content: center; }
}
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="store-hero">
    <div class="container">
        <div class="hero-content">
            <div class="store-badge">
                <i class="bi bi-patch-check-fill"></i>
                Mitra Terverifikasi
            </div>
            <h1 class="store-name">{{ $umkm->nama_usaha }}</h1>
            <p class="store-location">
                <i class="bi bi-geo-alt-fill"></i>
                {{ $umkm->kota ?? $umkm->kecamatan }}, {{ $umkm->provinsi ?? 'Indonesia' }}
            </p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">{{ $products->total() }}</div>
                    <div class="stat-label">Produk</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $umkm->products()->where('is_active', true)->count() }}</div>
                    <div class="stat-label">Tersedia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">5.0</div>
                    <div class="stat-label">Rating</div>
                </div>
            </div>
            
            <div class="hero-actions">
                <a href="#products" class="btn-hero btn-hero-primary">
                    <i class="bi bi-basket"></i>
                    Lihat Produk
                </a>
                @if($umkm->whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp) }}" target="_blank" class="btn-hero btn-hero-outline">
                    <i class="bi bi-whatsapp"></i>
                    Hubungi Kami
                </a>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Info Bar -->
<section class="info-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="info-item">
                    <i class="bi bi-truck"></i>
                    <span>Pengiriman ke seluruh {{ $umkm->kota ?? 'Indonesia' }}</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-item">
                    <i class="bi bi-shield-check"></i>
                    <span>Garansi kualitas produk</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-item">
                    <i class="bi bi-cash-stack"></i>
                    <span>Harga grosir kompetitif</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="store-content" id="products">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="sidebar-card">
                    <h6 class="sidebar-title">Tentang Toko</h6>
                    <p class="sidebar-text">
                        {{ $umkm->deskripsi ?? 'Toko bangunan terpercaya menyediakan berbagai material konstruksi berkualitas dengan harga kompetitif.' }}
                    </p>
                </div>
                
                <div class="sidebar-card">
                    <h6 class="sidebar-title">Kontak</h6>
                    <ul class="contact-list">
                        @if($umkm->alamat)
                        <li class="contact-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>{{ $umkm->alamat }}</span>
                        </li>
                        @endif
                        @if($umkm->telepon)
                        <li class="contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <span>{{ $umkm->telepon }}</span>
                        </li>
                        @endif
                        @if($umkm->email)
                        <li class="contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <span>{{ $umkm->email }}</span>
                        </li>
                        @endif
                    </ul>
                    @if($umkm->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp) }}" target="_blank" class="btn-whatsapp">
                        <i class="bi bi-whatsapp"></i>
                        Chat WhatsApp
                    </a>
                    @endif
                </div>
            </div>
            
            <!-- Products -->
            <div class="col-lg-9">
                <!-- Category Pills -->
                <div class="category-pills">
                    <a href="#" class="category-pill active">
                        <i class="bi bi-grid-3x3-gap"></i> Semua
                    </a>
                    @foreach($umkm->products()->with('categories')->get()->pluck('categories')->flatten()->unique('id')->take(5) as $category)
                    <a href="#" class="category-pill">{{ $category->nama }}</a>
                    @endforeach
                </div>
                
                <!-- Products Header -->
                <div class="products-header">
                    <h2 class="products-title">Katalog Produk</h2>
                    <span class="products-count">{{ $products->total() }} produk ditemukan</span>
                </div>
                
                <!-- Products Grid -->
                <div class="row g-3">
                    @forelse($products as $product)
                    <div class="col-6 col-md-4">
                        <a href="{{ route('catalog.show', $product) }}" class="product-card">
                            <div class="product-image">
                                <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" loading="lazy">
                                @if($product->created_at->diffInDays(now()) < 7)
                                <span class="product-badge">Baru</span>
                                @endif
                            </div>
                            <div class="product-body">
                                <span class="product-category">{{ $product->categories->first()->nama ?? 'Material' }}</span>
                                <h6 class="product-name">{{ $product->nama }}</h6>
                                <div class="product-meta">
                                    <div>
                                        <div class="product-price">{{ $product->formatted_price }}</div>
                                        <div class="product-unit">per {{ $product->satuan ?? 'pcs' }}</div>
                                    </div>
                                    <div class="product-stock {{ $product->stok < 10 ? 'low' : '' }}">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Stok {{ $product->stok > 99 ? '99+' : $product->stok }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-box-seam"></i>
                            <h5>Belum Ada Produk</h5>
                            <p>Toko ini sedang menyiapkan katalog produk terbaik untuk Anda.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
                
                @if($products->hasPages())
                <div class="pagination-wrapper">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
