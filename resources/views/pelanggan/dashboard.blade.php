@extends('layouts.app')

@section('title', 'Beranda Pelanggan — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 240px;
        --yellow:      #c9a84c;
        --yellow-bg:   #fdf8ed;
        --yellow-dark: #a8862e;
        --bg:    #f4f6f9;
        --white: #ffffff;
        --border:#dde2ea;
        --text:  #111827;
        --muted: #6b7280;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        background: var(--bg); color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh; overflow-x: hidden;
    }

    @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInDown { from { transform: translateY(-56px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floatLogo { 0%, 100% { transform: translateY(0px) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    .wrap { display: flex; min-height: 100vh; }

    /* SIDEBAR PELANGGAN */
    .sidebar {
        width: var(--sw); min-width: var(--sw); max-width: var(--sw);
        background: #1a2232; display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0; z-index: 50;
        overflow-y: auto; overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand {
        display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.07); flex-shrink: 0;
    }
    .s-logo {
        width: 36px; height: 36px; border-radius: 9px; object-fit: cover;
        border: 2px solid rgba(201,168,76,0.4); flex-shrink: 0;
        animation: floatLogo 3.2s ease-in-out infinite; box-shadow: 0 4px 10px rgba(0,0,0,0.18);
    }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; letter-spacing: -0.3px; white-space: nowrap; }
    .s-brand h1 span { color: var(--yellow); }

    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.09em; color: rgba(255,255,255,0.28);
        padding: 16px 10px 6px; white-space: nowrap;
    }
    .s-link {
        display: flex; align-items: center; justify-content: space-between;
        padding: 9px 12px; border-radius: 8px; color: rgba(255,255,255,0.68);
        text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 3px;
        transition: background .15s, color .15s; white-space: nowrap;
    }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #2a1c00; font-weight: 700; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border);
        padding: 0 24px; height: 56px; display: flex; align-items: center;
        justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 40;
        animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left h2 { font-size: 15px; font-weight: 700; color: var(--text); }
    .tb-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }

    .btn-order-header {
        display: inline-flex; align-items: center; gap: 5px;
        background: var(--yellow); color: #2a1c00; font-size: 12.5px;
        font-weight: 700; padding: 7px 14px; border-radius: 7px;
        border: none; cursor: pointer; text-decoration: none; white-space: nowrap;
    }
    .btn-order-header:hover { background: var(--yellow-dark); color: #fff; }

    /* Profile */
    .profile-wrap { position: relative; }
    .profile-btn {
        display: flex; align-items: center; gap: 7px; background: none;
        border: 1px solid var(--border); border-radius: 8px;
        padding: 5px 10px 5px 5px; cursor: pointer;
    }
    .p-avatar {
        width: 28px; height: 28px; background: var(--yellow); border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #3d2500;
    }
    .p-dropdown {
        position: absolute; top: calc(100% + 6px); right: 0; width: 200px;
        background: var(--white); border: 1px solid var(--border);
        border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.09);
        padding: 6px; opacity: 0; visibility: hidden;
        transform: translateY(-5px); transition: all .18s ease; z-index: 100;
    }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-item {
        display: flex; align-items: center; width: 100%; padding: 7px 10px;
        font-size: 12.5px; font-weight: 500; color: #374151; border-radius: 6px;
        background: none; border: none; cursor: pointer; text-align: left;
    }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    /* WELCOME HERO */
    .welcome-hero {
        background: linear-gradient(135deg, #1a2232 0%, #2a374d 100%);
        border-radius: 14px; padding: 24px 28px; color: #fff;
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 22px; position: relative; overflow: hidden;
        animation: fadeUp 0.5s ease both;
    }
    .welcome-hero h1 { font-size: 21px; font-weight: 800; letter-spacing: -0.3px; margin-bottom: 6px; }
    .welcome-hero h1 span { color: var(--yellow); }
    .welcome-hero p { font-size: 13px; color: rgba(255,255,255,0.7); max-width: 500px; line-height: 1.5; }

    /* STATS */
    .stat-row {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px; margin-bottom: 22px;
    }
    .stat {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 11px; padding: 18px 20px; position: relative;
        overflow: hidden; animation: fadeUp 0.55s ease both;
    }
    .stat-accent {
        position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
        border-radius: 11px 0 0 11px;
    }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.green { background: #16a34a; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; margin-bottom: 6px; }
    .stat-val { font-size: 26px; font-weight: 800; color: var(--text); }
    .stat-val .unit { font-size: 14px; font-weight: 500; color: var(--muted); margin-left: 3px; }

    /* PRODUCT CATALOG GRID */
    .section-title { font-size: 16px; font-weight: 800; color: var(--text); margin-bottom: 12px; }

    .product-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px; margin-bottom: 24px;
    }
    .product-card {
        background: var(--white); border: 1px solid var(--border); border-radius: 12px;
        padding: 18px; display: flex; flex-direction: column; justify-content: space-between;
        transition: transform .18s, box-shadow .18s; animation: fadeUp 0.6s ease both;
    }
    .product-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
    .p-head { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .p-tofu-icon {
        width: 44px; height: 44px; background: var(--yellow-bg); border: 1px solid rgba(201,168,76,0.3);
        border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;
    }
    .p-name { font-size: 14.5px; font-weight: 700; color: var(--text); }
    .p-price { font-size: 18px; font-weight: 800; color: #a8862e; margin-bottom: 4px; }
    .p-stock { font-size: 12px; color: var(--muted); margin-bottom: 14px; }

    .btn-order-now {
        padding: 9px; background: var(--yellow); color: #2a1c00; font-weight: 700;
        font-size: 13px; border-radius: 7px; text-align: center; text-decoration: none;
        transition: background .15s;
    }
    .btn-order-now:hover { background: var(--yellow-dark); color: #fff; }

    /* TABLE */
    .card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        overflow: hidden; animation: fadeUp 0.65s ease both;
    }
    .card-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px; border-bottom: 1px solid var(--border);
    }
    .card-head h3 { font-size: 14.5px; font-weight: 700; color: var(--text); }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th {
        text-align: left; padding: 10px 14px; font-size: 10.5px;
        font-weight: 700; text-transform: uppercase; color: var(--muted);
        background: #f9fafb; border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .tbl tbody td {
        padding: 12px 14px; border-bottom: 1px solid #f3f4f6;
        color: #374151; vertical-align: middle; white-space: nowrap;
    }
    .tbl tbody tr:hover td { background: #fffbf2; }

    .badge-status {
        display: inline-block; padding: 3px 9px; border-radius: 5px;
        font-size: 11.5px; font-weight: 700;
    }
    .badge-status.pending    { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.processing { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.completed  { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.cancelled  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    @media (max-width: 860px) {
        .sidebar { display: none; }
        .main { margin-left: 0; }
        .stat-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    {{-- SIDEBAR KHUSUS PELANGGAN --}}
    <aside class="sidebar">
        <div class="s-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="s-logo">
            <h1>Tahu<span>Flow</span></h1>
        </div>
        <nav class="s-nav">
            <div class="s-label">Menu Pelanggan</div>
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link active">Beranda</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu Baru</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link">Pesanan Saya</a>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Portal Pelanggan TahuFlow</h2>
            </div>
            <div class="tb-right">
                <a href="{{ route('pelanggan.orderForm') }}" class="btn-order-header">+ Buat Pesanan Baru</a>

                <div class="profile-wrap" id="profileWrap">
                    <button class="profile-btn" id="profileBtn" type="button">
                        <div class="p-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span style="font-size: 12.5px; font-weight: 600;">{{ Auth::user()->name }}</span>
                        <span style="font-size: 10px; color: var(--muted);">▾</span>
                    </button>
                    <div class="p-dropdown">
                        <div style="padding: 10px; border-bottom: 1px solid #f1f5f9; margin-bottom: 4px;">
                            <div style="font-size: 13px; font-weight: 700;">{{ Auth::user()->name }}</div>
                            <div style="font-size: 11px; color: var(--muted);">{{ Auth::user()->email }}</div>
                            <span style="display:inline-block; font-size:10px; background:#fef3c7; color:#92400e; padding:1px 5px; border-radius:3px; margin-top:4px; font-weight:700;">PELANGGAN</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-item logout">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">
            {{-- WELCOME HERO --}}
            <div class="welcome-hero">
                <div>
                    <h1>Halo, <span>{{ Auth::user()->name }}</span>! 👋</h1>
                    <p>Selamat datang di portal pelanggan TahuFlow. Anda dapat memesan produk tahu segar hasil cetak pabrik langsung, memantau proses pengiriman, dan mencetak invoice resmi transaksi.</p>
                </div>
                <div>
                    <a href="{{ route('pelanggan.orderForm') }}" class="btn-order-header" style="font-size: 13.5px; padding: 10px 18px;">
                        🛒 Mulai Pesan Tahu
                    </a>
                </div>
            </div>

            {{-- STATS --}}
            <div class="stat-row">
                <div class="stat">
                    <div class="stat-accent yellow"></div>
                    <div class="stat-label">Pesanan Sedang Berjalan</div>
                    <div class="stat-val">{{ $activeOrdersCount }} <span class="unit">pesanan</span></div>
                </div>
                <div class="stat">
                    <div class="stat-accent green"></div>
                    <div class="stat-label">Total Pesanan Selesai</div>
                    <div class="stat-val">{{ $completedOrdersCount }} <span class="unit">transaksi</span></div>
                </div>
            </div>

            {{-- KATALOG TAHU SIAP JUAL --}}
            <div class="section-title">Katalog Produk Tahu Siap Pesan</div>
            <div class="product-grid">
                @foreach($products as $p)
                <div class="product-card">
                    <div>
                        <div class="p-head">
                            <div class="p-tofu-icon">🧈</div>
                            <div>
                                <div class="p-name">{{ $p->name }}</div>
                                <span style="font-size: 11px; color: #6b7280;">Kode: {{ $p->code }}</span>
                            </div>
                        </div>
                        <div class="p-price">Rp {{ number_format($p->price, 0, ',', '.') }} <span style="font-size: 12px; font-weight: 500; color: #6b7280;">/ {{ $p->unit }}</span></div>
                        <div class="p-stock">
                            @if($p->stock > 0)
                                <span style="color: #15803d; font-weight: 600;">✓ Stok Tersedia: {{ number_format($p->stock, 0) }} {{ $p->unit }}</span>
                            @else
                                <span style="color: #dc2626; font-weight: 600;">Stok Habis Sementara</span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('pelanggan.orderForm') }}" class="btn-order-now">
                        Pesan {{ $p->unit }} Ini
                    </a>
                </div>
                @endforeach
            </div>

            {{-- 5 PESANAN TERBARU --}}
            <div class="card">
                <div class="card-head">
                    <h3>Riwayat Pesanan Terbaru Anda</h3>
                    <a href="{{ route('pelanggan.orders') }}" style="font-size: 12.5px; color: #b45309; text-decoration: none; font-weight: 600;">
                        Lihat Semua Pesanan →
                    </a>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal Pesan</th>
                                <th>Produk</th>
                                <th>Total Pembayaran</th>
                                <th>Status Pembelian</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->invoice_no }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</td>
                                <td>
                                    @foreach($order->items as $it)
                                        <div>{{ $it->product ? $it->product->name : 'Tahu' }} ({{ $it->qty }} {{ $it->product ? $it->product->unit : '' }})</div>
                                    @endforeach
                                </td>
                                <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                                <td>
                                    @php
                                        $s = $order->status;
                                        $label = match($s) {
                                            'pending' => 'Menunggu Konfirmasi',
                                            'processing' => 'Sedang Diproses',
                                            'completed', 'paid' => 'Pesanan Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($s)
                                        };
                                        $class = match($s) {
                                            'pending' => 'pending',
                                            'processing' => 'processing',
                                            'completed', 'paid' => 'completed',
                                            'cancelled' => 'cancelled',
                                            default => 'completed'
                                        };
                                    @endphp
                                    <span class="badge-status {{ $class }}">{{ $label }}</span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('pelanggan.invoice', $order->id) }}" target="_blank" style="padding: 4px 8px; border: 1px solid var(--border); border-radius: 5px; text-decoration: none; font-size: 12px; color: var(--text);">
                                        📄 Cetak Invoice
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 28px; color: var(--muted);">
                                    Anda belum memiliki riwayat pesanan. Silakan klik tombol "Mulai Pesan Tahu" di atas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) wrap.classList.remove('open'); });
});
</script>
@endpush

