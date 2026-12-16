@extends('layouts.app')

@section('title', 'Dashboard — TahuFlow')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    :root {
        --sw: 256px;
        --yellow:      #ebd282;
        --yellow-bg:   #fdf9ec;
        --yellow-dark: #d4b65e;
        --bg:    #faf7f2;
        --white: #ffffff;
        --border:#e8dfd3;
        --text:  #2b1e16;
        --muted: #78675a;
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

    @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInDown { from { transform: translateY(-100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes countUp { from { opacity: 0; transform: scale(0.85); } to { opacity: 1; transform: scale(1); } }
    @keyframes floatLogo { 0%, 100% { transform: translateY(0px) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    .wrap { display: flex; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar {
        width: var(--sw); min-width: var(--sw); max-width: var(--sw);
        background: #3b2718;
        display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0;
        z-index: 50; overflow-y: auto; overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand {
        display: flex; align-items: center; gap: 11px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.07); flex-shrink: 0;
    }
    .s-logo {
        width: 36px; height: 36px; border-radius: 9px; object-fit: cover;
        border: 2px solid rgba(235,210,130,0.4); flex-shrink: 0;
        animation: floatLogo 3.2s ease-in-out infinite;
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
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
        padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68);
        text-decoration: none; font-size: 13px; font-weight: 500;
        margin-bottom: 2px; transition: background .15s, color .15s;
        white-space: nowrap; overflow: hidden;
    }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }
    .s-badge {
        font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 20px;
        background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.65); flex-shrink: 0;
    }
    .s-link.active .s-badge { background: rgba(0,0,0,0.12); color: #3b2718; }
    .s-badge.red { background: #fee2e2; color: #b91c1c; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }

    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border);
        padding: 10px 24px; min-height: 64px;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        position: sticky; top: 0; z-index: 40; min-width: 0;
        animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left {
        min-width: 0; flex-shrink: 1;
        display: flex; align-items: center; gap: 12px;
    }
    .tb-accent {
        width: 4px; height: 32px; border-radius: 4px;
        background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%);
        flex-shrink: 0;
    }
    .tb-title-group { min-width: 0; }
    .tb-eyebrow {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.08em; color: #9e7b24; margin-bottom: 1px;
    }
    .tb-left h2 {
        font-size: 16.5px; font-weight: 800; color: #3b2718;
        letter-spacing: -0.3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .tb-right { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }

    .date-widget {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-right: 14px;
        border-right: 1px solid var(--border);
        white-space: nowrap;
    }
    .date-cal {
        width: 32px;
        height: 32px;
        border-radius: 7px;
        background: #3b2718;
        color: #ebd282;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: -0.5px;
        flex-shrink: 0;
    }
    .date-text { line-height: 1.2; }
    .date-day { font-size: 11px; font-weight: 700; color: #9e7b24; text-transform: uppercase; letter-spacing: 0.04em; }
    .date-full { font-size: 12.5px; font-weight: 600; color: #3b2718; }
    .btn-primary {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--yellow); color: #3b2718; font-size: 12.5px; font-weight: 700;
        padding: 7px 13px; border-radius: 7px; border: none; cursor: pointer;
        text-decoration: none; white-space: nowrap; transition: background .15s, transform .1s; flex-shrink: 0;
    }
    .btn-primary:hover { background: #d4b65e; color: #3b2718; transform: translateY(-1px); }

    /* Profile */
    .profile-wrap { position: relative; flex-shrink: 0; }
    .profile-btn {
        display: flex; align-items: center; gap: 7px; background: none;
        border: 1px solid var(--border); border-radius: 8px; padding: 5px 10px 5px 5px;
        cursor: pointer; transition: border-color .15s, background .15s; white-space: nowrap;
    }
    .profile-btn:hover { border-color: var(--yellow); background: var(--yellow-bg); }
    .p-avatar {
        width: 28px; height: 28px; background: var(--yellow); border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #3b2718; flex-shrink: 0;
    }
    .p-name { font-size: 12.5px; font-weight: 600; color: var(--text); }
    .p-chevron { font-size: 10px; color: var(--muted); }
    .p-dropdown {
        position: absolute; top: calc(100% + 6px); right: 0; width: 210px;
        background: var(--white); border: 1px solid var(--border); border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.09); padding: 6px; opacity: 0; visibility: hidden;
        transform: translateY(-5px); transition: all .18s ease; z-index: 100;
    }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-info { padding: 10px; border-bottom: 1px solid #f3ece0; margin-bottom: 4px; }
    .p-info-name { font-size: 13px; font-weight: 700; }
    .p-info-email { font-size: 11.5px; color: var(--muted); margin-top: 1px; }
    .p-role {
        display: inline-block; margin-top: 5px; font-size: 10px; font-weight: 700;
        padding: 2px 6px; border-radius: 4px; background: #fcf3d6; color: #6b4f1d; text-transform: uppercase;
    }
    .p-item {
        display: flex; align-items: center; width: 100%; padding: 7px 10px;
        font-size: 12.5px; font-weight: 500; color: #4a3728; border-radius: 6px;
        background: none; border: none; cursor: pointer; text-align: left; text-decoration: none;
        transition: background .12s;
    }
    .p-item:hover { background: #f8f4ec; }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    /* KPI CARDS */
    .kpi-row {
        display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px; margin-bottom: 18px;
    }
    .kpi-item {
        min-width: 0;
        opacity: 0;
        animation: fadeUp 0.55s cubic-bezier(.22,1,.36,1) both;
    }
    .kpi-item:nth-child(1) { animation-delay: 0.2s; }
    .kpi-item:nth-child(2) { animation-delay: 0.3s; }
    .kpi-item:nth-child(3) { animation-delay: 0.4s; }

    .kpi {
        height: 100%;
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        padding: 18px 20px; position: relative; overflow: hidden; min-width: 0;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        transition: transform 0.24s cubic-bezier(.22, 1, .36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        cursor: default;
    }
    .kpi:hover {
        transform: translateY(-6px) scale(1.015);
        box-shadow: 0 16px 32px rgba(59, 39, 24, 0.13);
        border-color: var(--yellow);
    }

    .kpi-accent { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; border-radius: 11px 0 0 11px; }
    .kpi-accent.yellow { background: var(--yellow); }
    .kpi-accent.green  { background: #16a34a; }
    .kpi-accent.blue   { background: #8d6342; }

    .kpi-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
    .kpi-val { font-size: 26px; font-weight: 800; color: var(--text); letter-spacing: -0.6px; line-height: 1.1; word-break: break-word; animation: countUp 0.5s cubic-bezier(.22,1,.36,1) 0.45s both; }
    .kpi-val .unit { font-size: 14px; font-weight: 500; color: var(--muted); margin-left: 2px; }
    .kpi-sub { margin-top: 9px; font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }

    .chip { display: inline-block; font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 4px; white-space: nowrap; }
    .chip.green { background: #dcfce7; color: #15803d; }
    .chip.red   { background: #fee2e2; color: #b91c1c; }
    .chip.gray  { background: #f3ece0; color: #475569; }

    /* CARDS */
    .card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        margin-bottom: 18px; overflow: hidden; min-width: 0; opacity: 0;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both;
    }
    .card:nth-of-type(1) { animation-delay: 0.45s; }
    .card:nth-of-type(2) { animation-delay: 0.58s; }

    .card-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px; border-bottom: 1px solid var(--border);
    }
    .card-head h3 { font-size: 14px; font-weight: 700; color: var(--text); }
    .card-head p { font-size: 11.5px; color: var(--muted); margin-top: 2px; }
    .card-body { padding: 18px 20px; }

    /* TABLE */
    .tbl-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th {
        text-align: left; padding: 9px 14px; font-size: 10.5px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);
        background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .tbl tbody td { padding: 11px 14px; border-bottom: 1px solid #efe8dc; color: #4a3728; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:last-child td { border-bottom: none; }
    .tbl tbody tr:hover td { background: #fdf9ec; }

    .inv { font-weight: 700; color: var(--text); font-size: 12.5px; }
    .amount { font-weight: 700; color: var(--text); }

    .status-txt {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    @keyframes statusBlink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%      { opacity: 0.38; transform: scale(0.85); }
    }
    @keyframes statusRing {
        0%        { transform: scale(1); opacity: 0.65; }
        75%, 100% { transform: scale(2.3); opacity: 0; }
    }
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        position: relative;
        animation: statusBlink 1.5s ease-in-out infinite;
    }
    .status-dot::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: inherit;
        animation: statusRing 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
    }
    .status-txt.paid       { color: #15803d; }
    .status-txt.paid .status-dot       { background: #16a34a; }
    .status-txt.unpaid     { color: #b45309; }
    .status-txt.unpaid .status-dot     { background: #d97706; }
    .status-txt.processing { color: #1d4ed8; }
    .status-txt.processing .status-dot { background: #2563eb; }
    .status-txt.cancelled  { color: #dc2626; }
    .status-txt.cancelled .status-dot  { background: #dc2626; }

    .btn-see-all {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 13px;
        background: #fdf9ec;
        border: 1px solid #ebd282;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        color: #3b2718;
        text-decoration: none;
        white-space: nowrap;
        transition: background .15s, transform .12s;
    }
    .btn-see-all:hover {
        background: #ebd282;
        transform: translateY(-1px);
    }

    .inv-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 700;
        color: #3b2718;
        background: #f8f4ec;
        padding: 4px 8px;
        border-radius: 5px;
        border: 1px solid #e8dfd3;
    }

    .tbl tbody tr {
        transition: background .15s;
    }
    .tbl tbody tr:hover td:first-child {
        box-shadow: inset 3px 0 0 #ebd282;
    }

    .chart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        background: #fdfaf5;
        flex-wrap: wrap;
        gap: 14px;
    }
    .chart-title-wrap { display: flex; align-items: center; gap: 11px; }
    .chart-bar-icon {
        width: 4px;
        height: 30px;
        border-radius: 4px;
        background: linear-gradient(180deg, #ebd282 0%, #7c4d2b 100%);
    }
    .chart-title-wrap h3 { font-size: 15px; font-weight: 800; color: #3b2718; letter-spacing: -0.2px; }
    .chart-title-wrap p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .chart-metrics { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
    .cm-item { text-align: right; }
    .cm-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); }
    .cm-val { font-size: 15px; font-weight: 800; color: #3b2718; margin-top: 1px; }
    .cm-sep { width: 1px; height: 28px; background: var(--border); }

    .chart-legend-bar {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 18px;
        padding-bottom: 4px;
    }
    .cl-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 600;
        color: #4a3728;
    }
    .cl-swatch {
        width: 12px;
        height: 12px;
        border-radius: 3px;
        display: inline-block;
    }

    .empty-row td { text-align: center; color: var(--muted); padding: 32px !important; }

    .chart-box { height: 360px; position: relative; }

    @media (max-width: 1024px) { :root { --sw: 220px; } }
    @media (max-width: 860px) {
        :root { --sw: 0px; }
        .sidebar { display: none; }
        .main { margin-left: 0; }
        .kpi-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .topbar { padding: 0 14px; }
        .content { padding: 14px 14px 24px; }
        .date-widget { display: none; }
        .tb-eyebrow { display: none; }
        .kpi { padding: 14px 16px; }
        .kpi-val { font-size: 22px; }
        .chart-box { height: 230px; }
        .chart-metrics {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px !important;
            background: #faf7f2;
            border: 1px solid #efe8dc;
            border-radius: 8px;
            padding: 10px 12px;
        }
        .cm-sep { display: none; }
        .cm-item { text-align: left !important; }
        .cm-val { font-size: 13.5px; }
        .chart-legend-bar { gap: 14px; margin-bottom: 12px; }
        .tbl thead th { padding: 8px 10px; font-size: 10px; }
        .tbl tbody td { padding: 10px; font-size: 12px; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    @include('partials.admin_sidebar')

    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <div class="tb-accent"></div>
                <div class="tb-title-group">
                    <div class="tb-eyebrow">Ringkasan Operasional</div>
                    <h2>Dashboard Pabrik Tahu ADR</h2>
                </div>
            </div>

            <div class="tb-right">
                <div class="date-widget" title="Tanggal hari ini">
                    <div class="date-cal">{{ \Carbon\Carbon::now()->format('d') }}</div>
                    <div class="date-text">
                        <div class="date-day">{{ \Carbon\Carbon::now()->translatedFormat('l') }}</div>
                        <div class="date-full">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</div>
                    </div>
                </div>
                @include('partials.profile_dropdown')
            </div>
        </header>

        <div class="content">
            {{-- KPI --}}
            <div class="kpi-row">
                <div class="kpi-item">
                    <div class="kpi">
                        <div class="kpi-accent yellow"></div>
                        <div class="kpi-label">Penjualan Hari Ini</div>
                        <div class="kpi-val">Rp {{ number_format($salesToday, 0, ',', '.') }}</div>
                        <div class="kpi-sub">
                            <span class="chip green">{{ $transactionsToday }} pesanan</span>
                            Total transaksi daring hari ini
                        </div>
                    </div>
                </div>

                <div class="kpi-item">
                    <div class="kpi">
                        <div class="kpi-accent green"></div>
                        <div class="kpi-label">Pesanan Menunggu Konfirmasi</div>
                        <div class="kpi-val">
                            {{ number_format($pendingOnlineCount, 0, ',', '.') }}
                            <span class="unit">pesanan</span>
                        </div>
                        <div class="kpi-sub">
                            <span class="chip {{ $pendingOnlineCount > 0 ? 'red' : 'green' }}">
                                {{ $pendingOnlineCount > 0 ? 'Perlu Tindakan' : 'Semua Terproses' }}
                            </span>
                            Pesanan daring baru masuk
                        </div>
                    </div>
                </div>

                <div class="kpi-item">
                    <div class="kpi">
                        <div class="kpi-accent blue"></div>
                        <div class="kpi-label">Total Stok Tahu Siap Jual</div>
                        <div class="kpi-val">
                            {{ number_format($totalProductStock, 0, ',', '.') }}
                            <span class="unit">unit</span>
                        </div>
                        <div class="kpi-sub">
                            <span class="chip gray">{{ $counts['products'] }} varian produk</span>
                            Tahu siap dipasarkan
                        </div>
                    </div>
                </div>
            </div>

            {{-- CHART --}}
            <div class="card">
                <div class="chart-header">
                    <div class="chart-title-wrap">
                        <div class="chart-bar-icon"></div>
                        <div>
                            <h3>Tren Penjualan Daring Harian</h3>
                            <p>Grafik 7 hari terakhir</p>
                        </div>
                    </div>
                    <div class="chart-metrics">
                        <div class="cm-item">
                            <div class="cm-label">Omzet 7 Hari</div>
                            <div class="cm-val">Rp {{ number_format($weeklyOmzet, 0, ',', '.') }}</div>
                        </div>
                        <div class="cm-sep"></div>
                        <div class="cm-item">
                            <div class="cm-label">Total Penjualan</div>
                            <div class="cm-val">{{ $weeklyOrders }} transaksi</div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-legend-bar">
                        <div class="cl-item">
                            <span class="cl-swatch" style="background: #ebd282; border: 1px solid #d4b65e;"></span>
                            <span>Omzet (Rp)</span>
                        </div>
                        <div class="cl-item">
                            <span class="cl-swatch" style="background: #7c4d2b;"></span>
                            <span>Penjualan (Transaksi)</span>
                        </div>
                    </div>
                    <div class="chart-box">
                        <canvas id="mainChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- RECENT TRANSACTIONS (5 TERAKHIR) --}}
            <div class="card">
                <div class="chart-header">
                    <div class="chart-title-wrap">
                        <div class="chart-bar-icon"></div>
                        <div>
                            <h3>Transaksi Terbaru</h3>
                        </div>
                    </div>
                    <a href="{{ route('sales.index') }}" class="btn-see-all">
                        Lihat Semua →
                    </a>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan & Produk</th>
                                <th>Total Penjualan</th>
                                <th>Pembayaran</th>
                                <th>Status Pengiriman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td><span class="inv-code">{{ $sale->invoice_no }}</span></td>
                                <td style="color: #78675a; font-weight: 500;">{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</td>
                                <td>
                                    <div style="font-weight: 700; color: #2b1e16;">{{ $sale->customer ? $sale->customer->name : 'Pelanggan' }}</div>
                                    @if($sale->items->isNotEmpty())
                                        <div style="font-size: 11.5px; color: #7c4d2b; font-weight: 500; margin-top: 2px;">
                                            {{ $sale->items->map(fn($it) => ($it->product ? $it->product->name : 'Tahu') . ' · ' . number_format($it->qty, 0) . ' ' . ($it->product ? $it->product->unit : ''))->implode(', ') }}
                                        </div>
                                    @endif
                                </td>
                                <td><span class="amount" style="font-size: 13.5px; color: #3b2718;">Rp {{ number_format($sale->total, 0, ',', '.') }}</span></td>
                                <td>
                                    @php
                                        $payClass = match ($sale->payment_status) {
                                            'paid' => 'paid',
                                            'failed', 'expired' => 'cancelled',
                                            default => 'unpaid',
                                        };
                                    @endphp
                                    <span class="status-txt {{ $payClass }}">
                                        <span class="status-dot"></span>
                                        {{ $sale->payment_label }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $ship = $sale->shipping_status ?: 'waiting';
                                        $shipClass = match ($ship) {
                                            'delivered' => 'paid',
                                            'confirmed', 'packing', 'shipping' => 'processing',
                                            'rejected', 'cancelled' => 'cancelled',
                                            default => 'unpaid',
                                        };
                                    @endphp
                                    <span class="status-txt {{ $shipClass }}">
                                        <span class="status-dot"></span>
                                        {{ $sale->shipping_label }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="6">Belum ada data transaksi pesanan.</td>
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

    const labels = @json($dailyLabels);
    const sales  = @json($dailySales);
    const orders = @json($dailyOrdersCount);

    const ctx = document.getElementById('mainChart').getContext('2d');
    const isMobile = window.innerWidth <= 640;
    const maxSalesVal = Math.max(...sales, 0);
    const yMax = Math.max(250000, Math.ceil(maxSalesVal / 25000) * 25000);
    const yStep = isMobile
        ? Math.max(50000, Math.ceil(yMax / 5 / 25000) * 25000)
        : (yMax > 250000 ? Math.ceil(yMax / 10 / 25000) * 25000 : 25000);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Omzet (Rp)',
                    data: sales,
                    backgroundColor: '#ebd282',
                    borderColor: '#d4b65e',
                    borderWidth: 1,
                    borderRadius: { topLeft: 4, topRight: 4 },
                    borderSkipped: false,
                    barPercentage: 1.0,
                    categoryPercentage: isMobile ? 0.55 : 0.24,
                    maxBarThickness: 20,
                    yAxisID: 'y'
                },
                {
                    label: 'Penjualan (Transaksi)',
                    data: orders,
                    backgroundColor: '#7c4d2b',
                    borderColor: '#5c3d24',
                    borderWidth: 1,
                    borderRadius: { topLeft: 4, topRight: 4 },
                    borderSkipped: false,
                    barPercentage: 1.0,
                    categoryPercentage: isMobile ? 0.55 : 0.24,
                    maxBarThickness: 20,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            animation: { duration: 750, easing: 'easeOutQuart' },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    padding: 11,
                    backgroundColor: '#3b2718',
                    titleFont: { family: 'Inter', size: 12, weight: '700' },
                    bodyFont: { family: 'Inter', size: 12 },
                    cornerRadius: 8,
                    boxPadding: 5,
                    callbacks: {
                        label: function(ctx) {
                            if (ctx.dataset.yAxisID === 'y') {
                                return ' Omzet: Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID');
                            }
                            return ' Penjualan: ' + (ctx.parsed.y || 0) + ' transaksi';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: isMobile ? 10 : 11 }, color: '#78675a' }
                },
                y: {
                    type: 'linear',
                    position: 'left',
                    min: 0,
                    max: yMax,
                    grid: { color: '#efe8dc' },
                    ticks: {
                        stepSize: yStep,
                        padding: isMobile ? 4 : 8,
                        font: { family: 'Inter', size: isMobile ? 10 : 11 },
                        color: '#78675a',
                        callback: v => v >= 1e6 ? 'Rp ' + (v/1e6) + 'jt' : v >= 1e3 ? 'Rp ' + (v/1e3) + 'rb' : 'Rp 0'
                    }
                },
                y1: {
                    display: !isMobile,
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    suggestedMax: 10,
                    grid: { drawOnChartArea: false },
                    ticks: {
                        padding: 8,
                        font: { family: 'Inter', size: 11 },
                        color: '#78675a',
                        stepSize: 1,
                        callback: v => Number.isInteger(v) ? v + ' transaksi' : ''
                    }
                }
            }
        }
    });
});
</script>
@endpush
