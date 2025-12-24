@extends('umkm.layouts.app')

@section('title', 'Produk Saya')
@section('page-title', 'Produk Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Kelola produk UMKM Anda</p>
    <a href="{{ route('umkm.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body p-4">
        <form action="{{ route('umkm.products.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Pencarian</label>
                <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Kategori</label>
                <select name="category" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="row g-4">
    @forelse($products as $product)
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100">
                <div class="position-relative">
                    <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" class="w-100" style="height: 180px; object-fit: cover; border-radius: 16px 16px 0 0;">
                    <div class="position-absolute top-0 end-0 m-2">
                        @if($product->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        @foreach($product->categories->take(2) as $category)
                            <span class="badge" style="background: #d1fae5; color: #059669;">{{ $category->nama }}</span>
                        @endforeach
                    </div>
                    <h6 class="fw-bold mb-2" style="font-size: 0.95rem;">{{ Str::limit($product->nama, 30) }}</h6>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold" style="color: #059669;">{{ $product->formatted_price }}</span>
                        <span class="small text-muted">Stok: {{ number_format($product->stok) }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('umkm.products.edit', $product) }}" class="btn btn-sm btn-outline flex-grow-1">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <form action="{{ route('umkm.products.destroy', $product) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-box-seam" style="font-size: 4rem; color: #cbd5e1;"></i>
                    <h5 class="mt-3 fw-bold">Belum ada produk</h5>
                    <p class="text-muted mb-4">Mulai tambahkan produk pertama Anda</p>
                    <a href="{{ route('umkm.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($products->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
@endif
@endsection
