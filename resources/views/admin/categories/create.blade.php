@extends('layouts.admin')

@section('title', 'Tambah Kategori — ' . config('app.name'))
@section('page_title', 'Tambah Kategori Baru')
@section('page_subtitle', 'Buat kategori produk baru untuk katalog marketplace')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mp-card p-4">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Aksesoris Gaming" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="icon" class="form-label fw-semibold small">Ikon Bootstrap <span class="text-muted fw-normal">(Opsional, contoh: bi-laptop, bi-book, bi-bag)</span></label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', 'bi-tag') }}"
                           class="form-control @error('icon') is-invalid @enderror">
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="is_active">Kategori Aktif (Tampil di Storefront)</label>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
                    <button type="submit" class="btn btn-mp-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
