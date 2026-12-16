@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Profil Saya — ' . config('app.name'))
@section('page_title', 'Profil & Keamanan Akun')
@section('page_subtitle', 'Kelola informasi profil dan perbarui password akun Anda')

@section('content')
<div class="row g-4">
    <!-- Ringkasan Profil -->
    <div class="col-lg-4">
        <div class="mp-card p-4 text-center">
            @if ($user->avatar)
                <img src="{{ asset($user->avatar) }}" alt="Foto Profil" class="mp-avatar-lg mx-auto mb-3">
            @else
                <div class="mp-avatar-placeholder mx-auto mb-3" style="width: 88px; height: 88px; font-size: 2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif

            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-2">{{ $user->email }}</p>
            <span class="badge rounded-pill mp-gradient-bg px-3 py-2 mb-3">
                {{ $user->isAdmin() ? 'Administrator' : 'Pembeli / User' }}
            </span>

            <hr class="my-3">

            <div class="text-start small">
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Nomor HP</span>
                    <span class="fw-semibold">{{ $user->phone ?: '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Terdaftar Sejak</span>
                    <span class="fw-semibold">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Alamat Tersimpan</span>
                    <span class="fw-semibold">{{ $user->addresses->count() }} alamat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Edit Profil & Ganti Password -->
    <div class="col-lg-8 d-flex flex-column gap-4">
        <div class="mp-card p-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Edit Profil</h5>
            <p class="text-muted small mb-4">Perbarui nama, email, nomor HP, atau foto profil Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold small">Nomor HP / WhatsApp</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="avatar" class="form-label fw-semibold small">Foto Profil <span class="text-muted fw-normal">(JPG/PNG/WEBP, maks 2MB)</span></label>
                        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('avatar') is-invalid @enderror">
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-mp-primary px-4 py-2">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        <div class="mp-card p-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-shield-lock me-2 text-primary"></i>Ganti Password</h5>
            <p class="text-muted small mb-4">Demi keamanan, masukkan password lama Anda sebelum membuat password baru.</p>

            @if (session('password_success'))
                <div class="alert alert-success rounded-3 border-0 shadow-sm mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('password_success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label for="current_password" class="form-label fw-semibold small">Password Lama</label>
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold small">Password Baru <span class="text-muted fw-normal">(Min. 8 karakter)</span></label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" required>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-mp-outline px-4 py-2">
                        <i class="bi bi-key me-1"></i>Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
