@extends('layouts.panel')

@section('title', 'Detail Toko')
@section('page_title', 'Detail Toko: ' . $shop->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.shops.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke Daftar Toko</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Informasi Toko</h6>
                <p class="mb-1"><strong>Nama:</strong> {{ $shop->name }}</p>
                <p class="mb-1"><strong>Pemilik:</strong> {{ $shop->user->name ?? '-' }} ({{ $shop->user->email ?? '-' }})</p>
                <p class="mb-1"><strong>Lokasi:</strong> {{ $shop->city ?? '-' }}, {{ $shop->province ?? '-' }}</p>
                <p class="mb-0"><strong>Status:</strong> <span class="badge {{ $shop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $shop->status }}</span></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Ringkasan Penjualan</h6>
                <p class="mb-1"><strong>Total Produk:</strong> {{ $products->total() }}</p>
                <p class="mb-1"><strong>Total Order:</strong> {{ $totalOrders }}</p>
                <p class="mb-0"><strong>Total Omzet:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h6 class="fw-bold mb-2">Aksi Moderasi</h6>
                    <p class="small text-muted">Toko nonaktif tidak akan tampil di katalog publik dan halaman toko.</p>
                </div>
                <form action="{{ route('admin.shops.toggle-status', $shop) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn w-100 {{ $shop->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                        {{ $shop->status === 'active' ? 'Nonaktifkan Toko' : 'Aktifkan Toko' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Daftar Produk Toko</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $product->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white">{{ $products->links() }}</div>
    @endif
</div>
@endsection
