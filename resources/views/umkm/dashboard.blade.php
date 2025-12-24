@extends('umkm.layouts.app')

@section('title', 'Dashboard UMKM')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Card -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
    <div class="card-body p-4 p-lg-5 position-relative z-1">
        <div class="row align-items-center">
            <div class="col-md-8 text-white">
                <h3 class="fw-bold mb-2 ls-tight">Selamat datang, {{ auth()->user()->name }}!</h3>
                <p class="mb-0 opacity-90 fw-light">Kelola produk dan pantau performa UMKM Anda dalam satu panel terintegrasi.</p>
            </div>
            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <a href="{{ route('umkm.products.create') }}" class="btn btn-white text-success fw-bold rounded-pill px-4 shadow-sm hover-scale transition-all">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Produk
                </a>
            </div>
        </div>
    </div>
    <!-- Decorative Circle -->
    <div class="position-absolute top-0 end-0 p-5 mt-n5 me-n5 rounded-circle bg-white opacity-10" style="width: 200px; height: 200px;"></div>
    <div class="position-absolute bottom-0 start-0 p-5 mb-n5 ms-n5 rounded-circle bg-black opacity-10" style="width: 150px; height: 150px;"></div>
</div>

<!-- Stats -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow transition-all group">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted text-uppercase fw-bold extra-small mb-1 letter-spacing-1">Total Produk</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_products'] }}</h3>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top border-light d-flex align-items-center justify-content-between">
                    <a href="{{ route('umkm.products.index') }}" class="text-decoration-none extra-small fw-bold text-muted hover-text-primary transition-all">
                        Kelola Produk <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow transition-all group">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted text-uppercase fw-bold extra-small mb-1 letter-spacing-1">Produk Aktif</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ $stats['active_products'] }}</h3>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top border-light d-flex align-items-center justify-content-between">
                     <span class="text-success extra-small fw-bold"><i class="bi bi-broadcast me-1"></i> Tayang di Katalog</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 hover-shadow transition-all group">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-archive fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="text-muted text-uppercase fw-bold extra-small mb-1 letter-spacing-1">Total Stok</h6>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['total_stok']) }}</h3>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top border-light d-flex align-items-center justify-content-between">
                    <span class="text-muted extra-small">Akumulasi semua varian</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- UMKM Profile Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden">
            <div class="card-body text-center p-5">
                <div class="mb-4 position-relative d-inline-block">
                    @if($umkm->logo)
                        <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" class="rounded-circle shadow-sm p-1 bg-white border" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                            <i class="bi bi-shop text-success fs-1"></i>
                        </div>
                    @endif
                    <div class="position-absolute bottom-0 end-0 mb-1 me-1">
                        <span class="badge bg-success border border-white rounded-circle p-2" title="Terverifikasi"><i class="bi bi-check-lg"></i></span>
                    </div>
                </div>
                
                <h5 class="fw-bold text-dark mb-1">{{ $umkm->nama_usaha }}</h5>
                <p class="text-muted small mb-4"><i class="bi bi-geo-alt me-1"></i> {{ $umkm->kota ?? $umkm->kecamatan }}</p>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('umkm.profile.edit') }}" class="btn btn-outline-dark rounded-pill fw-bold btn-sm py-2">
                        <i class="bi bi-pencil me-2"></i>Edit Profil Bisnis
                    </a>
                    <a href="{{ route('umkm.public.show', $umkm) }}" class="btn btn-primary rounded-pill fw-bold btn-sm py-2" target="_blank">
                        <i class="bi bi-box-arrow-up-right me-2"></i>Lihat Halaman Publik
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Products Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Produk Terbaru</h6>
                    <small class="text-muted">Daftar produk yang baru saja Anda tambahkan</small>
                </div>
                <a href="{{ route('umkm.products.index') }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-muted hover-text-primary transition-all">Lihat Semua</a>
            </div>
            <div class="card-body p-0 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted text-uppercase extra-small fw-bold letter-spacing-1 border-0 rounded-start-3">Produk</th>
                                <th class="py-3 text-muted text-uppercase extra-small fw-bold letter-spacing-1 border-0">Harga</th>
                                <th class="py-3 text-muted text-uppercase extra-small fw-bold letter-spacing-1 border-0">Stok</th>
                                <th class="pe-4 py-3 text-end text-muted text-uppercase extra-small fw-bold letter-spacing-1 border-0 rounded-end-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProducts as $product)
                                <tr>
                                    <td class="ps-4 py-3 border-light">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" class="rounded-3 me-3 border border-light object-fit-cover" style="width: 48px; height: 48px;">
                                            <div>
                                                <div class="fw-bold text-dark text-truncate" style="max-width: 200px;">{{ $product->nama }}</div>
                                                <small class="text-muted extra-small">ID: #{{ $product->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-dark border-light">{{ $product->formatted_price }}</td>
                                    <td class="border-light">
                                        <div class="d-flex align-items-center">
                                            <span class="fw-medium text-dark me-2">{{ number_format($product->stok) }}</span>
                                            <div class="progress flex-grow-1" style="height: 4px; width: 40px;">
                                                <div class="progress-bar bg-success opacity-75" role="progressbar" style="width: {{ min(100, $product->stok) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 border-light">
                                        @if($product->is_active)
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 extra-small">Aktif</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 extra-small">Nonaktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 border-0">
                                        <div class="py-4">
                                            <i class="bi bi-box-seam fs-1 text-muted opacity-25 mb-3 d-block"></i>
                                            <p class="text-muted small mb-3">Belum ada produk yang ditambahkan.</p>
                                            <a href="{{ route('umkm.products.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                                                Tambah Produk Pertama
                                            </a>
                                        </div>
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

<style>
/* Custom Utilities for this page */
.ls-tight { letter-spacing: -0.025em; }
.letter-spacing-1 { letter-spacing: 0.05em; }
.extra-small { font-size: 0.7rem; }
.hover-scale:hover { transform: scale(1.02); }
.hover-shadow:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important; transform: translateY(-3px); }
.transition-all { transition: all 0.3s ease; }
.hover-text-primary:hover { color: var(--bs-primary) !important; }
.btn-white { background-color: #fff; border: 1px solid transparent; }
.btn-white:hover { background-color: #f8f9fa; }
</style>
@endsection
