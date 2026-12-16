@extends('layouts.admin')

@section('title', 'Dashboard Admin — ' . config('app.name'))
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Statistik marketplace dan grafik penjualan real-time dari database')

@section('content')
<!-- Kartu Statistik Utama -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Total Pengguna</span>
                <span class="mp-stat-icon mp-gradient-soft text-primary"><i class="bi bi-people-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-1">{{ $totalUsers }}</h3>
            <small class="text-muted">Akun pembeli terdaftar</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Total Produk</span>
                <span class="mp-stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-box-seam-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-1">{{ $totalProducts }}</h3>
            <small class="text-muted">{{ $physicalProducts }} Fisik &bull; {{ $digitalProducts }} Digital</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="mp-card mp-card-hover p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Kategori &amp; Pesanan</span>
                <span class="mp-stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-tags-fill"></i></span>
            </div>
            <h3 class="fw-bold mb-1">{{ $totalCategories }} / {{ $totalOrders }}</h3>
            <small class="text-muted">{{ $totalTransactions }} transaksi pembayaran</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="mp-card mp-card-hover p-3 h-100 mp-gradient-bg text-white border-0">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-medium opacity-75">Total Pendapatan (Paid)</span>
                <span class="mp-stat-icon bg-white bg-opacity-25 text-white"><i class="bi bi-cash-stack"></i></span>
            </div>
            <h3 class="fw-bold mb-1">{{ $formattedRevenue }}</h3>
            <small class="opacity-75">Dari pembayaran terkonfirmasi</small>
        </div>
    </div>
</div>

<!-- Status Pesanan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="mp-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Menunggu Pembayaran</div>
                <div class="fs-4 fw-bold text-warning">{{ $pendingOrders }}</div>
            </div>
            <i class="bi bi-hourglass-split fs-2 text-warning opacity-75"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mp-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Sedang Diproses / Dikirim</div>
                <div class="fs-4 fw-bold text-primary">{{ $processingOrders }}</div>
            </div>
            <i class="bi bi-truck fs-2 text-primary opacity-75"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mp-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Pesanan Selesai</div>
                <div class="fs-4 fw-bold text-success">{{ $completedOrders }}</div>
            </div>
            <i class="bi bi-patch-check-fill fs-2 text-success opacity-75"></i>
        </div>
    </div>
</div>

<!-- Grafik Penjualan & Aksi Cepat -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="mp-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Grafik Penjualan (14 Hari Terakhir)</h5>
                    <small class="text-muted">Pendapatan harian berdasarkan transaksi berstatus Paid</small>
                </div>
            </div>
            <div style="height: 280px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mp-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h5 class="fw-bold mb-1">Aksi Cepat Admin</h5>
                <p class="text-muted small mb-4">Kelola data utama marketplace dengan cepat.</p>

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-mp-primary py-2.5">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Produk Baru
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-mp-outline py-2">
                        <i class="bi bi-box-seam me-1"></i>Kelola Semua Produk
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-light border py-2 fw-semibold">
                        <i class="bi bi-tag me-1 text-primary"></i>Tambah Kategori Baru
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light border py-2 fw-semibold">
                        <i class="bi bi-tags me-1 text-primary"></i>Kelola Daftar Kategori
                    </a>
                </div>
            </div>

            <div class="mp-gradient-soft rounded-4 p-3 mt-4 small">
                <div class="fw-semibold text-primary mb-1"><i class="bi bi-cpu me-1"></i>Smart Product Type System</div>
                <div class="text-muted">Produk Fisik dan Digital dikelola secara terpadu melalui pewarisan class PBO.</div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Transaksi Terbaru -->
<div class="mp-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0">Daftar Transaksi Terbaru</h5>
            <small class="text-muted">Data langsung dari tabel <code>orders</code> dan <code>payments</code></small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Metode Bayar</th>
                    <th>Status Pembayaran</th>
                    <th>Status Pesanan</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($recentTransactions as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->user?->name ?? '-' }}</td>
                        <td class="fw-semibold">{{ \App\Helpers\CurrencyHelper::formatRupiah($order->total_amount) }}</td>
                        <td>{{ strtoupper(str_replace('_', ' ', $order->payment?->method ?? '-')) }}</td>
                        <td>
                            <span class="badge {{ $order->payment?->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($order->payment?->status ?? 'pending') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const labels = @json($chartLabels);
        const values = @json($chartValues);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: values,
                    borderColor: '#6d28d9',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    borderWidth: 3,
                    pointBackgroundColor: '#2563eb',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => 'Rp ' + Number(context.raw).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
