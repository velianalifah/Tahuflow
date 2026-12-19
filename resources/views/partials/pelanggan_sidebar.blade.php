@php
    $sidebarProductsCount = \App\Models\Product::where('is_active', true)->count();
    $sidebarActiveOrdersCount = \App\Models\Sale::where('user_id', auth()->id())
        ->whereIn('shipping_status', ['waiting', 'confirmed', 'packing', 'shipping'])
        ->count();
@endphp

<aside class="sidebar">
    <div class="s-brand">
        <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="s-logo">
        <div>
            <h1>Tahu<span>Flow</span></h1>
            <div style="font-size: 10px; color: rgba(255,255,255,0.45); margin-top: 1px;">Pabrik Tahu ADR</div>
        </div>
    </div>

    <nav class="s-nav">
        <div class="s-label">Menu Utama</div>
        <a href="{{ route('pelanggan.dashboard') }}" class="s-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
            <span>Dashboard</span>
        </a>

        <div class="s-label">Belanja &amp; Pesanan</div>
        <a href="{{ route('pelanggan.catalog') }}" class="s-link {{ request()->routeIs('pelanggan.catalog') ? 'active' : '' }}">
            <span>Katalog Produk</span>
            <span class="s-badge">{{ $sidebarProductsCount }}</span>
        </a>
        <a href="{{ route('pelanggan.orderForm') }}" class="s-link {{ request()->routeIs('pelanggan.orderForm') ? 'active' : '' }}">
            <span>Buat Pesanan</span>
        </a>
        <a href="{{ route('pelanggan.orders') }}" class="s-link {{ request()->routeIs('pelanggan.orders', 'pelanggan.orderDetail', 'pelanggan.track', 'pelanggan.payment') ? 'active' : '' }}">
            <span>Riwayat Pesanan</span>
            @if($sidebarActiveOrdersCount > 0)
                <span class="s-badge">{{ $sidebarActiveOrdersCount }}</span>
            @endif
        </a>

        <div class="s-label">Akun</div>
        <a href="{{ route('profile.edit') }}" class="s-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <span>Profil &amp; Kata Sandi</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin-top: 4px;">
            @csrf
            <button type="submit" class="s-link s-link-logout" style="width: 100%; border: none; background: none; cursor: pointer; font-family: inherit; text-align: left;">
                <span>Keluar</span>
            </button>
        </form>
    </nav>
</aside>
