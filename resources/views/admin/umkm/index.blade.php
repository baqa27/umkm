@extends('admin.layouts.app')

@section('title', 'Manajemen UMKM')
@section('page-title', 'Manajemen UMKM')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0">Kelola data UMKM yang terdaftar</p>
    </div>
    <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-2"></i>Tambah UMKM
    </a>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body">
        <form action="{{ route('admin.umkm.index') }}" method="GET" class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, alamat, atau kota..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            @if(request()->hasAny(['search', 'status']))
                <div class="col-md-3">
                    <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle me-2"></i>Reset
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- UMKM Table -->
<div class="card-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>UMKM</th>
                        <th>Pemilik</th>
                        <th>Lokasi</th>
                        <th>Kontak</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                        @if($umkm->logo)
                                            <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <i class="bi bi-shop text-primary"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="fw-semibold">{{ $umkm->nama_usaha }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $umkm->user->name }}</td>
                            <td>{{ $umkm->kota ?? $umkm->kecamatan ?? '-' }}</td>
                            <td>
                                <div class="small">
                                    @if($umkm->telepon)
                                        <div><i class="bi bi-telephone me-1 text-muted"></i>{{ $umkm->telepon }}</div>
                                    @endif
                                    @if($umkm->whatsapp)
                                        <div><i class="bi bi-whatsapp me-1 text-success"></i>{{ $umkm->whatsapp }}</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $umkm->products_count ?? $umkm->products->count() }} Produk
                                </span>
                            </td>
                            <td>
                                @if($umkm->is_active)
                                    <span class="badge-custom bg-success bg-opacity-10 text-success">Aktif</span>
                                @else
                                    <span class="badge-custom bg-danger bg-opacity-10 text-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.umkm.show', $umkm) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.umkm.toggle-status', $umkm) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $umkm->is_active ? 'warning' : 'success' }}" title="{{ $umkm->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="bi bi-{{ $umkm->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus UMKM ini? Semua produk terkait juga akan dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-shop" style="font-size: 3rem;"></i>
                                <p class="mt-2 mb-0">Belum ada UMKM terdaftar</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
@if($umkms->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $umkms->links() }}
    </div>
@endif
@endsection
