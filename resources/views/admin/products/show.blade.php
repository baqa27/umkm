@extends('admin.layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card-custom p-3">
            <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" class="w-100 rounded" style="max-height: 400px; object-fit: cover;" id="mainImage">
            
            @if($product->images->count() > 1)
                <div class="d-flex gap-2 mt-3 overflow-auto">
                    @foreach($product->images as $image)
                        <img src="{{ $image->url }}" alt="{{ $product->nama }}" class="rounded" 
                             style="width: 70px; height: 70px; object-fit: cover; cursor: pointer;"
                             onclick="document.getElementById('mainImage').src = this.src">
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="card-custom p-4">
            <div class="mb-3">
                @foreach($product->categories as $category)
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $category->nama }}</span>
                @endforeach
                @if($product->is_active)
                    <span class="badge bg-success ms-2">Aktif</span>
                @else
                    <span class="badge bg-danger ms-2">Nonaktif</span>
                @endif
            </div>
            
            <h3 class="fw-bold mb-3">{{ $product->nama }}</h3>
            
            <div class="mb-4">
                <span class="h2 fw-bold text-primary">{{ $product->formatted_price }}</span>
                <span class="text-muted">/ {{ $product->satuan }}</span>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="bg-light rounded p-3">
                        <small class="text-muted d-block">Stok Tersedia</small>
                        <strong class="h5">{{ number_format($product->stok) }} {{ $product->satuan }}</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-light rounded p-3">
                        <small class="text-muted d-block">UMKM</small>
                        <strong>{{ $product->umkm->nama_usaha }}</strong>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <h6 class="fw-bold">Deskripsi</h6>
                <p class="text-muted">{{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
            
            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary-custom">
                    <i class="bi bi-pencil me-2"></i>Edit Produk
                </a>
                <a href="{{ route('catalog.show', $product) }}" class="btn btn-outline-primary" target="_blank">
                    <i class="bi bi-globe me-2"></i>Lihat Publik
                </a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
