@extends('layouts.admin')

@section('title', 'Edit Produk — ' . config('app.name'))
@section('page_title', 'Edit Produk')
@section('page_subtitle', 'Perbarui data produk {{ $product->name }}')

@section('content')
<div class="mp-card p-4">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.products._form', ['product' => $product])

        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
            <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
            <button type="submit" class="btn btn-mp-primary px-4">
                <i class="bi bi-save me-1"></i>Perbarui Produk
            </button>
        </div>
    </form>
</div>
@endsection
