@extends('layouts.admin')

@section('title', 'Tambah Produk — ' . config('app.name'))
@section('page_title', 'Tambah Produk Baru')
@section('page_subtitle', 'Tambahkan produk fisik atau digital ke dalam marketplace')

@section('content')
<div class="mp-card p-4">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.products._form')

        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
            <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
            <button type="submit" class="btn btn-mp-primary px-4">
                <i class="bi bi-save me-1"></i>Simpan Produk
            </button>
        </div>
    </form>
</div>
@endsection
