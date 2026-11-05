@extends('layouts.app')

@section('title', 'Dashboard — TahuFlow')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    /* ═══════════════ TOKENS ═══════════════ */
    :root {
        --sw: 256px;           /* sidebar width – wider */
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

    html { font-size: 14px; }

    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    /* ═══════════════ ANIMATIONS ═══════════════ */
    @keyframes slideInLeft {
        from { transform: translateX(-100%); opacity: 0; }
        to   { transform: translateX(0);     opacity: 1; }
    }
    @keyframes slideInDown {
        from { transform: translateY(-100%); opacity: 0; }
        to   { transform: translateY(0);     opacity: 1; }
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0);    }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes countUp {
        from { opacity: 0; transform: scale(0.85); }
        to   { opacity: 1; transform: scale(1);    }
    }
    @keyframes floatLogo {
        0%, 100% { transform: translateY(0px) rotate(-2deg); }
        50%       { transform: translateY(-7px) rotate(2deg); }
    }

    /* ═══════════════ LAYOUT ═══════════════ */
    .wrap {
        display: flex;
        min-height: 100vh;
    }

    /* ═══════════════ SIDEBAR ═══════════════ */
    .sidebar {
        width: var(--sw);
        min-width: var(--sw);
        max-width: var(--sw);
        background: #1a2232;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0; bottom: 0; left: 0;
        z-index: 50;
        overflow-y: auto;
        overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }

    .sidebar::-webkit-scrollbar { width: 0; }

    /* Brand */
    .s-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
        flex-shrink: 0;
    }

    .s-logo {
        width: 36px; height: 36px;
        border-radius: 9px;
        object-fit: cover;
        border: 2px solid rgba(201,168,76,0.4);
        flex-shrink: 0;
        animation: floatLogo 3.2s ease-in-out infinite;
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
    }

    .s-brand h1 {
        font-size: 15.5px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.3px;
        white-space: nowrap;
    }

    .s-brand h1 span { color: var(--yellow); }

    /* Nav */
    .s-nav {
        padding: 10px 12px 24px;
        flex: 1;
    }

    .s-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: rgba(255,255,255,0.28);
        padding: 16px 10px 6px;
        white-space: nowrap;
    }

    .s-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8.5px 12px;
        border-radius: 8px;
        color: rgba(255,255,255,0.68);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 2px;
        transition: background .15s, color .15s;
        white-space: nowrap;
        overflow: hidden;
    }

    .s-link:hover {
        background: rgba(255,255,255,0.08);
        color: #fff;
    }

    .s-link.active {
        background: var(--yellow);
        color: #2a1c00;
        font-weight: 700;
    }

    .s-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 20px;
        background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.65);
        flex-shrink: 0;
    }

    .s-link.active .s-badge {
        background: rgba(0,0,0,0.12);
        color: #3d2500;
    }

    .s-badge.red {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* ═══════════════ MAIN WRAPPER ═══════════════ */
    .main {
        margin-left: var(--sw);
        flex: 1;
        min-width: 0;        /* ← critical: prevents flex overflow */
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* ═══════════════ TOPBAR ═══════════════ */
    .topbar {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 0 24px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        position: sticky;
        top: 0;
        z-index: 40;
        min-width: 0;
        animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }

    .tb-left {
        min-width: 0;
        flex-shrink: 1;
    }

    .tb-left h2 {
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .tb-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;    /* ← never compress the right side */
    }

    .date-tag {
        font-size: 12px;
        color: var(--muted);
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 5px 10px;
        font-weight: 500;
        white-space: nowrap;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--yellow);
        color: #3d2500;
        font-size: 12.5px;
        font-weight: 700;
        padding: 7px 13px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s, transform .1s;
        flex-shrink: 0;
    }

    .btn-primary:hover {
        background: var(--yellow-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ─── Profile ─── */
    .profile-wrap { position: relative; flex-shrink: 0; }

    .profile-btn {
        display: flex;
        align-items: center;
        gap: 7px;
        background: none;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 5px 10px 5px 5px;
        cursor: pointer;
        transition: border-color .15s, background .15s;
        white-space: nowrap;
    }

    .profile-btn:hover {
        border-color: var(--yellow);
        background: var(--yellow-bg);
    }

    .p-avatar {
        width: 28px; height: 28px;
        background: var(--yellow);
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: #3d2500;
        flex-shrink: 0;
    }

    .p-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text);
    }

    .p-chevron { font-size: 10px; color: var(--muted); }

    .p-dropdown {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        width: 210px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.09);
        padding: 6px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-5px);
        transition: all .18s ease;
        z-index: 100;
    }

    .profile-wrap.open .p-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .p-info {
        padding: 10px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 4px;
    }

    .p-info-name  { font-size: 13px; font-weight: 700; }
    .p-info-email { font-size: 11.5px; color: var(--muted); margin-top: 1px; }
    .p-role {
        display: inline-block;
        margin-top: 5px;
        font-size: 10px; font-weight: 700;
        padding: 2px 6px; border-radius: 4px;
        background: #fef3c7; color: #92400e;
        text-transform: uppercase;
    }

    .p-item {
        display: flex; align-items: center;
        width: 100%; padding: 7px 10px;
        font-size: 12.5px; font-weight: 500; color: #374151;
        border-radius: 6px; background: none; border: none;
        cursor: pointer; text-align: left; text-decoration: none;
        transition: background .12s;
    }

    .p-item:hover { background: #f9fafb; }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    /* ═══════════════ CONTENT ═══════════════ */
    .content {
        padding: 20px 24px 32px;
        flex: 1;
        min-width: 0;
    }

    /* ═══════════════ KPI CARDS ═══════════════ */
    .kpi-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));  /* minmax(0) = no overflow */
        gap: 14px;
        margin-bottom: 18px;
    }

    .kpi {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        min-width: 0;
        transition: box-shadow .2s, transform .2s;
        opacity: 0;
        animation: fadeUp 0.55s cubic-bezier(.22,1,.36,1) both;
    }

    .kpi:nth-child(1) { animation-delay: 0.25s; }
    .kpi:nth-child(2) { animation-delay: 0.37s; }
    .kpi:nth-child(3) { animation-delay: 0.49s; }

    .kpi:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.07);
        transform: translateY(-2px);
    }

    .kpi-accent {
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 4px;
        border-radius: 11px 0 0 11px;
    }
    .kpi-accent.yellow { background: var(--yellow); }
    .kpi-accent.green  { background: #16a34a; }
    .kpi-accent.blue   { background: #2563eb; }

    .kpi-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }

    .kpi-val {
        font-size: 26px;
        font-weight: 800;
        color: var(--text);
        letter-spacing: -0.6px;
        line-height: 1.1;
        word-break: break-word;
        animation: countUp 0.5s cubic-bezier(.22,1,.36,1) 0.5s both;
    }

    .kpi-val .unit {
        font-size: 14px;
        font-weight: 500;
        color: var(--muted);
        margin-left: 2px;
    }

    .kpi-sub {
        margin-top: 9px;
        font-size: 12px;
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .chip {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 4px;
        white-space: nowrap;
    }

    .chip.green { background: #dcfce7; color: #15803d; }
    .chip.red   { background: #fee2e2; color: #b91c1c; }
    .chip.gray  { background: #f1f5f9; color: #475569; }

    /* ═══════════════ CARDS ═══════════════ */
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        margin-bottom: 18px;
        overflow: hidden;
        min-width: 0;
        opacity: 0;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both;
    }

    .card:nth-of-type(1) { animation-delay: 0.55s; }
    .card:nth-of-type(2) { animation-delay: 0.68s; }

    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid var(--border);
    }

    .card-head h3 {
        font-size: 14px;
        font-weight: 700;
        color: var(--text);
    }

    .card-head p {
        font-size: 11.5px;
        color: var(--muted);
        margin-top: 2px;
    }

    .card-body { padding: 18px 20px; }

    /* ═══════════════ TABLE ═══════════════ */
    .tbl-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    table.tbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .tbl thead th {
        text-align: left;
        padding: 9px 14px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
        background: #f9fafb;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .tbl tbody td {
        padding: 11px 14px;
        border-bottom: 1px solid #f3f4f6;
        color: #374151;
        vertical-align: middle;
    }

    .tbl tbody tr:last-child td { border-bottom: none; }
    .tbl tbody tr:hover td { background: #fffbf2; }

    .inv   { font-weight: 700; color: var(--text); font-size: 12.5px; }
    .amount      { font-weight: 700; color: var(--text); }
    .amount-paid { font-weight: 600; color: #15803d; }

    .badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 5px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge.paid    { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge.partial { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge.unpaid  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .empty-row td {
        text-align: center;
        color: var(--muted);
        padding: 32px !important;
    }

    /* ═══════════════ RESPONSIVE ═══════════════ */
    @media (max-width: 1024px) {
        :root { --sw: 220px; }
    }

    @media (max-width: 860px) {
        :root { --sw: 0px; }
        .sidebar { display: none; }
        .main { margin-left: 0; }
        .kpi-row { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .topbar { padding: 0 14px; }
        .content { padding: 14px 14px 24px; }
        .date-tag { display: none; }
    }
</style>
@endpush

@section('content')
<div class="wrap">

    {{-- ══════════ SIDEBAR ══════════ --}}
    <aside class="sidebar">
        <div class="s-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="s-logo">
            <h1>Tahu<span>Flow</span></h1>
        </div>

        <nav class="s-nav">
            <div class="s-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="s-link active">Dashboard</a>

            <div class="s-label">Kelola Produk</div>
            <a href="{{ route('products.index') }}" class="s-link">
                Stok Tahu Siap Jual
                <span class="s-badge">{{ $counts['products'] }}</span>
            </a>

            <div class="s-label">Transaksi</div>
            <a href="{{ route('sales.create') }}" class="s-link">Transaksi Baru (Kasir)</a>
            <a href="{{ route('sales.index') }}" class="s-link">Riwayat Transaksi</a>

            <div class="s-label">Pelanggan</div>
            <a href="{{ route('customers.index') }}" class="s-link">
                Kelola Akun Pelanggan
                <span class="s-badge">{{ $counts['customers'] }}</span>
            </a>

            <div class="s-label">Laporan</div>
            <a href="{{ route('reports.sales') }}" class="s-link">Laporan Penjualan</a>
        </nav>
    </aside>

    {{-- ══════════ MAIN ══════════ --}}
    <main class="main">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="tb-left">
                <h2>Dashboard Operasional</h2>
            </div>

            <div class="tb-right">
                <span class="date-tag">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>

                <a href="{{ route('sales.create') }}" class="btn-primary">+ Transaksi Baru</a>

                <div class="profile-wrap" id="profileWrap">
                    <button class="profile-btn" id="profileBtn" type="button">
                        <div class="p-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span class="p-name">{{ Auth::user()->name }}</span>
                        <span class="p-chevron">▾</span>
                    </button>

                    <div class="p-dropdown">
                        <div class="p-info">
                            <div class="p-info-name">{{ Auth::user()->name }}</div>
                            <div class="p-info-email">{{ Auth::user()->email }}</div>
                            <span class="p-role">{{ Auth::user()->role }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-item logout">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <div class="content">

            {{-- KPI --}}
            <div class="kpi-row">
                <div class="kpi">
                    <div class="kpi-accent yellow"></div>
                    <div class="kpi-label">Penjualan Hari Ini</div>
                    <div class="kpi-val">Rp {{ number_format($salesToday, 0, ',', '.') }}</div>
                    <div class="kpi-sub">
                        <span class="chip green">Aktif</span>
                        Total transaksi hari ini
                    </div>
                </div>

                <div class="kpi">
                    <div class="kpi-accent green"></div>
                    <div class="kpi-label">Pesanan Hari Ini</div>
                    <div class="kpi-val">
                        {{ number_format($transactionsToday, 0, ',', '.') }}
                        <span class="unit">transaksi</span>
                    </div>
                    <div class="kpi-sub">
                        <span class="chip {{ $pendingOnlineCount > 0 ? 'red' : 'green' }}">
                            {{ $pendingOnlineCount }} online pending
                        </span>
                        Transaksi siap diproses
                    </div>
                </div>

                <div class="kpi">
                    <div class="kpi-accent blue"></div>
                    <div class="kpi-label">Stok Siap Jual</div>
                    <div class="kpi-val">
                        {{ number_format($totalProductStock, 0, ',', '.') }}
                        <span class="unit">unit</span>
                    </div>
                    <div class="kpi-sub">
                        <span class="chip gray">{{ $counts['products'] }} varian</span>
                        Siap dipasarkan
                    </div>
                </div>
            </div>

            {{-- CHART --}}
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Tren Penjualan Harian</h3>
                        <p>Penjualan & produksi 7 hari terakhir</p>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 260px; position: relative;">
                        <canvas id="mainChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Penjualan Terbaru</h3>
                        <p>Transaksi pesanan pelanggan terakhir</p>
                    </div>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total Penjualan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td><span class="inv">{{ $sale->invoice_no }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</td>
                                <td>{{ $sale->customer ? $sale->customer->name : 'Umum' }}</td>
                                <td><span class="amount">Rp {{ number_format($sale->total, 0, ',', '.') }}</span></td>
                                <td>
                                    <span class="badge paid">Selesai</span>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="5">Belum ada data transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- /content --}}
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    /* ── Profile dropdown ── */
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) wrap.classList.remove('open'); });

    /* ── Chart ── */
    const labels     = @json($dailyLabels);
    const sales      = @json($dailySales);
    const production = @json($dailyProduction);

    new Chart(document.getElementById('mainChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Penjualan (Rp)',
                    data: sales,
                    backgroundColor: 'rgba(201,168,76,0.85)',
                    borderRadius: 5,
                    barThickness: 24,
                    yAxisID: 'y'
                },
                {
                    label: 'Produksi (Unit)',
                    data: production,
                    type: 'line',
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22,163,74,0.07)',
                    fill: true,
                    borderWidth: 2,
                    pointBackgroundColor: '#16a34a',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    tension: 0.35,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            animation: { duration: 800, easing: 'easeOutQuart' },
            plugins: {
                legend: {
                    position: 'top', align: 'end',
                    labels: {
                        font: { family: 'Inter', size: 12, weight: '600' },
                        usePointStyle: true, boxWidth: 7, padding: 14
                    }
                },
                tooltip: {
                    padding: 10,
                    backgroundColor: '#1a2232',
                    titleFont: { family: 'Inter', size: 12, weight: '700' },
                    bodyFont:  { family: 'Inter', size: 12 },
                    cornerRadius: 8, boxPadding: 4
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 11 }, color: '#9ca3af' }
                },
                y: {
                    type: 'linear', position: 'left',
                    grid: { color: '#f3f4f6' },
                    ticks: {
                        font: { family: 'Inter', size: 11 }, color: '#9ca3af',
                        callback: v => v >= 1e6 ? 'Rp'+(v/1e6)+'jt' : v >= 1e3 ? 'Rp'+(v/1e3)+'rb' : v
                    }
                },
                y1: {
                    type: 'linear', position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        font: { family: 'Inter', size: 11 }, color: '#9ca3af',
                        callback: v => v + ' unit'
                    }
                }
            }
        }
    });
});
</script>
@endpush
