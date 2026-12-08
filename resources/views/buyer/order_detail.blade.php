@extends('layouts.panel')

@section('title', 'Detail Pesanan #' . $order->order_number)
@section('page_title', 'Detail Pesanan #' . $order->order_number)

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Pesanan #{{ $order->order_number }}</h3>
            <div class="text-muted small">Tanggal: {{ $order->created_at->format('d M Y, H:i') }}</div>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Pesanan Saya</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Timeline Status -->
    @php
        $steps = [
            'pending' => 'Menunggu Bayar',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
        ];
        $statusOrder = ['pending', 'paid', 'processing', 'shipped', 'delivered', 'completed'];
        $currentIdx = array_search($order->status, $statusOrder);
    @endphp
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Status Pesanan</h6>
            @if(in_array($order->status, ['cancelled', 'refunded']))
                <span class="badge bg-danger fs-6 text-uppercase">{{ $order->status === 'cancelled' ? 'Dibatalkan' : 'Dikembalikan' }}</span>
            @else
                <div class="d-flex justify-content-between text-center">
                    @foreach($steps as $key => $label)
                        @php
                            $stepIdx = array_search($key, $statusOrder);
                            $active = $currentIdx !== false && $currentIdx >= $stepIdx;
                        @endphp
                        <div class="flex-fill">
                            <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center {{ $active ? 'bg-success text-white' : 'bg-light text-muted' }}" style="width:32px;height:32px;">
                                <i class="bi {{ $active ? 'bi-check' : 'bi-dot' }}"></i>
                            </div>
                            <div class="small {{ $active ? 'fw-bold text-dark' : 'text-muted' }}">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Alamat Tujuan</h6>
                    <p class="mb-1 fw-semibold">{{ $order->address->recipient_name ?? '-' }} ({{ $order->address->phone ?? '-' }})</p>
                    <p class="mb-0 small text-muted">{{ $order->address->full_address ?? '-' }}, {{ $order->address->city ?? '' }}, {{ $order->address->province ?? '' }} {{ $order->address->postal_code ?? '' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Pengiriman</h6>
                    <p class="mb-1"><strong>Kurir:</strong> {{ $order->shipment->courier ?? '-' }} {{ $order->shipment->service ?? '' }}</p>
                    <p class="mb-0"><strong>No. Resi:</strong> {{ $order->shipment->tracking_number ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Pembayaran</h6>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge bg-secondary text-uppercase">{{ $order->payment->status ?? '-' }}</span></p>
                    <p class="mb-1"><strong>Metode:</strong> {{ $order->payment->method ? strtoupper(str_replace('_', ' ', $order->payment->method)) : 'Midtrans' }}</p>
                    <p class="mb-0"><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Item dikelompokkan per toko -->
    @php
        $groupedItems = $order->items->groupBy('shop_id');
        $shippingsByShop = $order->shopShippings->keyBy('shop_id');
    @endphp
    @foreach($groupedItems as $shopId => $items)
        @php
            $shop = $items->first()->shop;
            $shopShipping = $shippingsByShop->get($shopId);
        @endphp
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-shop me-1"></i> {{ $shop->name ?? 'Toko' }}</span>
                @if($shopShipping)
                    <span class="small text-muted">
                        Ongkir: Rp {{ number_format($shopShipping->shipping_cost, 0, ',', '.') }}
                        @if($shopShipping->estimated_days) • Estimasi tiba {{ $shopShipping->estimated_days }} @endif
                    </span>
                @endif
            </div>
            <div class="card-body">
                @foreach($items as $item)
                    <div class="d-flex justify-content-between align-items-start border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $item->product->name ?? 'Produk' }}</div>
                            <div class="small text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    </div>

                    @if($order->status === 'completed')
                        <div class="mt-2 mb-3">
                            @if($item->review)
                                <div class="p-2 bg-light rounded small">
                                    <strong>Ulasan Anda:</strong> {{ $item->review->comment }}
                                </div>
                            @else
                                <form action="{{ route('reviews.store', $item) }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center">
                                    @csrf
                                    <div class="col-md-7">
                                        <input type="text" name="comment" class="form-control form-control-sm" placeholder="Tulis ulasan untuk produk ini..." required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">Beri Ulasan</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach

    <!-- Tombol Aksi -->
    <div class="d-flex gap-2 justify-content-end mt-3">
        @if($order->status === 'pending')
            <a href="{{ route('orders.payment', $order) }}" class="btn btn-primary">Bayar Sekarang</a>
            <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger">Batalkan Pesanan</button>
            </form>
        @endif

        @if(in_array($order->status, ['shipped', 'delivered']))
            <form action="{{ route('orders.confirm', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Konfirmasi Diterima</button>
            </form>
        @endif
    </div>
</div>
@endsection
