@extends('umkm.layouts.app')

@section('title', 'Profil UMKM')
@section('page-title', 'Profil UMKM')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header bg-transparent border-bottom p-3">
                <h6 class="mb-0 fw-bold">{{ $umkm ? 'Edit Profil UMKM' : 'Lengkapi Profil UMKM' }}</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('umkm.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="nama_usaha" class="form-control @error('nama_usaha') is-invalid @enderror" value="{{ old('nama_usaha', $umkm?->nama_usaha) }}" required>
                            @error('nama_usaha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2" required>{{ old('alamat', $umkm?->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Kelurahan</label>
                            <input type="text" name="kelurahan" class="form-control" value="{{ old('kelurahan', $umkm?->kelurahan) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $umkm?->kecamatan) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kota</label>
                            <input type="text" name="kota" class="form-control" value="{{ old('kota', $umkm?->kota) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Provinsi</label>
                            <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi', $umkm?->provinsi) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $umkm?->kode_pos) }}">
                        </div>
                        
                        <div class="col-12"><hr></div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $umkm?->telepon) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $umkm?->whatsapp) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email Usaha</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $umkm?->email) }}">
                        </div>
                        
                        <div class="col-12"><hr></div>
                        
                        <div class="col-12">
                            <label class="form-label">Deskripsi Usaha</label>
                            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $umkm?->deskripsi) }}</textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Logo</label>
                            @if($umkm?->logo)
                                <div class="mb-2">
                                    <img src="{{ $umkm->logo_url }}" alt="Logo" class="rounded" style="height: 80px;">
                                </div>
                            @endif
                            <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF. Maks: 2MB</small>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save me-2"></i>Simpan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
