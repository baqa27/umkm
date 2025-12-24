<x-guest-layout>
    <div class="auth-form-header">
        <a href="{{ route('home') }}" class="auth-form-logo">
            <div class="auth-form-logo-icon">
                <i class="bi bi-building-fill"></i>
            </div>
            <span class="auth-form-logo-text">TB.BANU SNI</span>
        </a>
        <h1 class="auth-form-title">Selamat Datang!</h1>
        <p class="auth-form-subtitle">Masuk ke akun Anda untuk melanjutkan</p>
    </div>
    
    <div class="auth-card">
        <!-- Session Status -->
        @if (session('status'))
            <div class="auth-alert auth-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('status') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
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
                    autofocus 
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
                    placeholder="••••••••"
                    required 
                    autocomplete="current-password"
                >
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Remember Me -->
            <div class="form-checkbox-wrapper">
                <input id="remember_me" type="checkbox" class="form-checkbox" name="remember">
                <label for="remember_me" class="form-checkbox-label">Ingat saya</label>
            </div>
            
            <div class="form-actions">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="form-link">
                        Lupa password?
                    </a>
                @endif
                
                <button type="submit" class="btn-submit">
                    Masuk
                </button>
            </div>
        </form>
    </div>
    
    <div class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</x-guest-layout>
