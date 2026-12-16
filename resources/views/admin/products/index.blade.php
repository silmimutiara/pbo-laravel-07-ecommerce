@extends('layouts.admin')

@section('title', 'Kelola Produk — ' . config('app.name'))
@section('page_title', 'Manajemen Produk')
@section('page_subtitle', 'Kelola produk fisik dan digital menggunakan Smart Product Type System')

@section('content')
<div class="mp-card p-4">
    <!-- Toolbar Pencarian, Filter, dan Tambah -->
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-end mb-4">
        <div class="col-md-4 col-lg-3">
            <label class="form-label small fw-semibold mb-1">Cari Produk</label>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Nama, SKU, atau toko...">
        </div>
        <div class="col-md-3 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Tipe Produk</label>
            <select name="product_type" class="form-select form-select-sm">
                <option value="">Semua Tipe</option>
                <option value="physical" {{ ($filters['product_type'] ?? '') === 'physical' ? 'selected' : '' }}>Produk Fisik</option>
                <option value="digital" {{ ($filters['product_type'] ?? '') === 'digital' ? 'selected' : '' }}>Produk Digital</option>
            </select>
        </div>
        <div class="col-md-3 col-lg-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="1" {{ ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-lg-3 d-flex justify-content-lg-end gap-2">
            <button type="submit" class="btn btn-light border btn-sm px-3"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-light border btn-sm px-2" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-mp-primary btn-sm px-3">
                <i class="bi bi-plus-circle me-1"></i>Tambah Produk
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Tipe (PBO)</th>
                    <th>Harga</th>
                    <th>Stok / File</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($product->image && file_exists(public_path($product->image)))
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="rounded-3 border" style="width: 46px; height: 46px; object-fit: cover;">
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center {{ $product->isDigital() ? 'mp-thumb-digital' : 'mp-thumb-physical' }}" style="width: 46px; height: 46px;">
                                        <i class="bi {{ $product->isDigital() ? 'bi-cloud-arrow-down' : 'bi-box-seam' }}"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $product->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">SKU: {{ $product->sku }} &bull; Terjual: {{ $product->sold_count }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name ?? '-' }}</td>
                        <td>
                            @if ($product->isDigital())
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-lightning-charge-fill me-1"></i>Digital
                                </span>
                            @else
                                <span class="badge bg-info bg-opacity-10 text-info">
                                    <i class="bi bi-truck me-1"></i>Fisik ({{ $product->weight_grams }}g)
                                </span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ \App\Helpers\CurrencyHelper::formatRupiah($product->price) }}</td>
                        <td>
                            @if ($product->isDigital())
                                <span class="text-muted" title="{{ $product->digital_file_name }}">
                                    <i class="bi bi-file-earmark-check text-success me-1"></i>{{ \Illuminate\Support\Str::limit($product->digital_file_name ?: 'Tersedia', 18) }}
                                </span>
                            @else
                                <span class="badge {{ $product->stock > 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                    {{ $product->stock }} unit
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if ($product->is_recommended)
                                <span class="badge bg-warning text-dark">Unggulan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-light border" title="Detail">
                                    <i class="bi bi-eye text-dark"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')">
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
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada produk yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
