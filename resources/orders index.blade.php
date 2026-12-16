
@extends('layouts.app')

@section('content')
<style>
    .orders-page {
        max-width: 1100px;
        margin: 35px auto;
        padding: 20px;
    }

    .orders-title {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .order-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
    }

    .order-header, .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .order-number {
        font-weight: 700;
        color: #e85d8e;
    }

    .order-status {
        background: #fff0f5;
        color: #d94d7c;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
    }

    .order-muted {
        color: #777;
        font-size: 14px;
    }

    .order-total {
        font-weight: 700;
        font-size: 17px;
    }

    .order-detail-btn {
        display: inline-block;
        background: #e85d8e;
        color: white;
        padding: 10px 16px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
    }

    .notification-card {
        background: #fff7fa;
        border: 1px solid #f8dce7;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 12px;
    }
</style>

<div class="orders-page">
    <h1 class="orders-title">Pesanan Saya</h1>

    @if(session('success'))
        <div class="order-card" style="color:green;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="order-card" style="color:#d33;">
            {{ session('error') }}
        </div>
    @endif

    <div class="order-card">
        <h3 style="font-weight:700;margin-bottom:15px;">Notifikasi Pesanan</h3>

        @forelse($notifications as $notification)
            <div class="notification-card">
                <p>{{ $notification->message }}</p>

                <small class="order-muted">
                    {{ $notification->created_at->format('d M Y H:i') }}
                </small>

                @if($notification->order)
                    <p style="margin-top:8px;">
                        <a href="{{ route('orders.show', $notification->order) }}">
                            Lihat pesanan
                        </a>
                    </p>
                @endif

                @if(!$notification->is_read)
                    <form action="{{ route('orders.notifications.read', $notification) }}"
                          method="POST" style="margin-top:8px;">
                        @csrf
                        <button type="submit">Tandai sudah dibaca</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="order-muted">Belum ada notifikasi.</p>
        @endforelse

        @if($notifications->contains(fn($notification) => !$notification->is_read))
            <form action="{{ route('orders.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit">Tandai semua sudah dibaca</button>
            </form>
        @endif
    </div>

    <h3 style="font-weight:700;margin:25px 0 15px;">Riwayat Transaksi</h3>

    @forelse($orders as $order)
        <div class="order-card">
            <div class="order-header">
                <div>
                    <p class="order-number">{{ $order->order_number }}</p>
                    <p class="order-muted">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <span class="order-status">
                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>

            <hr style="margin:15px 0;">

            <p>{{ $order->items->count() }} jenis produk</p>

            <div class="order-footer" style="margin-top:15px;">
                <div>
                    <p class="order-muted">Total pesanan</p>
                    <p class="order-total">
                        Rp {{ number_format((float)$order->total_amount, 0, ',', '.') }}
                    </p>
                </div>

                <a href="{{ route('orders.show', $order) }}"
                   class="order-detail-btn">
                    Lihat Detail
                </a>
            </div>
        </div>
    @empty
        <div class="order-card" style="text-align:center;padding:40px;">
            <h3>Belum Ada Pesanan</h3>
            <p class="order-muted" style="margin:10px 0 20px;">
                Kamu belum melakukan transaksi.
            </p>

            <a href="{{ route('products.index') }}" class="order-detail-btn">
                Mulai Belanja
            </a>
        </div>
    @endforelse

    <div style="margin-top:20px;">
        {{ $orders->links() }}
    </div>
</div>
@endsection
