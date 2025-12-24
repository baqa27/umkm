@extends('admin.layouts.app')

@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Kelola semua produk UMKM</p>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Pencarian</label>
                <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Kategori</label>
                <select name="category" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">UMKM</label>
                <select name="umkm" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua UMKM</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ request('umkm') == $umkm->id ? 'selected' : '' }}>{{ Str::limit($umkm->nama_usaha, 20) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Status</label>
                <select name="status" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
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
        <div class="col-sm-6 col-lg-3">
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
                            <span class="badge badge-primary" style="background: #dbeafe; color: #2563eb;">{{ $category->nama }}</span>
                        @endforeach
                    </div>
                    <h6 class="fw-bold mb-2" style="font-size: 0.95rem;">{{ Str::limit($product->nama, 30) }}</h6>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-shop me-1"></i>{{ Str::limit($product->umkm->nama_usaha, 20) }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold" style="color: #2563eb;">{{ $product->formatted_price }}</span>
                        <span class="small text-muted">Stok: {{ number_format($product->stok) }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline flex-grow-1" title="Lihat">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline flex-grow-1" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100" title="Hapus">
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
                    <p class="text-muted mb-4">Mulai tambahkan produk baru</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($products->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
@endif
@endsection
