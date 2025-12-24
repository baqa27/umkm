<x-guest-layout>
    <div class="auth-form-header">
        <a href="{{ route('home') }}" class="auth-form-logo">
            <div class="auth-form-logo-icon">
                <i class="bi bi-building-fill"></i>
            </div>
            <span class="auth-form-logo-text">TB.BANU SNI</span>
        </a>
        <h1 class="auth-form-title">Buat Akun Baru</h1>
        <p class="auth-form-subtitle">Daftar untuk mulai menggunakan platform</p>
    </div>
    
    <div class="auth-card">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input 
                    id="name" 
                    type="text" 
                    name="name" 
                    class="form-input" 
                    value="{{ old('name') }}" 
                    placeholder="Masukkan nama lengkap"
                    required 
                    autofocus 
                    autocomplete="name"
                >
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Email -->
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    class="form-input" 
                    value="{{ old('email') }}" 
                    placeholder="nama@email.com"
                    required 
                    autocomplete="username"
                >
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="Minimal 8 karakter"
                    required 
                    autocomplete="new-password"
                >
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input 
                    id="password_confirmation" 
                    type="password" 
                    name="password_confirmation" 
                    class="form-input" 
                    placeholder="Ulangi password"
                    required 
                    autocomplete="new-password"
                >
                @error('password_confirmation')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="form-actions" style="justify-content: flex-end;">
                <button type="submit" class="btn-submit">
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>
    
    <div class="auth-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</x-guest-layout>
