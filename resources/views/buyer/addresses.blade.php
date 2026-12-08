@extends('layouts.panel')

@section('title', 'Buku Alamat — Preloved.id')
@section('page_title', 'Buku Alamat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0 text-primary">Daftar Alamat Tersimpan</h5>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
        + Tambah Alamat
    </button>
</div>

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
                            <form action="{{ route('address.destroy', $address) }}" method="POST" onsubmit="event.preventDefault(); openDeleteAddrModal(this);">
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
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center text-muted py-5">
                    <i class="bi bi-geo-alt fs-1 d-block mb-2 opacity-50"></i>
                    <div>Belum ada alamat tersimpan. Silakan tambah alamat baru.</div>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Modal Tambah Alamat (2 Kolom, Muat 1 Layar) -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-height: calc(100vh - 2rem);">
        <form action="{{ route('address.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="redirect" value="{{ route('buyer.addresses.index') }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary">Tambah Alamat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Label (Rumah/Kantor) <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text" name="recipient_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Pos <span class="text-danger">*</span></label>
                        <input type="text" name="postal_code" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <x-region-select idPrefix="addr_create" />
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="full_address" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_default" value="1" class="form-check-input" id="isDefaultCheck">
                            <label class="form-check-label small" for="isDefaultCheck">Jadikan alamat utama</label>
                        </div>
                    </div>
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

@push('scripts')
<div class="modal fade" id="deleteAddrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Apakah Anda yakin ingin menghapus alamat ini?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteAddrBtn">Hapus</button>
            </div>
        </div>
    </div>
</div>
<script>
let addrFormToDelete = null;
function openDeleteAddrModal(form) {
    addrFormToDelete = form;
    new bootstrap.Modal(document.getElementById('deleteAddrModal')).show();
}
document.getElementById('confirmDeleteAddrBtn')?.addEventListener('click', function () {
    if (addrFormToDelete) addrFormToDelete.submit();
});
</script>
@endpush
