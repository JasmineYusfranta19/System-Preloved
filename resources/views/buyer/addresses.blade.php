@extends('layouts.app')

@section('title', 'Buku Alamat — Preloved.id')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Buku Alamat</h3>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
            + Tambah Alamat
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-3">
        @forelse($addresses as $address)
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 {{ $address->is_default ? 'border border-primary' : '' }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="fw-bold">{{ $address->label }}</span>
                                @if($address->is_default)
                                    <span class="badge bg-primary ms-1">Utama</span>
                                @endif
                            </div>
                            <div class="d-flex gap-1">
                                @if(!$address->is_default)
                                    <form action="{{ route('address.default', $address) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Jadikan Utama</button>
                                    </form>
                                @endif
                                <form action="{{ route('address.destroy', $address) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <p class="mb-1 fw-semibold">{{ $address->recipient_name }} ({{ $address->phone }})</p>
                        <p class="mb-0 text-muted small">
                            {{ $address->full_address }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada alamat tersimpan. Silakan tambah alamat baru.</div>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Alamat -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('address.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="redirect" value="{{ route('buyer.addresses.index') }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Alamat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Label (Rumah/Kantor)</label>
                    <input type="text" name="label" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Penerima</label>
                    <input type="text" name="recipient_name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">No. Telepon</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Alamat Lengkap</label>
                    <textarea name="full_address" class="form-control" rows="2" required></textarea>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kota</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Provinsi</label>
                        <input type="text" name="province" class="form-control" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kode Pos</label>
                    <input type="text" name="postal_code" class="form-control" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_default" value="1" class="form-check-input" id="isDefaultCheck">
                    <label class="form-check-label small" for="isDefaultCheck">Jadikan alamat utama</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Alamat</button>
            </div>
        </form>
    </div>
</div>
@endsection
