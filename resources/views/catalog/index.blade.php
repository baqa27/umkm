@extends('layouts.public')

@section('title', 'Katalog Produk - TB.BANU SNI')

@push('styles')
<style>
/* Page Header */
.page-header {
    background: white;
    border-bottom: 1px solid #e2e8f0;
    padding: 2.5rem 0;
}
.breadcrumb-nav {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 0.75rem;
}
.breadcrumb-nav a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s;
}
.breadcrumb-nav a:hover { color: #2563eb; }
.breadcrumb-nav .separator { color: #cbd5e1; }
.page-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.5rem;
}
.page-desc { color: #64748b; font-size: 1rem; margin: 0; }

/* Main Content */
.catalog-content { padding: 2rem 0 4rem; background: #f8fafc; min-height: 60vh; }

/* Sidebar */
.filter-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    border: 1px solid #e2e8f0;
    position: sticky;
    top: 100px;
}
.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f5f9;
}
.filter-title {
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #0f172a;
    margin: 0;
}
.filter-reset {
    font-size: 0.8rem;
    color: #ef4444;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}
.filter-reset:hover { color: #dc2626; }
.filter-section { margin-bottom: 1.5rem; }
.filter-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 0.75rem;
    display: block;
}
.filter-input {
    width: 100%;
    padding: 0.75rem 1rem;
    padding-left: 2.5rem;
    font-size: 0.9rem;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #f8fafc;
    transition: all 0.2s;
}
.filter-input:focus {
    outline: none;
    border-color: #2563eb;
    background: white;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
.search-wrapper {
    position: relative;
}
.search-wrapper i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}
.filter-select {
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.2s;
}
.filter-select:focus {
    outline: none;
    border-color: #2563eb;
    background: white;
}
.filter-radio {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.filter-radio label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    color: #334155;
    transition: background 0.2s;
}
.filter-radio label:hover { background: #f8fafc; }
.filter-radio input[type="radio"] {
    width: 16px;
    height: 16px;
    accent-color: #2563eb;
}
.price-inputs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.price-inputs input {
    flex: 1;
    padding: 0.625rem 0.75rem;
    font-size: 0.85rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
}
.price-inputs input:focus {
    outline: none;
    border-color: #2563eb;
    background: white;
}
.price-inputs span { color: #94a3b8; font-size: 0.9rem; }
.filter-btn {
    width: 100%;
    padding: 0.875rem;
    background: #0f172a;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 0.5rem;
}
.filter-btn:hover { background: #1e293b; }

/* Products Grid */
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}
.products-count {
    font-size: 0.9rem;
    color: #64748b;
}
.products-count strong { color: #0f172a; }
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
    background: white;
    color: #0f172a;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-radius: 50px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.product-action {
    position: absolute;
    bottom: 0.75rem;
    right: 0.75rem;
    width: 36px;
    height: 36px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    opacity: 0;
    transform: translateY(10px);
    transition: all 0.3s;
}
.product-card:hover .product-action {
    opacity: 1;
    transform: translateY(0);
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
    color: #64748b;
    margin-bottom: 0.5rem;
}
.product-name {
    font-weight: 600;
    font-size: 0.95rem;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 0.5rem;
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
    font-size: 1.1rem;
    color: #0f172a;
}
.product-store {
    font-size: 0.75rem;
    color: #64748b;
    text-align: right;
}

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
.empty-state p { color: #64748b; margin-bottom: 1.5rem; }

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #e2e8f0;
}
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav class="breadcrumb-nav">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="separator">/</span>
            <span>Katalog</span>
        </nav>
        <h1 class="page-title">
            @if($currentCategory)
                {{ $currentCategory->nama }}
            @elseif($currentUmkm)
                Koleksi {{ $currentUmkm->nama_usaha }}
            @else
                Semua Produk
            @endif
        </h1>
        <p class="page-desc">Temukan produk UMKM terbaik dengan kualitas terjamin</p>
    </div>
</div>

<!-- Main Content -->
<div class="catalog-content">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="filter-card">
                    <div class="filter-header">
                        <h6 class="filter-title">Filter</h6>
                        @if(request()->hasAny(['search', 'category', 'umkm', 'min_price', 'max_price', 'sort']))
                            <a href="{{ route('catalog.index') }}" class="filter-reset">
                                <i class="bi bi-x-circle"></i> Reset
                            </a>
                        @endif
                    </div>
                    
                    <form action="{{ route('catalog.index') }}" method="GET">
                        <!-- Search -->
                        <div class="filter-section">
                            <label class="filter-label">Pencarian</label>
                            <div class="search-wrapper">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search" class="filter-input" placeholder="Cari produk..." value="{{ request('search') }}">
                            </div>
                        </div>
                        
                        <!-- Categories -->
                        <div class="filter-section">
                            <label class="filter-label">Kategori</label>
                            <div class="filter-radio">
                                <label>
                                    <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                                    Semua Kategori
                                </label>
                                @foreach($categories as $category)
                                <label>
                                    <input type="radio" name="category" value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'checked' : '' }} onchange="this.form.submit()">
                                    {{ $category->nama }}
                                </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- UMKM -->
                        <div class="filter-section">
                            <label class="filter-label">Mitra UMKM</label>
                            <select name="umkm" class="filter-select" onchange="this.form.submit()">
                                <option value="">Semua UMKM</option>
                                @foreach($umkms as $umkm)
                                <option value="{{ $umkm->slug }}" {{ request('umkm') == $umkm->slug ? 'selected' : '' }}>
                                    {{ $umkm->nama_usaha }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Price -->
                        <div class="filter-section">
                            <label class="filter-label">Rentang Harga</label>
                            <div class="price-inputs">
                                <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}">
                                <span>-</span>
                                <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}">
                            </div>
                        </div>
                        
                        <!-- Sort -->
                        <div class="filter-section">
                            <label class="filter-label">Urutkan</label>
                            <select name="sort" class="filter-select" onchange="this.form.submit()">
                                <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="filter-btn">
                            <i class="bi bi-funnel me-2"></i>Terapkan Filter
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Products -->
            <div class="col-lg-9">
                <div class="products-header">
                    <span class="products-count">
                        Menampilkan <strong>{{ $products->count() }}</strong> dari {{ $products->total() }} produk
                    </span>
                </div>
                
                <div class="row g-3">
                    @forelse($products as $product)
                    <div class="col-6 col-md-4">
                        <a href="{{ route('catalog.show', $product) }}" class="product-card">
                            <div class="product-image">
                                <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" loading="lazy">
                                @if($product->created_at->diffInDays(now()) < 7)
                                <span class="product-badge">Baru</span>
                                @endif
                                <div class="product-action">
                                    <i class="bi bi-arrow-up-right"></i>
                                </div>
                            </div>
                            <div class="product-body">
                                <span class="product-category">
                                    {{ $product->categories->first()->nama ?? 'Material' }}
                                </span>
                                <h6 class="product-name">{{ $product->nama }}</h6>
                                <div class="product-meta">
                                    <div>
                                        <div class="product-price">{{ $product->formatted_price }}</div>
                                    </div>
                                    <div class="product-store">{{ $product->umkm->nama_usaha }}</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-search"></i>
                            <h5>Tidak ada produk ditemukan</h5>
                            <p>Coba kata kunci lain atau reset filter Anda</p>
                            <a href="{{ route('catalog.index') }}" class="btn-modern btn-outline">
                                Reset Filter
                            </a>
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
</div>
@endsection
