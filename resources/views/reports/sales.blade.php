@extends('layouts.app')

@section('title', 'Laporan Penjualan — TahuFlow')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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

    /* ═══ ANIMATIONS ═══ */
    @keyframes slideInLeft {
        from { transform: translateX(-100%); opacity: 0; }
        to   { transform: translateX(0);     opacity: 1; }
    }
    @keyframes slideInDown {
        from { transform: translateY(-56px); opacity: 0; }
        to   { transform: translateY(0);     opacity: 1; }
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0);    }
    }
    @keyframes countUp {
        from { opacity: 0; transform: scale(0.82); }
        to   { opacity: 1; transform: scale(1);    }
    }
    @keyframes floatLogo {
        0%, 100% { transform: translateY(0px) rotate(-2deg); }
        50%       { transform: translateY(-7px) rotate(2deg); }
    }
    @keyframes shimmerRow {
        0%   { background-position: -600px 0; }
        100% { background-position: 600px 0; }
    }

    /* ═══ LAYOUT ═══ */
    .wrap { display: flex; min-height: 100vh; }

    /* ═══ SIDEBAR ═══ */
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
        border-bottom: 1px solid rgba(255,255,255,0.07);
        flex-shrink: 0;
    }
    .s-logo {
        width: 36px; height: 36px; border-radius: 9px;
        object-fit: cover; border: 2px solid rgba(235,210,130,0.4); flex-shrink: 0;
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
        font-size: 11px; font-weight: 700; padding: 1px 7px;
        border-radius: 20px; background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.65); flex-shrink: 0;
    }
    .s-link.active .s-badge { background: rgba(0,0,0,0.12); color: #3b2718; }

    /* ═══ MAIN ═══ */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }

    /* ═══ TOPBAR ═══ */
    .topbar {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 10px 24px; min-height: 64px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; position: sticky; top: 0; z-index: 40; min-width: 0;
        animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left { min-width: 0; flex-shrink: 1; display: flex; align-items: center; gap: 12px; }
    .tb-accent { width: 4px; height: 32px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%); flex-shrink: 0; }
    .tb-title-group { min-width: 0; }
    .tb-eyebrow { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #9e7b24; margin-bottom: 1px; }
    .tb-left h2 {
        font-size: 16.5px; font-weight: 800; color: #3b2718;
        letter-spacing: -0.3px; white-space: nowrap;
        overflow: hidden; text-overflow: ellipsis;
    }
    .tb-right { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
    .date-widget { display: flex; align-items: center; gap: 9px; padding-right: 14px; border-right: 1px solid var(--border); white-space: nowrap; }
    .date-cal { width: 32px; height: 32px; border-radius: 7px; background: #3b2718; color: #ebd282; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; letter-spacing: -0.5px; flex-shrink: 0; }
    .date-text { line-height: 1.2; }
    .date-day { font-size: 11px; font-weight: 700; color: #9e7b24; text-transform: uppercase; letter-spacing: 0.04em; }
    .date-full { font-size: 12.5px; font-weight: 600; color: #3b2718; }

    .btn-export {
        display: inline-flex; align-items: center; gap: 5px;
        background: #dc2626; color: #fff;
        font-size: 12.5px; font-weight: 700;
        padding: 7px 13px; border-radius: 7px; border: none;
        cursor: pointer; text-decoration: none; white-space: nowrap;
        transition: background .15s, transform .1s;
        position: relative; overflow: hidden;
    }
    .btn-export::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,0.18) 50%, transparent 60%);
        background-size: 200% 100%;
        background-position: -200% 0;
    }
    .btn-export:hover::after { background-position: 200% 0; transition: background-position 0.5s ease; }
    .btn-export:hover { background: #b91c1c; transform: translateY(-1px); }

    /* Profile */
    .profile-wrap { position: relative; flex-shrink: 0; }
    .profile-btn {
        display: flex; align-items: center; gap: 7px; background: none;
        border: 1px solid var(--border); border-radius: 8px;
        padding: 5px 10px 5px 5px; cursor: pointer;
        transition: border-color .15s, background .15s; white-space: nowrap;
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
        background: var(--white); border: 1px solid var(--border);
        border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.09);
        padding: 6px; opacity: 0; visibility: hidden;
        transform: translateY(-5px); transition: all .18s ease; z-index: 100;
    }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-info { padding: 10px; border-bottom: 1px solid #f3ece0; margin-bottom: 4px; }
    .p-info-name  { font-size: 13px; font-weight: 700; }
    .p-info-email { font-size: 11.5px; color: var(--muted); margin-top: 1px; }
    .p-role {
        display: inline-block; margin-top: 5px; font-size: 10px; font-weight: 700;
        padding: 2px 6px; border-radius: 4px; background: #fef3c7; color: #92400e; text-transform: uppercase;
    }
    .p-item {
        display: flex; align-items: center; width: 100%; padding: 7px 10px;
        font-size: 12.5px; font-weight: 500; color: #4a3728; border-radius: 6px;
        background: none; border: none; cursor: pointer; text-align: left; transition: background .12s;
    }
    .p-item:hover { background: #f8f4ec; }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    /* ═══ CONTENT ═══ */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    /* Filter bar */
    .filter-bar {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 11px; padding: 12px 18px; margin-bottom: 16px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; flex-wrap: wrap; min-width: 0;
        opacity: 0;
        animation: fadeUp 0.5s cubic-bezier(.22,1,.36,1) 0.15s both;
    }
    .filter-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .f-group { display: flex; align-items: center; gap: 7px; }
    .f-group label { font-size: 12.5px; font-weight: 600; color: #4a3728; white-space: nowrap; }
    .f-input {
        padding: 6px 10px; border: 1px solid var(--border); border-radius: 7px;
        font-size: 12.5px; font-family: inherit; color: var(--text);
        background: var(--white); outline: none; transition: border-color .15s, box-shadow .15s;
    }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235,210,130,0.12); }
    .btn-filter {
        padding: 6.5px 13px; background: var(--yellow); color: #3b2718;
        border: none; border-radius: 7px; font-size: 12.5px; font-weight: 700;
        font-family: inherit; cursor: pointer; transition: background .15s; white-space: nowrap;
    }
    .btn-filter:hover { background: #d4b65e; color: #3b2718; }
    .filter-count { font-size: 12.5px; color: var(--muted); white-space: nowrap; }
    .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange {
        background: #3b2718 !important; border-color: #3b2718 !important; color: #ebd282 !important;
    }
    .flatpickr-day.today { border-color: #ebd282 !important; }
    .flatpickr-calendar { font-size: 12px !important; width: 296px !important; padding: 6px 8px 8px !important; margin-top: 6px !important; border-radius: 10px !important; box-shadow: 0 10px 26px rgba(43, 30, 22, 0.14) !important; border: 1px solid var(--border) !important; }
    .flatpickr-months { margin-bottom: 4px !important; }
    .flatpickr-days, .dayContainer { width: 100% !important; min-width: 100% !important; max-width: 100% !important; }
    .flatpickr-current-month { font-size: 13px !important; padding-top: 6px !important; }
    .flatpickr-monthDropdown-months, .numInput.cur-year { font-size: 13px !important; font-weight: 700 !important; color: #3b2718 !important; }
    .flatpickr-monthDropdown-months option { font-size: 12px !important; }
    span.flatpickr-weekday { font-size: 11px !important; color: var(--muted) !important; }
    .flatpickr-day { font-size: 12px !important; height: 32px !important; line-height: 32px !important; max-width: 36px !important; }

    /* Stat cards — hanya 2 (omzet & jumlah transaksi) */
    .stat-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px; margin-bottom: 16px;
    }
    .stat-item { min-width: 0; opacity: 0; animation: fadeUp 0.55s cubic-bezier(.22,1,.36,1) both; }
    .stat-item:nth-child(1) { animation-delay: 0.2s; }
    .stat-item:nth-child(2) { animation-delay: 0.32s; }
    .stat {
        height: 100%;
        background: var(--white); border: 1px solid var(--border);
        border-radius: 11px; padding: 18px 20px; min-width: 0;
        position: relative; overflow: hidden;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        transition: transform 0.24s cubic-bezier(.22, 1, .36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        cursor: default;
    }
    .stat:hover {
        transform: translateY(-6px) scale(1.015);
        box-shadow: 0 16px 32px rgba(59, 39, 24, 0.13);
        border-color: var(--yellow);
    }

    .stat-accent {
        position: absolute; left: 0; top: 0; bottom: 0;
        width: 4px; border-radius: 11px 0 0 11px;
    }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.blue   { background: #8d6342; }

    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
    .stat-val {
        font-size: 26px; font-weight: 800; color: var(--text);
        letter-spacing: -0.6px; word-break: break-word;
        animation: countUp 0.5s cubic-bezier(.22,1,.36,1) 0.5s both;
    }
    .stat-val .unit { font-size: 14px; font-weight: 500; color: var(--muted); margin-left: 2px; }

    /* Table card */
    .card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 11px; overflow: hidden; min-width: 0;
        opacity: 0; box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) 0.45s both;
    }
    .card-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 22px; border-bottom: 1px solid var(--border);
        background: #fdfaf5; flex-wrap: wrap; gap: 12px;
    }
    .card-title-wrap { display: flex; align-items: center; gap: 11px; }
    .card-bar-icon { width: 4px; height: 26px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #7c4d2b 100%); flex-shrink: 0; }
    .card-head h3 { font-size: 15px; font-weight: 800; color: #3b2718; letter-spacing: -0.2px; }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .tbl-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }

    .tbl thead th {
        text-align: left; padding: 9px 14px;
        font-size: 10.5px; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.05em; color: var(--muted);
        background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .tbl tbody td {
        padding: 11px 14px; border-bottom: 1px solid #efe8dc;
        color: #4a3728; vertical-align: middle; white-space: nowrap;
    }
    .tbl tbody td:nth-child(3) { white-space: normal; min-width: 130px; }
    .tbl tbody tr:last-child td { border-bottom: none; }

    /* Row hover dengan efek shimmer */
    .tbl tbody tr {
        transition: background .15s;
    }
    .tbl tbody tr:hover td {
        background: #fdf9ec;
    }
    .tbl tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 #ebd282; }
    .inv-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px; font-weight: 700; color: #3b2718;
        background: #f8f4ec; padding: 4px 8px; border-radius: 5px;
        border: 1px solid #e8dfd3; display: inline-block;
    }
    @keyframes statusBlink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%      { opacity: 0.38; transform: scale(0.85); }
    }
    @keyframes statusRing {
        0%        { transform: scale(1); opacity: 0.65; }
        75%, 100% { transform: scale(2.3); opacity: 0; }
    }
    .status-txt { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; white-space: nowrap; }
    .status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; flex-shrink: 0; position: relative; animation: statusBlink 1.5s ease-in-out infinite; }
    .status-dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: inherit; animation: statusRing 1.5s cubic-bezier(0, 0, 0.2, 1) infinite; }
    .status-txt.paid       { color: #15803d; }
    .status-txt.paid .status-dot       { background: #16a34a; }
    .status-txt.packing    { color: #b45309; }
    .status-txt.packing .status-dot    { background: #d97706; }
    .status-txt.shipping   { color: #1d4ed8; }
    .status-txt.shipping .status-dot   { background: #2563eb; }
    .status-txt.delivered  { color: #15803d; }
    .status-txt.delivered .status-dot  { background: #16a34a; }

    /* Stagger row animation */
    .tbl tbody tr {
        opacity: 0;
        animation: fadeUp 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    @for ($i = 1; $i <= 15; $i++)
        .tbl tbody tr:nth-child({{ $i }}) { animation-delay: {{ 0.6 + ($i * 0.04) }}s; }
    @endfor

    .inv { font-weight: 700; color: var(--text); font-size: 12.5px; }
    .amount { font-weight: 700; color: var(--text); }

    .badge {
        display: inline-block; padding: 3px 9px; border-radius: 5px;
        font-size: 11.5px; font-weight: 600; white-space: nowrap;
    }
    .badge.paid    { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge.partial { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge.unpaid  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .empty-row td { text-align: center; color: var(--muted); padding: 40px !important; font-size: 13px; }

    .pagination-wrap {
        padding: 14px 18px; border-top: 1px solid var(--border);
        display: flex; justify-content: flex-end;
    }

    .mob-rep-list { display: none; padding: 12px; flex-direction: column; gap: 10px; }
    .mob-rep-card {
        background: #ffffff; border: 1px solid var(--border); border-radius: 10px;
        padding: 12px 13px; display: flex; flex-direction: column; gap: 8px;
        box-shadow: 0 1px 4px rgba(59, 39, 24, 0.04);
    }
    .mob-rep-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .mob-rep-cust { font-size: 13px; font-weight: 700; color: var(--text); min-width: 0; }
    .mob-rep-amt { font-size: 13.5px; font-weight: 800; color: #3b2718; white-space: nowrap; flex-shrink: 0; }

    @media (max-width: 1024px) { :root { --sw: 220px; } }
    @media (max-width: 860px) {
        :root { --sw: 0px; }
        .sidebar { display: none; }
        .main { margin-left: 0; }
        .stat-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .topbar { padding: 0 14px; }
        .content { padding: 14px 14px 24px; }
        .date-widget { display: none; }
        .tb-eyebrow { display: none; }
        .stat { padding: 14px 16px; }
        .stat-val { font-size: 21px; }
        .card-head .btn-export { width: 100%; justify-content: center; }
        .tbl-wrap { display: none; }
        .mob-rep-list { display: flex; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    @include('partials.admin_sidebar')

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <div class="tb-accent"></div>
                <div class="tb-title-group">
                    <div class="tb-eyebrow">Laporan &amp; Rekapitulasi</div>
                    <h2>Laporan Penjualan</h2>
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

            {{-- Filter --}}
            <div class="filter-bar">
                <form class="filter-form" method="GET" action="{{ route('reports.sales') }}">
                    <div class="f-group">
                        <label for="start_date">Dari</label>
                        <input type="text" id="start_date" name="start_date" class="f-input" value="{{ $startDate }}" readonly>
                    </div>
                    <div class="f-group">
                        <label for="end_date">Sampai</label>
                        <input type="text" id="end_date" name="end_date" class="f-input" value="{{ $endDate }}" readonly>
                    </div>
                    <button type="submit" class="btn-filter">Terapkan</button>
                </form>
            </div>

            {{-- Stats — 2 cards saja, tanpa piutang --}}
            <div class="stat-row">
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent yellow"></div>
                        <div class="stat-label">Total Omzet Penjualan</div>
                        <div class="stat-val">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent blue"></div>
                        <div class="stat-label">Jumlah Transaksi</div>
                        <div class="stat-val">{{ $totalTransactions }} <span class="unit">transaksi</span></div>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="card">
                <div class="card-head">
                    <div class="card-title-wrap">
                        <div class="card-bar-icon"></div>
                        <div>
                            <h3>Rincian Transaksi Penjualan</h3>
                            <p>Menampilkan pesanan berstatus Sedang Dikemas, Dalam Pengiriman, dan Telah Dikirim.</p>
                        </div>
                    </div>
                    <a href="{{ route('reports.sales.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                       class="btn-export">
                        Export PDF
                    </a>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total (Rp)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                            @php
                                $shipCls = in_array($sale->shipping_status, ['packing', 'shipping', 'delivered'], true)
                                    ? $sale->shipping_status
                                    : 'packing';
                            @endphp
                            <tr>
                                <td><span class="inv-code">{{ $sale->invoice_no }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</td>
                                <td><strong>{{ $sale->customer ? $sale->customer->name : 'Pelanggan' }}</strong></td>
                                <td><span class="amount">Rp {{ number_format($sale->total, 0, ',', '.') }}</span></td>
                                <td>
                                    <span class="status-txt {{ $shipCls }}">
                                        <span class="status-dot"></span>
                                        {{ $sale->shipping_label }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="5">Tidak ada transaksi dalam rentang tanggal ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mob-rep-list">
                    @forelse($sales as $sale)
                    @php
                        $shipCls = in_array($sale->shipping_status, ['packing', 'shipping', 'delivered'], true)
                            ? $sale->shipping_status
                            : 'packing';
                    @endphp
                    <div class="mob-rep-card">
                        <div class="mob-rep-row">
                            <span class="inv-code">{{ $sale->invoice_no }}</span>
                            <span style="font-size: 11.5px; color: var(--muted);">{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</span>
                        </div>
                        <div class="mob-rep-row">
                            <span class="mob-rep-cust">{{ $sale->customer ? $sale->customer->name : 'Pelanggan' }}</span>
                            <span class="mob-rep-amt">Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="status-txt {{ $shipCls }}">
                                <span class="status-dot"></span>
                                {{ $sale->shipping_label }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 28px; color: var(--muted); font-size: 13px;">Tidak ada transaksi dalam rentang tanggal ini.</div>
                    @endforelse
                </div>

                <div class="pagination-wrap">
                    {{ $sales->links() }}
                </div>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) wrap.classList.remove('open'); });

    const commonOpts = {
        locale: 'id',
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        minDate: '{{ $minDate }}',
        maxDate: '{{ $maxDate }}',
        allowInput: false,
    };
    flatpickr('#start_date', commonOpts);
    flatpickr('#end_date', commonOpts);
});
</script>
@endpush
