@extends('layouts.app')

@section('title', 'Dashboard Saya — ' . config('app.name'))

@section('content')
<div class="mp-gradient-bg text-white rounded-4 p-4 p-md-5 mb-4 shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">
                <i class="bi bi-person-badge me-1"></i>Akun Pembeli
            </span>
            <h2 class="fw-bold mb-1">Halo, {{ $user->name }}!</h2>
            <p class="mb-0 opacity-75">Pantau aktivitas pesanan, notifikasi status pengiriman, dan profil akun Anda di sini.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('profile.edit') }}" class="btn btn-light fw-semibold rounded-3 px-3 py-2">
                <i class="bi bi-person-gear me-1"></i>Edit Profil
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-light fw-semibold rounded-3 px-3 py-2">
                <i class="bi bi-shop me-1"></i>Ke Beranda
            </a>
        </div>
    </div>
</div>

<!-- Ringkasan Statistik User -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-medium">Total Pesanan</span>
                <span class="mp-stat-icon mp-gradient-soft text-primary"><i class="bi bi-bag-check"></i></span>
            </div>
            <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-medium">Sedang Diproses</span>
                <span class="mp-stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-box-seam"></i></span>
            </div>
            <h3 class="fw-bold mb-0">{{ $processingOrders }}</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-medium">Pesanan Selesai</span>
                <span class="mp-stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></span>
            </div>
            <h3 class="fw-bold mb-0">{{ $completedOrders }}</h3>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-medium">Total Belanja</span>
                <span class="mp-stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-wallet2"></i></span>
            </div>
            <h4 class="fw-bold mb-0">{{ $formattedTotalSpent }}</h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Riwayat Pesanan Terbaru -->
    <div class="col-lg-8">
        <div class="mp-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Pesanan Terbaru Anda</h5>
                <span class="badge bg-light text-dark border">{{ $pendingOrders }} menunggu bayar</span>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bag-x fs-1 d-block mb-2 opacity-50"></i>
                    Belum ada transaksi pesanan.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-muted">
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tipe Produk</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->order_number }}</td>
                                    <td>
                                        @if ($order->has_physical_items)
                                            <span class="badge bg-primary bg-opacity-10 text-primary">Fisik</span>
                                        @endif
                                        @if ($order->has_digital_items)
                                            <span class="badge bg-info bg-opacity-10 text-info">Digital</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ \App\Helpers\CurrencyHelper::formatRupiah($order->total_amount) }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'pending_payment' ? 'bg-warning text-dark' : 'bg-primary') }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Notifikasi Status Pesanan & Info Akun -->
    <div class="col-lg-4 d-flex flex-column gap-4">
        <div class="mp-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-bell me-2 text-primary"></i>Notifikasi Pesanan</h6>
            @forelse ($notifications as $notif)
                <div class="border-bottom pb-2 mb-2 last:border-0">
                    <div class="fw-semibold small">{{ $notif->title }}</div>
                    <div class="text-muted" style="font-size: 0.8rem;">{{ $notif->message }}</div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada notifikasi pesanan.</p>
            @endforelse
        </div>

        <div class="mp-card p-4 mp-gradient-soft">
            <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2 text-primary"></i>Info Ringkas Akun</h6>
            <div class="small text-muted d-flex justify-content-between mb-1">
                <span>Item di Keranjang:</span>
                <strong class="text-dark">{{ $cartItemsCount }} item</strong>
            </div>
            <div class="small text-muted d-flex justify-content-between">
                <span>Alamat Pengiriman:</span>
                <strong class="text-dark">{{ $addressesCount }} tersimpan</strong>
            </div>
        </div>
    </div>
</div>
@endsection
