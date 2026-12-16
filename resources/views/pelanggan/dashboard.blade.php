@extends('layouts.app')

@section('title', 'Beranda Pelanggan — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 240px;
        --yellow: #ebd282;
        --yellow-bg: #fdf9ec;
        --yellow-dark: #d4b65e;
        --bg: #faf7f2;
        --white: #ffffff;
        --border: #e8dfd3;
        --text: #2b1e16;
        --muted: #78675a;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--bg); color: var(--text); font-family: 'Inter', system-ui, sans-serif; min-height: 100vh; overflow-x: hidden; }

    @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInDown { from { transform: translateY(-56px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floatLogo { 0%, 100% { transform: translateY(0px) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    .wrap { display: flex; min-height: 100vh; }

    .sidebar { width: var(--sw); min-width: var(--sw); max-width: var(--sw); background: #3b2718; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; z-index: 50; overflow-y: auto; animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both; }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(235,210,130,0.4); animation: floatLogo 3.2s ease-in-out infinite; }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; }
    .s-link { display: flex; align-items: center; padding: 9px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 3px; transition: background .15s, color .15s; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }

    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 10px 24px; min-height: 64px; display: flex; align-items: center; justify-content: space-between; gap: 12px; position: sticky; top: 0; z-index: 40; animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both; }
    .tb-left { min-width: 0; flex-shrink: 1; display: flex; align-items: center; gap: 12px; }
    .tb-accent { width: 4px; height: 32px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%); flex-shrink: 0; }
    .tb-title-group { min-width: 0; }
    .tb-eyebrow { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #9e7b24; margin-bottom: 1px; }
    .tb-left h2 { font-size: 16.5px; font-weight: 800; color: #3b2718; letter-spacing: -0.3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tb-right { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }

    .date-widget { display: flex; align-items: center; gap: 9px; padding-right: 14px; border-right: 1px solid var(--border); white-space: nowrap; }
    .date-cal { width: 32px; height: 32px; border-radius: 7px; background: #3b2718; color: #ebd282; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; letter-spacing: -0.5px; flex-shrink: 0; }
    .date-text { line-height: 1.2; }
    .date-day { font-size: 11px; font-weight: 700; color: #9e7b24; text-transform: uppercase; letter-spacing: 0.04em; }
    .date-full { font-size: 12.5px; font-weight: 600; color: #3b2718; }

    .btn-order-header { display: inline-flex; align-items: center; gap: 5px; background: var(--yellow); color: #3b2718; font-size: 12.5px; font-weight: 700; padding: 7px 14px; border-radius: 7px; text-decoration: none; }
    .btn-order-header:hover { background: #d4b65e; color: #3b2718; }

    .profile-wrap { position: relative; }
    .profile-btn { display: flex; align-items: center; gap: 7px; background: none; border: 1px solid var(--border); border-radius: 8px; padding: 5px 10px 5px 5px; cursor: pointer; }
    .p-avatar { width: 28px; height: 28px; background: var(--yellow); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #3b2718; }
    .p-name { font-size: 12.5px; font-weight: 600; color: var(--text); }
    .p-chevron { font-size: 10px; color: var(--muted); }
    .p-dropdown { position: absolute; top: calc(100% + 6px); right: 0; width: 210px; background: var(--white); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.09); padding: 6px; opacity: 0; visibility: hidden; transform: translateY(-5px); transition: all .18s ease; z-index: 100; }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-info { padding: 10px; border-bottom: 1px solid #f3ece0; margin-bottom: 4px; }
    .p-info-name { font-size: 13px; font-weight: 700; }
    .p-info-email { font-size: 11.5px; color: var(--muted); margin-top: 1px; }
    .p-role { display: inline-block; margin-top: 5px; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; background: #fcf3d6; color: #6b4f1d; text-transform: uppercase; }
    .p-item { display: flex; align-items: center; width: 100%; padding: 7px 10px; font-size: 12.5px; font-weight: 500; color: #4a3728; border-radius: 6px; background: none; border: none; cursor: pointer; text-align: left; text-decoration: none; }
    .p-item:hover { background: #f8f4ec; }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
    .welcome-hero { background: linear-gradient(135deg, #3b2718 0%, #5c3d24 100%); border-radius: 14px; padding: 24px 28px; color: #fff; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; animation: fadeUp 0.5s ease both; }
    .welcome-hero h1 { font-size: 21px; font-weight: 800; margin-bottom: 6px; }
    .welcome-hero h1 span { color: var(--yellow); }
    .welcome-hero p { font-size: 13px; color: rgba(255,255,255,0.72); max-width: 540px; line-height: 1.5; }

    .stat-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 22px; }
    .stat-item { min-width: 0; opacity: 0; animation: fadeUp 0.55s cubic-bezier(.22,1,.36,1) both; }
    .stat-item:nth-child(1) { animation-delay: 0.15s; }
    .stat-item:nth-child(2) { animation-delay: 0.25s; }
    .stat {
        height: 100%;
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        padding: 18px 20px; position: relative; overflow: hidden; min-width: 0;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        transition: transform 0.24s cubic-bezier(.22, 1, .36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        cursor: default;
    }
    .stat:hover {
        transform: translateY(-6px) scale(1.015);
        box-shadow: 0 16px 32px rgba(59, 39, 24, 0.13);
        border-color: var(--yellow);
    }
    .stat-accent { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.green { background: #16a34a; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; margin-bottom: 6px; }
    .stat-val { font-size: 26px; font-weight: 800; }
    .stat-val .unit { font-size: 14px; font-weight: 500; color: var(--muted); }

    .section-title { font-size: 16px; font-weight: 800; margin-bottom: 12px; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .product-card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between; transition: transform .18s, box-shadow .18s; animation: fadeUp 0.6s ease both; }
    .product-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
    .p-head { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .p-tofu-icon { width: 44px; height: 44px; background: var(--yellow-bg); border: 1px solid rgba(235,210,130,0.3); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .p-name { font-size: 14.5px; font-weight: 700; }
    .p-price { font-size: 18px; font-weight: 800; color: #9e7b24; margin-bottom: 4px; }
    .p-stock { font-size: 12px; color: var(--muted); margin-bottom: 14px; }
    .btn-order-now { padding: 9px; background: var(--yellow); color: #3b2718; font-weight: 700; font-size: 13px; border-radius: 7px; text-align: center; text-decoration: none; }
    .btn-order-now:hover { background: #d4b65e; color: #3b2718; }

    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; overflow: hidden; animation: fadeUp 0.65s ease both; }
    .card-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid var(--border); }
    .card-head h3 { font-size: 14.5px; font-weight: 700; }
    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th { text-align: left; padding: 10px 14px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap; }
    .tbl tbody td { padding: 12px 14px; border-bottom: 1px solid #efe8dc; color: #4a3728; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:hover td { background: #fdf9ec; }

    .badge-status { display: inline-block; padding: 3px 9px; border-radius: 5px; font-size: 11.5px; font-weight: 700; }
    .badge-status.waiting, .badge-status.unpaid { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.confirmed, .badge-status.packing, .badge-status.shipping { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.delivered, .badge-status.paid { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.rejected, .badge-status.cancelled { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .mob-ord-list { display: none; padding: 12px; flex-direction: column; gap: 10px; }
    .mob-ord-card {
        background: #fdfaf5; border: 1px solid var(--border); border-radius: 10px;
        padding: 12px 13px; display: flex; flex-direction: column; gap: 7px;
    }
    .mob-ord-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }

    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } .stat-row { grid-template-columns: 1fr; } }
    @media (max-width: 600px) {
        .date-widget { display: none; }
        .welcome-hero { padding: 16px; margin-bottom: 14px; border-radius: 11px; }
        .welcome-hero h1 { font-size: 16.5px; line-height: 1.3; margin-bottom: 5px; }
        .welcome-hero p { font-size: 12px; }
        .stat-row { grid-template-columns: 1fr 1fr !important; gap: 10px !important; margin-bottom: 16px; }
        .stat { padding: 13px 14px; }
        .stat-label { font-size: 10px; margin-bottom: 4px; }
        .stat-val { font-size: 20px; }
        .stat-val .unit { font-size: 12px; }
        .section-title { font-size: 14.5px; margin-bottom: 10px; }
        .product-grid { grid-template-columns: 1fr; gap: 10px; margin-bottom: 18px; }
        .product-card { padding: 14px; }
        .p-head { margin-bottom: 8px; }
        .p-price { font-size: 16px; }
        .p-stock { margin-bottom: 10px; }
        .card-head h3 { font-size: 13.5px; }
        .tbl-wrap { display: none; }
        .mob-ord-list { display: flex; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    <aside class="sidebar">
        <div class="s-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="s-logo">
            <div>
                <h1>Tahu<span>Flow</span></h1>
                <div style="font-size: 10px; color: rgba(255,255,255,0.45);">Pabrik Tahu ADR</div>
            </div>
        </div>
        <nav class="s-nav">
            <div class="s-label">Menu Pelanggan</div>
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link active">Dashboard</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link">Pesanan & Pengiriman</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <div class="tb-accent"></div>
                <div class="tb-title-group">
                    <div class="tb-eyebrow">Ringkasan Pelanggan</div>
                    <h2>Dashboard Pelanggan</h2>
                </div>
            </div>
            <div class="tb-right">
                <div class="date-widget">
                    <div class="date-cal">{{ \Carbon\Carbon::now()->format('d') }}</div>
                    <div class="date-text">
                        <div class="date-day">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd') }}</div>
                        <div class="date-full">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM YYYY') }}</div>
                    </div>
                </div>
                @include('partials.profile_dropdown')
            </div>
        </header>

        <div class="content">
            <div class="welcome-hero">
                <div>
                    <h1>Halo, <span>{{ Auth::user()->name }}</span>!</h1>
                    <p>Pesan tahu segar Pabrik Tahu ADR secara daring, bayar lewat Transfer Bank (Payment Gateway Sandbox), pantau status pengiriman, dan unduh invoice PDF resmi.</p>
                </div>
            </div>

            <div class="stat-row">
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent yellow"></div>
                        <div class="stat-label">Pesanan Aktif</div>
                        <div class="stat-val">{{ $activeOrdersCount }} <span class="unit">pesanan</span></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent green"></div>
                        <div class="stat-label">Pesanan Selesai</div>
                        <div class="stat-val">{{ $completedOrdersCount }} <span class="unit">transaksi</span></div>
                    </div>
                </div>
            </div>

            <div class="section-title">Katalog Produk Tahu ADR (Stok Real-Time)</div>
            <div class="product-grid">
                @forelse($products as $p)
                <div class="product-card">
                    <div>
                        <div class="p-head">
                            <div class="p-tofu-icon">🧈</div>
                            <div>
                                <div class="p-name">{{ $p->name }}</div>
                                <span style="font-size: 11px; color: #78675a;">Satuan Jual: {{ $p->unit }}</span>
                            </div>
                        </div>
                        <div class="p-price">Rp {{ number_format($p->price, 0, ',', '.') }} <span style="font-size: 12px; font-weight: 500; color: #78675a;">/ {{ $p->unit }}</span></div>
                        <div class="p-stock">
                            @if($p->stock > 0)
                                <span style="color: #15803d; font-weight: 600;">Stok Tersedia: {{ number_format($p->stock, 0, ',', '.') }} {{ $p->unit }}</span>
                            @else
                                <span style="color: #dc2626; font-weight: 600;">Stok Habis</span>
                            @endif
                        </div>
                    </div>
                    @if($p->stock > 0)
                        <a href="{{ route('pelanggan.orderForm') }}" class="btn-order-now">Pesan Sekarang</a>
                    @else
                        <span class="btn-order-now" style="background: #e5e7eb; color: #78675a; cursor: not-allowed;">Stok Habis</span>
                    @endif
                </div>
                @empty
                <div style="grid-column: 1 / -1; background: #fff; border: 1px solid var(--border); border-radius: 12px; padding: 28px; text-align: center; color: var(--muted);">
                    Belum ada produk tahu yang tersedia di katalog saat ini.
                </div>
                @endforelse
            </div>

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
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status Pengiriman</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->invoice_no }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</td>
                                <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="badge-status {{ $order->payment_status === 'paid' ? 'paid' : 'unpaid' }}">
                                        {{ $order->payment_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-status {{ $order->shipping_status ?: 'waiting' }}">
                                        {{ $order->shipping_label }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    @if($order->payment_status !== 'paid' && !in_array($order->shipping_status, ['cancelled', 'rejected']))
                                        <a href="{{ route('pelanggan.payment', $order->id) }}" style="padding: 4px 9px; background: var(--yellow); color: #3b2718; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: 700;">
                                            Bayar
                                        </a>
                                    @endif
                                    <a href="{{ route('pelanggan.invoicePdf', $order->id) }}" style="padding: 4px 8px; border: 1px solid var(--border); border-radius: 5px; text-decoration: none; font-size: 12px; color: var(--text);">
                                        PDF
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 28px; color: var(--muted);">
                                    Anda belum memiliki riwayat pesanan. Silakan klik tombol "+ Pesan Tahu Daring".
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mob-ord-list">
                    @forelse($recentOrders as $order)
                    <div class="mob-ord-card">
                        <div class="mob-ord-row">
                            <div>
                                <div style="font-size: 12.5px; font-weight: 800; color: var(--text);">{{ $order->invoice_no }}</div>
                                <div style="font-size: 11px; color: var(--muted);">{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</div>
                            </div>
                            <strong style="font-size: 13.5px; color: #3b2718;">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="mob-ord-row" style="flex-wrap: wrap;">
                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                <span class="badge-status {{ $order->payment_status === 'paid' ? 'paid' : 'unpaid' }}">
                                    {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                                <span class="badge-status {{ $order->shipping_status ?: 'waiting' }}">
                                    {{ $order->shipping_label }}
                                </span>
                            </div>
                            <div style="display: flex; gap: 6px;">
                                @if($order->payment_status !== 'paid' && !in_array($order->shipping_status, ['cancelled', 'rejected']))
                                    <a href="{{ route('pelanggan.payment', $order->id) }}" style="padding: 4px 9px; background: var(--yellow); color: #3b2718; border-radius: 5px; text-decoration: none; font-size: 11.5px; font-weight: 700;">
                                        Bayar
                                    </a>
                                @endif
                                <a href="{{ route('pelanggan.invoice', $order->id) }}" target="_blank" style="padding: 4px 9px; border: 1px solid var(--border); background: #fff; border-radius: 5px; text-decoration: none; font-size: 11.5px; font-weight: 600; color: var(--text);">
                                    Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 24px; color: var(--muted); font-size: 12.5px;">
                        Anda belum memiliki riwayat pesanan.
                    </div>
                    @endforelse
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
