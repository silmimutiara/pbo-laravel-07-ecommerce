@extends('layouts.admin')

@section('title', 'Edit Kategori — ' . config('app.name'))
@section('page_title', 'Edit Kategori')
@section('page_subtitle', 'Perbarui informasi kategori {{ $category->name }}')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mp-card p-4">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="icon" class="form-label fw-semibold small">Ikon Bootstrap</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}"
                           class="form-control @error('icon') is-invalid @enderror">
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold small">Deskripsi</label>
                    <textarea id="description" name="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="is_active">Kategori Aktif</label>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
                    <button type="submit" class="btn btn-mp-primary px-4">
                        <i class="bi bi-save me-1"></i>Perbarui Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
