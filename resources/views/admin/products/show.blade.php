@extends('layouts.admin')

@section('title', 'Detail Produk — ' . $product->name)
@section('page_title', 'Detail Produk (Admin)')
@section('page_subtitle', 'Inspeksi data Eloquent dan perilaku Smart Product Type System (PBO)')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="mp-card overflow-hidden">
            <div class="mp-product-thumb {{ $product->isDigital() ? 'mp-thumb-digital' : 'mp-thumb-physical' }}" style="height: 280px;">
                @if ($product->image && file_exists(public_path($product->image)))
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="bi {{ $product->isDigital() ? 'bi-cloud-arrow-down-fill' : 'bi-box-seam-fill' }} display-1 opacity-75"></i>
                @endif
            </div>
            <div class="p-4">
                <div class="fw-bold fs-5 mb-1">{{ $product->name }}</div>
                <div class="text-muted small mb-3">SKU: {{ $product->sku }} &bull; {{ $product->category?->name }}</div>
                <div class="fs-4 fw-bold mb-3" style="color: var(--mp-primary);">
                    {{ $domainProduct->getFormattedPrice() }}
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-mp-primary btn-sm flex-grow-1">
                        <i class="bi bi-pencil-square me-1"></i>Edit Produk
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border btn-sm">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="mp-card p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-cpu me-2 text-primary"></i>Informasi Objek Domain PBO</h6>
            <div class="table-responsive">
                <table class="table table-sm small mb-0">
                    <tr>
                        <th class="text-muted" style="width: 220px;">Class Domain Aktif</th>
                        <td><code>{{ get_class($domainProduct) }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Label Layanan</th>
                        <td class="fw-semibold">{{ $fulfillmentLabel }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Memerlukan Pengiriman?</th>
                        <td>{{ $domainProduct->requiresShipping() ? 'Ya (Produk Fisik)' : 'Tidak (Produk Digital)' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Estimasi Ongkir (1 Unit)</th>
                        <td class="fw-semibold">{{ \App\Helpers\CurrencyHelper::formatRupiah($estimatedShipping) }}</td>
                    </tr>
                    @if ($product->isDigital())
                        <tr>
                            <th class="text-muted">File Digital</th>
                            <td>{{ $product->digital_file_name }} (<code>{{ $product->digital_file_path }}</code>)</td>
                        </tr>
                    @else
                        <tr>
                            <th class="text-muted">Stok &amp; Berat</th>
                            <td>{{ $product->stock }} unit &bull; {{ $product->weight_grams }} gram</td>
                        </tr>
                    @endif
                    <tr>
                        <th class="text-muted">Penjual</th>
                        <td>{{ $product->seller_name }} ({{ $product->seller_city }})</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Terjual</th>
                        <td>{{ $product->sold_count }} unit</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="mp-card p-4">
            <h6 class="fw-bold mb-2">Deskripsi Produk</h6>
            <p class="text-muted small mb-0">{{ $product->description }}</p>
        </div>
    </div>
</div>
@endsection
