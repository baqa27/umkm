@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden group hover-shadow transition-all">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-shop fs-4"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-bold extra-small ls-wider mb-1">Total UMKM</h6>
                    <h3 class="fw-bold text-dark mb-0 ls-tight">{{ $stats['total_umkm'] }}</h3>
                </div>
                <div class="mt-4 pt-3 border-top border-light d-flex align-items-center text-success extra-small fw-bold">
                    <i class="bi bi-arrow-up-right me-1"></i>
                    <span>{{ $stats['active_umkm'] }} Aktif</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden group hover-shadow transition-all">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-bold extra-small ls-wider mb-1">Produk</h6>
                    <h3 class="fw-bold text-dark mb-0 ls-tight">{{ $stats['total_products'] }}</h3>
                </div>
                <div class="mt-4 pt-3 border-top border-light d-flex align-items-center text-success extra-small fw-bold">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    <span>{{ $stats['active_products'] }} Siap Jual</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden group hover-shadow transition-all">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-tags-fill fs-4"></i>
                    </div>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-bold extra-small ls-wider mb-1">Kategori</h6>
                    <h3 class="fw-bold text-dark mb-0 ls-tight">{{ $stats['total_categories'] }}</h3>
                </div>
                <div class="mt-4 pt-3 border-top border-light">
                    <a href="{{ route('admin.categories.index') }}" class="text-decoration-none extra-small fw-bold text-muted hover-text-primary transition-all">
                        Kelola Kategori <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden group hover-shadow transition-all">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
                <div>
                    <h6 class="text-muted text-uppercase fw-bold extra-small ls-wider mb-1">Pengguna</h6>
                    <h3 class="fw-bold text-dark mb-0 ls-tight">{{ $stats['total_users'] }}</h3>
                </div>
                <div class="mt-4 pt-3 border-top border-light text-muted extra-small">
                    Admin & Mitra UMKM
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Products per Category Chart -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Statistik Produk</h6>
                    <small class="text-muted">Distribusi produk per kategori</small>
                </div>
                <button class="btn btn-sm btn-light rounded-pill px-3">
                    <i class="bi bi-download me-1"></i> Export
                </button>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 300px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent UMKMs -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark">Mitra Terbaru</h6>
                <a href="{{ route('admin.umkm.index') }}" class="text-decoration-none small fw-bold text-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0 mt-3">
                <div class="list-group list-group-flush">
                    @forelse($recentUmkms as $umkm)
                        <div class="list-group-item border-0 px-4 py-3 d-flex align-items-center hover-bg-light transition-all">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 flex-shrink-0 fw-bold text-primary" style="width: 40px; height: 40px;">
                                {{ substr($umkm->nama_usaha, 0, 1) }}
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <h6 class="mb-0 fw-bold text-dark text-truncate fs-6">{{ $umkm->nama_usaha }}</h6>
                                <small class="text-muted d-block text-truncate">{{ $umkm->user->name }}</small>
                            </div>
                            <div class="ms-2">
                                @if($umkm->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 extra-small">Aktif</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 extra-small">Nonaktif</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-shop fs-1 text-muted opacity-25 mb-2"></i>
                            <p class="text-muted small mb-0">Belum ada data UMKM</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Produk Baru Ditambahkan</h6>
                    <small class="text-muted">Pantau produk terbaru yang masuk</small>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-dark rounded-pill px-4">
                    Kelola Produk
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted text-uppercase extra-small fw-bold ls-wider border-0 rounded-start-3">Produk</th>
                                <th class="py-3 text-muted text-uppercase extra-small fw-bold ls-wider border-0">UMKM</th>
                                <th class="py-3 text-muted text-uppercase extra-small fw-bold ls-wider border-0">Kategori</th>
                                <th class="py-3 text-muted text-uppercase extra-small fw-bold ls-wider border-0">Harga</th>
                                <th class="py-3 text-muted text-uppercase extra-small fw-bold ls-wider border-0">Stok</th>
                                <th class="pe-4 py-3 text-end text-muted text-uppercase extra-small fw-bold ls-wider border-0 rounded-end-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProducts as $product)
                                <tr>
                                    <td class="ps-4 py-3 border-light">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $product->primaryImageUrl }}" alt="{{ $product->nama }}" class="rounded-3 me-3 border border-light object-fit-cover" style="width: 48px; height: 48px;">
                                            <div>
                                                <div class="fw-bold text-dark">{{ Str::limit($product->nama, 30) }}</div>
                                                <small class="text-muted extra-small">ID: #{{ $product->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="border-light">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-shop me-2 text-muted small"></i>
                                            <span class="fw-medium text-dark">{{ Str::limit($product->umkm->nama_usaha, 20) }}</span>
                                        </div>
                                    </td>
                                    <td class="border-light">
                                        @foreach($product->categories->take(1) as $category)
                                            <span class="badge bg-light text-dark border fw-normal">{{ $category->nama }}</span>
                                        @endforeach
                                        @if($product->categories->count() > 1)
                                            <span class="badge bg-light text-muted border fw-normal">+{{ $product->categories->count() - 1 }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark border-light">{{ $product->formatted_price }}</td>
                                    <td class="border-light">
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px; width: 60px;">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ min(100, $product->stok) }}%"></div>
                                            </div>
                                            <span class="small text-muted">{{ number_format($product->stok) }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 border-light">
                                        @if($product->is_active)
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">Aktif</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1">Nonaktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 border-0">
                                        <i class="bi bi-box-seam fs-1 text-muted opacity-25 mb-2"></i>
                                        <p class="text-muted small mb-0">Belum ada data produk</p>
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
/* Dashboard Specific Utilities */
.ls-tight { letter-spacing: -0.025em; }
.ls-wider { letter-spacing: 0.1em; }
.extra-small { font-size: 0.7rem; }
.hover-shadow:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important; transform: translateY(-3px); }
.transition-all { transition: all 0.3s ease; }
.hover-text-primary:hover { color: var(--bs-primary) !important; }
.hover-bg-light:hover { background-color: var(--bs-light) !important; }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('categoryChart').getContext('2d');
    
    // Modern Palette
    const colors = [
        '#1E3A8A', '#3B82F6', '#10B981', '#F59E0B', '#EF4444', 
        '#8B5CF6', '#EC4899', '#14B8A6', '#F97316', '#84CC16'
    ];

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($productsPerCategory->pluck('nama')) !!},
            datasets: [{
                label: 'Jumlah Produk',
                data: {!! json_encode($productsPerCategory->pluck('products_count')) !!},
                backgroundColor: colors,
                borderRadius: 6,
                borderSkipped: false,
                barThickness: 30, // Thinner, cleaner bars
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#fff',
                    titleColor: '#111',
                    bodyColor: '#666',
                    borderColor: '#eee',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' Produk';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f3f4f6',
                        borderDash: [5, 5]
                    },
                    ticks: {
                        font: { size: 11, family: "'Plus Jakarta Sans', sans-serif" },
                        color: '#9ca3af'
                    },
                    border: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { size: 11, family: "'Plus Jakarta Sans', sans-serif" },
                        color: '#6b7280'
                    },
                    border: { display: false }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    });
</script>
@endpush
