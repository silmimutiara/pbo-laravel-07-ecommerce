
@extends('layouts.admin')

@section('content')
<style>
    .order-detail {
        max-width: 1100px;
        margin: 25px auto;
        padding: 20px;
    }

    .order-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .order-heading h1 {
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .order-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .order-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .order-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 13px;
    }

    .order-muted {
        color: #777;
        font-size: 14px;
    }

    .order-badge {
        display: inline-block;
        background: #fff0f5;
        color: #d94d7c;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 13px;
    }

    .order-product {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .order-total {
        color: #e85d8e;
        font-size: 21px;
        font-weight: 700;
    }

    .order-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 7px;
        margin: 7px 0 15px;
        background: #fff;
    }

    .order-button {
        display: inline-block;
        padding: 10px 17px;
        border: none;
        border-radius: 7px;
        background: #e85d8e;
        color: white;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .order-button:hover {
        background: #d94d7c;
        color: white;
    }

    .order-button.secondary {
        background: #555;
    }

    .order-alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .order-alert.success {
        background: #e8f8ee;
        color: #217a42;
    }

    .order-alert.error {
        background: #fff0f0;
        color: #c62828;
    }

    .order-form {
        max-width: 600px;
    }

    @media(max-width: 600px) {
        .order-detail {
            padding: 12px;
        }

        .order-card {
            padding: 16px;
        }

        .order-heading h1 {
            font-size: 22px;
        }
    }
</style>

<div class="order-detail">

    <div class="order-heading">
        <div>
            <h1>Detail Pesanan</h1>
            <p class="order-muted">Informasi lengkap pesanan pelanggan.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="order-button secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="order-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="order-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="order-alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI PESANAN --}}
    <div class="order-card">
        <h3>Informasi Pesanan</h3>

        <div class="order-row">
            <span>Nomor Pesanan</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        <div class="order-row">
            <span>Tanggal Pesanan</span>
            <strong>{{ $order->created_at->format('d M Y, H:i') }}</strong>
        </div>

        <div class="order-row">
            <span>Status Pesanan</span>
            <span class="order-badge">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </div>

        <div class="order-row">
            <span>Status Pengiriman</span>
            <strong>
                {{ ucfirst(str_replace('_', ' ', $order->shipping_status ?? '-')) }}
            </strong>
        </div>

        <div class="order-row">
            <span>Nomor Resi</span>
            <strong>{{ $order->tracking_number ?: '-' }}</strong>
        </div>
    </div>

    {{-- INFORMASI PELANGGAN --}}
    <div class="order-card">
        <h3>Informasi Pelanggan</h3>

        <div class="order-row">
            <span>Nama</span>
            <strong>{{ $order->user->name ?? '-' }}</strong>
        </div>

        <div class="order-row">
            <span>Email</span>
            <strong>{{ $order->user->email ?? '-' }}</strong>
        </div>
    </div>

    {{-- INFORMASI PENGIRIMAN --}}
    @if($order->has_physical_items)
        <div class="order-card">
            <h3>Informasi Pengiriman</h3>

            <p><strong>{{ $order->shipping_recipient_name }}</strong></p>
            <p>{{ $order->shipping_phone }}</p>
            <p>{{ $order->shipping_address_text }}</p>
        </div>
    @endif

    {{-- DAFTAR PRODUK --}}
    <div class="order-card">
        <h3>Produk yang Dibeli</h3>

        @forelse($order->items as $item)
            <div class="order-product">
                <div class="order-row">
                    <div>
                        <strong>
                            {{ $item->product_name ?? $item->product?->name ?? 'Produk' }}
                        </strong>

                        <p class="order-muted">
                            Jenis:
                            {{ ucfirst($item->product_type ?? 'produk') }}
                            <br>
                            Jumlah: {{ $item->quantity }}
                        </p>
                    </div>

                    <strong>
                        Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        @empty
            <p class="order-muted">Belum ada produk dalam pesanan ini.</p>
        @endforelse
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="order-card">
        <h3>Ringkasan Pembayaran</h3>

        <div class="order-row">
            <span>Subtotal Produk</span>
            <strong>
                Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}
            </strong>
        </div>

        <div class="order-row">
            <span>Biaya Pengiriman</span>
            <strong>
                Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}
            </strong>
        </div>

        <hr>

        <div class="order-row order-total">
            <span>Total Pembayaran</span>
            <span>
                Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}
            </span>
        </div>

        <hr>

        <h3>Informasi Pembayaran</h3>

        @if($order->payment)
            <div class="order-row">
                <span>Metode Pembayaran</span>
                <strong>
                    {{ ucfirst(str_replace('_', ' ', $order->payment->payment_method)) }}
                </strong>
            </div>

            <div class="order-row">
                <span>Status Pembayaran</span>
                <span class="order-badge">
                    {{ ucfirst($order->payment->status) }}
                </span>
            </div>
        @else
            <p class="order-muted">
                Informasi pembayaran belum tersedia.
            </p>
        @endif
    </div>

    {{-- UBAH STATUS PESANAN --}}
    <div class="order-card">
        <h3>Perbarui Status Pesanan</h3>

        <form action="{{ route('admin.orders.updateStatus', $order) }}"
              method="POST"
              class="order-form">
            @csrf
            @method('PATCH')

            <label>Status Pesanan</label>

            <select name="status" class="order-input" required>
                <option value="pending_payment"
                    {{ $order->status === 'pending_payment' ? 'selected' : '' }}>
                    Menunggu Pembayaran
                </option>

                <option value="processing"
                    {{ $order->status === 'processing' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="shipped"
                    {{ $order->status === 'shipped' ? 'selected' : '' }}>
                    Dikirim
                </option>

                <option value="completed"
                    {{ $order->status === 'completed' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="cancelled"
                    {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                    Dibatalkan
                </option>
            </select>

            <label>Status Pengiriman</label>

            <select name="shipping_status" class="order-input">
                <option value="">Tidak mengubah status pengiriman</option>

                <option value="not_required"
                    {{ $order->shipping_status === 'not_required' ? 'selected' : '' }}>
                    Tidak Diperlukan
                </option>

                <option value="pending"
                    {{ $order->shipping_status === 'pending' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="packed"
                    {{ $order->shipping_status === 'packed' ? 'selected' : '' }}>
                    Dikemas
                </option>

                <option value="shipped"
                    {{ $order->shipping_status === 'shipped' ? 'selected' : '' }}>
                    Dikirim
                </option>

                <option value="delivered"
                    {{ $order->shipping_status === 'delivered' ? 'selected' : '' }}>
                    Telah Diterima
                </option>
            </select>

            <label>Nomor Resi Pengiriman</label>

            <input type="text"
                   name="tracking_number"
                   class="order-input"
                   maxlength="80"
                   value="{{ old('tracking_number', $order->tracking_number) }}"
                   placeholder="Masukkan nomor resi">

            <button type="submit" class="order-button">
                Simpan Status Pesanan
            </button>
        </form>
    </div>

    {{-- UBAH STATUS PEMBAYARAN --}}
    @if($order->payment)
        <div class="order-card">
            <h3>Perbarui Status Pembayaran</h3>

            <form action="{{ route('admin.orders.updatePayment', $order) }}"
                  method="POST"
                  class="order-form">
                @csrf
                @method('PATCH')

                <label>Status Pembayaran</label>

                <select name="payment_status" class="order-input" required>
                    <option value="pending"
                        {{ $order->payment->status === 'pending' ? 'selected' : '' }}>
                        Menunggu Pembayaran
                    </option>

                    <option value="paid"
                        {{ $order->payment->status === 'paid' ? 'selected' : '' }}>
                        Berhasil
                    </option>

                    <option value="failed"
                        {{ $order->payment->status === 'failed' ? 'selected' : '' }}>
                        Gagal
                    </option>

                    <option value="refunded"
                        {{ $order->payment->status === 'refunded' ? 'selected' : '' }}>
                        Dikembalikan
                    </option>
                </select>

                <label>Catatan Pembayaran</label>

                <input type="text"
                       name="simulation_note"
                       class="order-input"
                       maxlength="255"
                       placeholder="Catatan jika diperlukan">

                <button type="submit" class="order-button">
                    Simpan Status Pembayaran
                </button>
            </form>
        </div>
    @endif

</div>
@endsection
