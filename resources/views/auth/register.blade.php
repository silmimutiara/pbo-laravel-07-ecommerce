@extends('layouts.app')

@section('title', 'Daftar Akun — ' . config('app.name'))

@section('content')
<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-8 col-lg-5">
        <div class="mp-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="mp-brand-badge mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
                <p class="text-muted small mb-0">Daftar sebagai pembeli untuk mulai berbelanja produk fisik & digital.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Silmi Mutiara Nabila" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="0812xxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password <span class="text-muted fw-normal">(Min. 8 karakter)</span></label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-mp-primary w-100 py-2.5 mb-3">
                    <i class="bi bi-check2-circle me-1"></i>Daftar Sekarang
                </button>
            </form>

            <div class="text-center small text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--mp-primary);">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
