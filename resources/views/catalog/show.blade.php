@extends('layouts.public')

@section('title', $product->nama . ' - TB.BANU SNI')

@push('styles')
<style>
/* Product Detail Page */
.product-detail { background: white; min-height: 100vh; }

/* Breadcrumb */
.breadcrumb-nav {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 1.5rem;
    padding-top: 1.5rem;
}
.breadcrumb-nav a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s;
}
.breadcrumb-nav a:hover { color: #2563eb; }
.breadcrumb-nav .separator { color: #cbd5e1; }

/* Gallery */
.product-gallery {
    position: sticky;
    top: 100px;
}
.main-image {
    aspect-ratio: 4/3;
    background: #f1f5f9;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 1rem;
}
.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.thumbnail-list {
    display: flex;
    gap: 0.75rem;
    overflow-x: auto;
    padding-bottom: 0.5rem;
}
.thumbnail-list::-webkit-scrollbar { height: 4px; }
.thumbnail-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.thumbnail-item {
    width: 80px;
    height: 80px;
    flex-shrink: 0;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s;
}
.thumbnail-item:hover { border-color: #cbd5e1; }
.thumbnail-item.active { border-color: #2563eb; }
.thumbnail-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Product Info */
.product-info { padding-top: 1.5rem; }
.product-categories {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 0.75rem;
}
.product-category-tag {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #2563eb;
    text-decoration: none;
    transition: color 0.2s;
}
.product-category-tag:hover { color: #1d4ed8; }
.product-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.75rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.3;
    margin-bottom: 1.5rem;
}
.product-price-section {
    display: flex;
    align-items: baseline;
    gap: 0.75rem;
    padding-bottom: 1.5rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
}
.product-price {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
}
.product-unit {
    font-size: 1rem;
    color: #64748b;
}

/* Info Section */
.info-section {
    margin-bottom: 1.5rem;
}
.info-title {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #64748b;
    margin-bottom: 0.75rem;
}
.info-text {
    font-size: 0.95rem;
    color: #475569;
    line-height: 1.7;
}

/* Stock & Store Info */
.info-cards {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}
.info-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    background: #f8fafc;
    border-radius: 12px;
}
.info-card-label {
    font-size: 0.9rem;
    color: #64748b;
}
.info-card-value {
    font-weight: 600;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.info-card-value.success { color: #059669; }
.info-card-value.danger { color: #dc2626; }

/* Store Card */
.store-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}
.store-logo {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    object-fit: cover;
    background: #f1f5f9;
}
.store-logo-placeholder {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 1.25rem;
}
.store-info { flex: 1; }
.store-name {
    font-weight: 700;
    font-size: 0.95rem;
    color: #0f172a;
    margin-bottom: 0.25rem;
}
.store-location {
    font-size: 0.8rem;
    color: #64748b;
}
.store-link {
    padding: 0.5rem 1rem;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    transition: all 0.2s;
}
.store-link:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.btn-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    font-weight: 600;
    font-size: 1rem;
    border-radius: 14px;
    text-decoration: none;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
}
.btn-whatsapp {
    background: #25D366;
    color: white;
}
.btn-whatsapp:hover {
    background: #1ebe57;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3);
    color: white;
}
.btn-phone {
    background: white;
    color: #0f172a;
    border: 1.5px solid #e2e8f0;
}
.btn-phone:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Related Products */
.related-section {
    padding: 4rem 0;
    background: #f8fafc;
    margin-top: 3rem;
}
.related-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 1.5rem;
}
.related-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.25rem;
}
.related-subtitle {
    font-size: 0.9rem;
    color: #64748b;
    margin: 0;
}
.related-link {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2563eb;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.35rem;
}
.related-link:hover { color: #1d4ed8; }

/* Related Product Card */
.related-card {
    display: block;
    text-decoration: none;
}
.related-image {
    aspect-ratio: 1;
    background: #f1f5f9;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 0.75rem;
}
.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.related-card:hover .related-image img { transform: scale(1.05); }
.related-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: #0f172a;
    margin-bottom: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.related-price {
    font-size: 0.85rem;
    color: #64748b;
}
</style>
@endpush

@section('content')
<div class="product-detail">
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav class="breadcrumb-nav">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="separator">/</span>
            <a href="{{ route('catalog.index') }}">Katalog</a>
            <span class="separator">/</span>
            <span>{{ Str::limit($product->nama, 30) }}</span>
        </nav>
        
        <div class="row g-5">
            <!-- Gallery -->
            <div class="col-lg-7">
                <div class="product-gallery">
                    <div class="main-image">
                        <img id="mainImage" src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}">
                    </div>
                    
                    @if($product->images->count() > 1)
                    <div class="thumbnail-list">
                        @foreach($product->images as $image)
                        <div class="thumbnail-item {{ $loop->first ? 'active' : '' }}" onclick="changeImage(this, '{{ $image->url }}')">
                            <img src="{{ $image->url }}" alt="{{ $product->nama }}">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-5">
                <div class="product-info">
                    <div class="product-categories">
                        @foreach($product->categories as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="product-category-tag">
                            {{ $category->nama }}
                        </a>
                        @endforeach
                    </div>
                    
                    <h1 class="product-title">{{ $product->nama }}</h1>
                    
                    <div class="product-price-section">
                        <span class="product-price">{{ $product->formatted_price }}</span>
                        <span class="product-unit">/ {{ $product->satuan }}</span>
                    </div>
                    
                    <!-- Description -->
                    <div class="info-section">
                        <h6 class="info-title">Tentang Produk</h6>
                        <p class="info-text">
                            {!! nl2br(e($product->deskripsi ?? 'Tidak ada deskripsi tersedia.')) !!}
                        </p>
                    </div>
                    
                    <!-- Stock & Info -->
                    <div class="info-cards">
                        <div class="info-card">
                            <span class="info-card-label">Ketersediaan</span>
                            @if($product->stok > 0)
                            <span class="info-card-value success">
                                <i class="bi bi-check-circle-fill"></i>
                                Tersedia ({{ number_format($product->stok) }})
                            </span>
                            @else
                            <span class="info-card-value danger">
                                <i class="bi bi-x-circle-fill"></i>
                                Habis
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Store Card -->
                    <div class="store-card">
                        @if($product->umkm->logo)
                        <img src="{{ $product->umkm->logo_url }}" alt="{{ $product->umkm->nama_usaha }}" class="store-logo">
                        @else
                        <div class="store-logo-placeholder">
                            <i class="bi bi-shop"></i>
                        </div>
                        @endif
                        <div class="store-info">
                            <h6 class="store-name">{{ $product->umkm->nama_usaha }}</h6>
                            <p class="store-location">{{ $product->umkm->kota ?? 'Lokasi tidak tersedia' }}</p>
                        </div>
                        <a href="{{ route('umkm.public.show', $product->umkm) }}" class="store-link">
                            Kunjungi
                        </a>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        @if($product->umkm->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->umkm->whatsapp) }}?text=Halo, saya tertarik dengan produk {{ $product->nama }} ({{ route('catalog.show', $product) }})" 
                           target="_blank" class="btn-action btn-whatsapp">
                            <i class="bi bi-whatsapp"></i>
                            Beli via WhatsApp
                        </a>
                        @endif
                        @if($product->umkm->telepon)
                        <a href="tel:{{ $product->umkm->telepon }}" class="btn-action btn-phone">
                            <i class="bi bi-telephone"></i>
                            Hubungi Telepon
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="related-section">
        <div class="container">
            <div class="related-header">
                <div>
                    <h2 class="related-title">Produk Sejenis</h2>
                    <p class="related-subtitle">Pilihan lain yang mungkin Anda suka</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="related-link">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="row g-3">
                @foreach($relatedProducts as $related)
                <div class="col-6 col-md-3">
                    <a href="{{ route('catalog.show', $related) }}" class="related-card">
                        <div class="related-image">
                            <img src="{{ $related->primaryImageUrl }}" alt="{{ $related->nama }}" loading="lazy">
                        </div>
                        <h6 class="related-name">{{ $related->nama }}</h6>
                        <span class="related-price">{{ $related->formatted_price }}</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>

<script>
function changeImage(element, url) {
    document.getElementById('mainImage').src = url;
    document.querySelectorAll('.thumbnail-item').forEach(t => t.classList.remove('active'));
    element.classList.add('active');
}
</script>
@endsection
