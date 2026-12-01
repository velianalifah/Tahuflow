@php
    $sidebarProductsCount = \App\Models\Product::count();
    $sidebarCustomersCount = \App\Models\Customer::count();
    $sidebarPendingCount = \App\Models\Sale::where('shipping_status', 'waiting')->count();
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
        <a href="{{ route('dashboard') }}" class="s-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>Dashboard</span>
        </a>

        <div class="s-label">Operasional & Penjualan</div>
        <a href="{{ route('products.index') }}" class="s-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <span>Kelola Stok</span>
            <span class="s-badge">{{ $sidebarProductsCount }}</span>
        </a>
        <a href="{{ route('sales.index') }}" class="s-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <span>Transaksi Terbaru</span>
            @if($sidebarPendingCount > 0)
                <span class="s-badge red">{{ $sidebarPendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('customers.index') }}" class="s-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <span>Riwayat Akun Pelanggan</span>
            <span class="s-badge">{{ $sidebarCustomersCount }}</span>
        </a>

        <div class="s-label">Laporan</div>
        <a href="{{ route('reports.sales') }}" class="s-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <span>Laporan Penjualan</span>
        </a>
    </nav>
</aside>
