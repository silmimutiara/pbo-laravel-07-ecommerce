@php
    $isEdit = isset($product);
    $selectedType = old('product_type', $product->product_type ?? 'physical');
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold small">Nama Produk</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="sku" class="form-label fw-semibold small">SKU Produk</label>
        <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
               class="form-control @error('sku') is-invalid @enderror" placeholder="Contoh: PHY-ELK-011" required>
        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="category_id" class="form-label fw-semibold small">Kategori</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="product_type" class="form-label fw-semibold small">Tipe Produk (Smart Product Type)</label>
        <select id="product_type" name="product_type" class="form-select @error('product_type') is-invalid @enderror" required>
            <option value="physical" {{ $selectedType === 'physical' ? 'selected' : '' }}>Physical Product (Stok &amp; Pengiriman)</option>
            <option value="digital" {{ $selectedType === 'digital' ? 'selected' : '' }}>Digital Product (File Unduhan Instan)</option>
        </select>
        @error('product_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="price" class="form-label fw-semibold small">Harga (Rp)</label>
        <input type="number" id="price" name="price" value="{{ old('price', isset($product) ? (int) $product->price : '') }}"
               min="0" step="100" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Bagian Khusus Produk Fisik -->
    <div id="physicalFields" class="col-12">
        <div class="mp-gradient-soft rounded-4 p-3 border">
            <div class="fw-bold small text-primary mb-2"><i class="bi bi-truck me-1"></i>Pengaturan Produk Fisik</div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="stock" class="form-label fw-semibold small">Stok Tersedia</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 10) }}"
                           min="0" class="form-control @error('stock') is-invalid @enderror">
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="weight_grams" class="form-label fw-semibold small">Berat (gram)</label>
                    <input type="number" id="weight_grams" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? 500) }}"
                           min="1" class="form-control @error('weight_grams') is-invalid @enderror">
                    @error('weight_grams')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="seller_city" class="form-label fw-semibold small">Kota Asal Pengiriman</label>
                    <input type="text" id="seller_city" name="seller_city" value="{{ old('seller_city', $product->seller_city ?? 'Bandar Lampung') }}"
                           class="form-control @error('seller_city') is-invalid @enderror">
                    @error('seller_city')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Khusus Produk Digital -->
    <div id="digitalFields" class="col-12">
        <div class="bg-primary bg-opacity-10 rounded-4 p-3 border border-primary border-opacity-25">
            <div class="fw-bold small text-primary mb-2"><i class="bi bi-cloud-arrow-down-fill me-1"></i>Pengaturan Produk Digital (Bebas Ongkir &amp; File Aman)</div>
            <label for="digital_file" class="form-label fw-semibold small">
                Upload File Digital <span class="text-muted fw-normal">(PDF, ZIP, TXT, DOC/DOCX, PPT/PPTX, XLSX — maks. 10MB)</span>
            </label>
            <input type="file" id="digital_file" name="digital_file"
                   class="form-control @error('digital_file') is-invalid @enderror"
                   accept=".pdf,.zip,.txt,.doc,.docx,.ppt,.pptx,.xlsx">
            @error('digital_file')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($isEdit && $product->digital_file_name)
                <small class="text-muted d-block mt-1">
                    File saat ini: <strong>{{ $product->digital_file_name }}</strong> (kosongkan jika tidak ingin mengganti).
                </small>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <label for="seller_name" class="form-label fw-semibold small">Nama Toko / Penjual</label>
        <input type="text" id="seller_name" name="seller_name" value="{{ old('seller_name', $product->seller_name ?? 'Marketplace Official Store') }}"
               class="form-control @error('seller_name') is-invalid @enderror">
        @error('seller_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label fw-semibold small">Foto Produk <span class="text-muted fw-normal">(JPG/PNG/WEBP, maks. 2MB)</span></label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('image') is-invalid @enderror">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($isEdit && $product->image)
            <small class="text-muted d-block mt-1">Gambar saat ini: <code>{{ $product->image }}</code></small>
        @endif
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold small">Deskripsi Produk</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 d-flex flex-wrap gap-4 pt-2">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                   {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label small fw-semibold" for="is_active">Produk Aktif (Ditampilkan di Storefront)</label>
        </div>

        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_recommended" name="is_recommended" value="1"
                   {{ old('is_recommended', $product->is_recommended ?? false) ? 'checked' : '' }}>
            <label class="form-check-label small fw-semibold" for="is_recommended">Tampilkan di Produk Rekomendasi</label>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleProductTypeFields() {
        const type = document.getElementById('product_type').value;
        const physicalFields = document.getElementById('physicalFields');
        const digitalFields = document.getElementById('digitalFields');

        if (type === 'digital') {
            physicalFields.classList.add('d-none');
            digitalFields.classList.remove('d-none');
        } else {
            physicalFields.classList.remove('d-none');
            digitalFields.classList.add('d-none');
        }
    }

    document.getElementById('product_type').addEventListener('change', toggleProductTypeFields);
    toggleProductTypeFields();
</script>
@endpush
