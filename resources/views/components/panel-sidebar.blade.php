@php
    $user = Auth::user();
    $role = $user?->role ?? 'buyer';
    $isSellerPanel = request()->routeIs('seller.*');
    $isAdminPanel = request()->routeIs('admin.*');

    if ($isAdminPanel) {
        $roleLabel = 'Admin';
        $subtitle = 'Administrator';
        $logoutRoute = route('admin.logout');
        $menus = [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'route' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Toko', 'icon' => 'bi-shop', 'route' => route('admin.shops.index'), 'active' => request()->routeIs('admin.shops.*')],
            ['label' => 'User', 'icon' => 'bi-people', 'route' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')],
            ['label' => 'Produk', 'icon' => 'bi-box-seam', 'route' => route('admin.products.index'), 'active' => request()->routeIs('admin.products.*')],
            ['label' => 'Order', 'icon' => 'bi-receipt', 'route' => route('admin.orders.index'), 'active' => request()->routeIs('admin.orders.*')],
        ];
    } elseif ($isSellerPanel) {
        $roleLabel = 'Seller';
        $subtitle = $user?->shop?->name ?? 'Toko Seller';
        $logoutRoute = route('logout');
        $menus = [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'route' => route('seller.dashboard'), 'active' => request()->routeIs('seller.dashboard')],
            ['label' => 'Produk Saya', 'icon' => 'bi-box-seam', 'route' => route('seller.products.index'), 'active' => request()->routeIs('seller.products.*')],
            ['label' => 'Pesanan Masuk', 'icon' => 'bi-receipt', 'route' => route('seller.orders.index'), 'active' => request()->routeIs('seller.orders.*')],
            ['label' => 'Profil Toko', 'icon' => 'bi-shop', 'route' => route('seller.shop.edit'), 'active' => request()->routeIs('seller.shop.*')],
        ];
    } else {
        $roleLabel = 'Akun Saya';
        $subtitle = $user?->email ?? '';
        $logoutRoute = route('logout');
        $menus = [
            ['label' => 'Akun Saya', 'icon' => 'bi-person', 'route' => route('buyer.profile.edit'), 'active' => request()->routeIs('buyer.profile.*')],
            ['label' => 'Buku Alamat', 'icon' => 'bi-geo-alt', 'route' => route('buyer.addresses.index'), 'active' => request()->routeIs('buyer.addresses.*')],
            ['label' => 'Pesanan Saya', 'icon' => 'bi-bag-check', 'route' => route('orders.index'), 'active' => request()->routeIs('orders.*')],
            ['label' => 'Wishlist', 'icon' => 'bi-heart', 'route' => route('wishlist.index'), 'active' => request()->routeIs('wishlist.*')],
            ['label' => 'Ganti Password', 'icon' => 'bi-key', 'route' => route('buyer.password.edit'), 'active' => request()->routeIs('buyer.password.*')],
        ];
    }
@endphp

<aside class="sidebar d-flex flex-column">
    <div class="sidebar-brand justify-content-between">
        <span>Preloved.id</span>
        <span class="badge bg-white text-dark" style="font-size:.65rem;">{{ $roleLabel }}</span>
    </div>

    <div class="px-3 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center gap-2">
        @if($user?->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover" width="38" height="38">
        @else
            <div class="rounded-circle bg-white bg-opacity-25 text-white d-flex align-items-center justify-content-center fw-bold" style="width:38px;height:38px;font-size:.9rem;">
                {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
            </div>
        @endif
        <div class="overflow-hidden">
            <div class="text-white fw-semibold text-truncate" style="font-size:.85rem;">{{ $user?->name }}</div>
            <div class="text-white-50 text-truncate" style="font-size:.72rem;">{{ $subtitle }}</div>
        </div>
    </div>

    <div class="nav-label">Menu Utama</div>
    <nav class="nav flex-column">
        @foreach($menus as $item)
            <a href="{{ $item['route'] }}" class="nav-link {{ $item['active'] ? 'active' : '' }}">
                <i class="bi {{ $item['icon'] }}"></i> {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="nav-label mt-auto">Akun</div>
    <nav class="nav flex-column pb-3">
        <form action="{{ $logoutRoute }}" method="POST">
            @csrf
            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </nav>
</aside>
