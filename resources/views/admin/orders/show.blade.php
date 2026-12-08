@extends('layouts.panel')

@section('title', 'Detail Order')
@section('page_title', 'Detail Order: ' . $order->order_number)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke Daftar Order</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Informasi Buyer & Alamat</h6>
                <p class="mb-1"><strong>Buyer:</strong> {{ $order->buyer->name ?? '-' }} ({{ $order->buyer->email ?? '-' }})</p>
                <p class="mb-1"><strong>Penerima:</strong> {{ $order->address->recipient_name ?? '-' }} ({{ $order->address->phone ?? '-' }})</p>
                <p class="mb-0 small text-muted">{{ $order->address->full_address ?? '-' }}, {{ $order->address->city ?? '' }} {{ $order->address->postal_code ?? '' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Pembayaran</h6>
                <p class="mb-1"><strong>Kode:</strong> {{ $order->payment->payment_code ?? '-' }}</p>
                <p class="mb-1"><strong>Status:</strong> <span class="badge bg-secondary text-uppercase">{{ $order->payment->status ?? '-' }}</span></p>
                <p class="mb-0"><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Pengiriman</h6>
                <p class="mb-1"><strong>Status Order:</strong> <span class="badge bg-info text-dark text-uppercase">{{ $order->status }}</span></p>
                <p class="mb-1"><strong>Kurir:</strong> {{ $order->shipment->courier ?? '-' }} {{ $order->shipment->service ?? '' }}</p>
                <p class="mb-0"><strong>Resi:</strong> {{ $order->shipment->tracking_number ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Item Pesanan</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Toko</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? '-' }}</td>
                        <td>{{ $item->shop->name ?? '-' }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
