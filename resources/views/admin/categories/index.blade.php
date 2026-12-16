@extends('layouts.admin')

@section('title', 'Kelola Kategori — ' . config('app.name'))
@section('page_title', 'Manajemen Kategori')
@section('page_subtitle', 'Tambah, perbarui, dan kelola kategori produk marketplace')

@section('content')
<div class="mp-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px;">
            <input type="search" name="q" value="{{ $keyword }}" class="form-control form-control-sm" placeholder="Cari nama atau deskripsi kategori...">
            <button type="submit" class="btn btn-light border btn-sm px-3"><i class="bi bi-search"></i></button>
        </form>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-mp-primary btn-sm px-3 py-2">
            <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Ikon</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Produk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <span class="mp-category-icon mb-0" style="width: 38px; height: 38px; font-size: 1rem;">
                                <i class="bi {{ $category->icon ?: 'bi-tag' }}"></i>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $category->name }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ \Illuminate\Support\Str::limit($category->description, 60) ?: '-' }}</div>
                        </td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $category->products_count }} produk</span>
                        </td>
                        <td>
                            <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border" title="Hapus">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada kategori ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $categories->links() }}
    </div>
</div>
@endsection
