@extends('layouts.app')

@section('title', 'Masuk — ' . config('app.name'))

@section('content')
<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-7 col-lg-5">
        <div class="mp-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="mp-brand-badge mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-person-lock"></i>
                </div>
                <h4 class="fw-bold mb-1">Masuk ke NexaMarket</h4>
                <p class="text-muted small mb-0">Silakan masuk untuk melanjutkan belanja atau mengelola toko.</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control border-start-0 @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                        <input type="password" id="password" name="password"
                               class="form-control border-start-0 @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-mp-primary w-100 py-2.5 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Sekarang
                </button>
            </form>

            <div class="text-center small text-muted mb-4">
                Belum punya akun?
                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--mp-primary);">Daftar di sini</a>
            </div>

            <div class="mp-gradient-soft rounded-4 p-3 border">
                <div class="fw-semibold small mb-2 text-dark">
                    <i class="bi bi-info-circle-fill me-1 text-primary"></i>Akun Demo Seeder (Password: <code>password123</code>)
                </div>
                <div class="d-flex flex-column gap-2">
                    <button type="button" class="btn btn-sm btn-white bg-white border text-start rounded-3 d-flex justify-content-between align-items-center"
                            onclick="fillDemoLogin('admin@marketplace.test', 'password123')">
                        <span><strong>Admin:</strong> admin@marketplace.test</span>
                        <span class="badge bg-primary">Isi Form</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-white bg-white border text-start rounded-3 d-flex justify-content-between align-items-center"
                            onclick="fillDemoLogin('user@marketplace.test', 'password123')">
                        <span><strong>User:</strong> user@marketplace.test</span>
                        <span class="badge bg-secondary">Isi Form</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemoLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
