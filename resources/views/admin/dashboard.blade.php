@extends('layouts.panel')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Buyer</div>
                <div class="fs-4 fw-bold">{{ number_format($stats['total_buyers']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Seller</div>
                <div class="fs-4 fw-bold">{{ number_format($stats['total_sellers']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Toko</div>
                <div class="fs-4 fw-bold">{{ number_format($stats['total_shops']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <div class="fs-4 fw-bold">{{ number_format($stats['total_products']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Order</div>
                <div class="fs-4 fw-bold">{{ number_format($stats['total_orders']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg, #8C2438, #B8324A);">
            <div class="card-body">
                <div class="small opacity-75">Total Omzet</div>
                <div class="fs-5 fw-bold">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Penjualan 30 Hari Terakhir</div>
            <div class="card-body">
                @if(array_sum($chartData) > 0)
                    <canvas id="salesChart" height="110"></canvas>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-bar-chart fs-1 d-block mb-2 opacity-50"></i>
                        <div class="small">Belum ada data penjualan dalam 30 hari terakhir.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Order per Status</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach(['pending', 'paid', 'processing', 'shipped', 'delivered', 'completed', 'cancelled', 'refunded'] as $status)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span>{{ \App\Models\Order::statusLabel($status) }}</span>
                            <span class="badge {{ \App\Models\Order::statusBadgeClass($status) }} rounded-pill">{{ (int) ($ordersByStatus[$status] ?? 0) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">5 Order Terbaru</span>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Buyer</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->buyer->name ?? '-' }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td><span class="badge {{ \App\Models\Order::statusBadgeClass($order->status) }}">{{ \App\Models\Order::statusLabel($order->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">5 Toko Terbaru</span>
                <a href="{{ route('admin.shops.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Toko</th>
                            <th>Pemilik</th>
                            <th>Produk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentShops as $shop)
                            <tr>
                                <td><a href="{{ route('admin.shops.show', $shop) }}">{{ $shop->name }}</a></td>
                                <td>{{ $shop->user->name ?? '-' }}</td>
                                <td>{{ $shop->products_count }}</td>
                                <td>
                                    <span class="badge {{ $shop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $shop->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada toko.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Omzet (Rp)',
                    data: @json($chartData),
                    borderColor: '#8C2438',
                    backgroundColor: 'rgba(140, 36, 56, 0.12)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1 } } }
            }
        });
    }
</script>
@endpush
