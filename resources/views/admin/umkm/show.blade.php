@extends('admin.layouts.app')

@section('title', 'Detail UMKM')
@section('page-title', 'Detail UMKM')

@section('content')
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card-custom">
            <div class="card-body text-center">
                <div class="mb-4">
                    @if($umkm->logo)
                        <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                            <i class="bi bi-shop text-primary" style="font-size: 3rem;"></i>
                        </div>
                    @endif
                </div>
                
                <h4 class="fw-bold mb-2">{{ $umkm->nama_usaha }}</h4>
                <p class="text-muted mb-3">{{ $umkm->user->name }}</p>
                
                @if($umkm->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-danger">Nonaktif</span>
                @endif
                
                <hr class="my-4">
                
                <div class="text-start">
                    <p class="small text-muted mb-2"><i class="bi bi-geo-alt me-2"></i>{{ $umkm->full_address }}</p>
                    @if($umkm->telepon)
                        <p class="small text-muted mb-2"><i class="bi bi-telephone me-2"></i>{{ $umkm->telepon }}</p>
                    @endif
                    @if($umkm->whatsapp)
                        <p class="small text-muted mb-2"><i class="bi bi-whatsapp me-2"></i>{{ $umkm->whatsapp }}</p>
                    @endif
                    @if($umkm->email)
                        <p class="small text-muted mb-2"><i class="bi bi-envelope me-2"></i>{{ $umkm->email }}</p>
                    @endif
                </div>
                
                <hr class="my-4">
                
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-primary-custom">
                        <i class="bi bi-pencil me-2"></i>Edit UMKM
                    </a>
                    <a href="{{ route('umkm.public.show', $umkm) }}" class="btn btn-outline-primary" target="_blank">
                        <i class="bi bi-globe me-2"></i>Lihat Halaman Publik
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Description -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Deskripsi Usaha</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $umkm->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
        </div>
        
        <!-- Products -->
        <div class="card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Produk ({{ $umkm->products->count() }})</h6>
                <a href="{{ route('admin.products.create', ['umkm' => $umkm->id]) }}" class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-plus me-1"></i>Tambah
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($umkm->products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                            <span>{{ Str::limit($product->nama, 30) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @foreach($product->categories->take(2) as $category)
                                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $category->nama }}</span>
                                        @endforeach
                                    </td>
                                    <td class="fw-semibold">{{ $product->formatted_price }}</td>
                                    <td>{{ number_format($product->stok) }}</td>
                                    <td>
                                        @if($product->is_active)
                                            <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger">Nonaktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada produk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
