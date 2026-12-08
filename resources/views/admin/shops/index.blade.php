@extends('layouts.panel')

@section('title', 'Kelola Toko')
@section('page_title', 'Daftar Toko')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama toko...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Banned</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Toko</th>
                    <th>Pemilik</th>
                    <th>Kota</th>
                    <th>Produk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shops as $shop)
                    <tr>
                        <td class="fw-semibold">{{ $shop->name }}</td>
                        <td>{{ $shop->user->name ?? '-' }}<br><small class="text-muted">{{ $shop->user->email ?? '' }}</small></td>
                        <td>{{ $shop->city ?? '-' }}</td>
                        <td>{{ $shop->products_count }}</td>
                        <td>
                            <span class="badge {{ $shop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $shop->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.shops.show', $shop) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <form action="{{ route('admin.shops.toggle-status', $shop) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $shop->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $shop->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada toko ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shops->hasPages())
        <div class="card-footer bg-white">{{ $shops->links() }}</div>
    @endif
</div>
@endsection
