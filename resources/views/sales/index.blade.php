@extends('layouts.app')

@section('title', 'Transaksi Terbaru — TahuFlow')

@push('styles')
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
        background: var(--bg); color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh; overflow-x: hidden;
    }

    @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInDown { from { transform: translateY(-56px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floatLogo { 0%, 100% { transform: translateY(0px) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    .wrap { display: flex; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar {
        width: var(--sw); min-width: var(--sw); max-width: var(--sw);
        background: #3b2718; display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0; z-index: 50;
        overflow-y: auto; overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); flex-shrink: 0; }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(235,210,130,0.4); flex-shrink: 0; animation: floatLogo 3.2s ease-in-out infinite; box-shadow: 0 4px 10px rgba(0,0,0,0.18); }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; letter-spacing: -0.3px; white-space: nowrap; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; white-space: nowrap; }
    .s-link { display: flex; align-items: center; justify-content: space-between; padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 2px; transition: background .15s, color .15s; white-space: nowrap; overflow: hidden; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }
    .s-badge { font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 20px; background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.65); flex-shrink: 0; }
    .s-link.active .s-badge { background: rgba(0,0,0,0.12); color: #3b2718; }
    .s-badge.red { background: #fee2e2; color: #b91c1c; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border); padding: 0 24px; height: 56px;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        position: sticky; top: 0; z-index: 40; animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left h2 { font-size: 15px; font-weight: 700; color: var(--text); }
    .tb-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

    /* PROFILE DROPDOWN */
    .profile-wrap { position: relative; flex-shrink: 0; }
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

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    .filter-card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        padding: 14px 18px; margin-bottom: 18px; display: flex;
        justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;
        animation: fadeUp 0.4s ease both;
    }
    .filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .tab-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        padding: 7px 13px; font-size: 12.5px; font-weight: 600; border-radius: 999px;
        text-decoration: none; color: #5c4033; background: #faf6ee; border: 1px solid #e8dfd3;
        transition: all .16s ease;
    }
    .tab-btn:hover { background: #f3ece0; border-color: #d6c7b2; }
    .tab-btn.active {
        background: #3b2718; border-color: #3b2718; color: #ebd282; font-weight: 700;
        box-shadow: 0 3px 10px rgba(59, 39, 24, 0.14);
    }
    .tab-cnt {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 20px; height: 18px; padding: 0 5px; border-radius: 999px;
        font-size: 11px; font-weight: 700; background: rgba(59, 39, 24, 0.08); color: #5c4033;
    }
    .tab-btn.active .tab-cnt {
        background: rgba(235, 210, 130, 0.22); color: #ebd282;
    }

    .search-form { display: flex; align-items: center; gap: 8px; }
    .search-input {
        height: 36px; padding: 0 12px; border: 1px solid var(--border); border-radius: 8px;
        font-size: 12.5px; outline: none; font-family: inherit; width: 260px; background: #fffdf9;
        transition: border-color .15s, box-shadow .15s;
    }
    .search-input:focus { border-color: #b45309; box-shadow: 0 0 0 3px rgba(235, 210, 130, 0.25); background: #fff; }
    .btn-search-icon {
        width: 36px; height: 36px; flex-shrink: 0; border-radius: 8px;
        border: 1px solid #d9b85b; background: var(--yellow); color: #3b2718;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: transform .12s, background .15s;
    }
    .btn-search-icon:hover { background: #e2c56e; transform: translateY(-1px); }

    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; overflow: hidden; animation: fadeUp 0.5s ease both; }
    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th { text-align: left; padding: 10px 14px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap; }
    .tbl tbody td { padding: 12px 14px; border-bottom: 1px solid #efe8dc; color: #4a3728; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:hover td { background: #fdf9ec; }

    .badge-status { display: inline-block; padding: 3px 9px; border-radius: 5px; font-size: 11.5px; font-weight: 700; }
    .badge-status.waiting    { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.confirmed,
    .badge-status.packing,
    .badge-status.shipping   { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.delivered,
    .badge-status.paid       { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.rejected,
    .badge-status.cancelled  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
    .badge-status.unpaid     { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

    .btn-action-sm {
        padding: 4px 9px; font-size: 11.5px; font-weight: 600; border-radius: 5px;
        border: 1px solid var(--border); background: var(--white); text-decoration: none;
        color: var(--text); cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
    }
    .btn-action-sm:hover { background: #efe8dc; }
    .btn-action-sm.danger { color: #b91c1c; border-color: #fca5a5; }
    .btn-action-sm.danger:hover { background: #fef2f2; }

    /* KONFIRMASI PESANAN (CENTANG & SILANG) */
    .confirm-actions { display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .btn-icon-act {
        width: 28px; height: 28px; border-radius: 7px; border: 1px solid transparent;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: transform .12s, box-shadow .15s, background .15s;
    }
    .btn-icon-act:hover { transform: translateY(-1px); box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1); }
    .btn-icon-act.approve { background: #dcfce7; color: #15803d; border-color: #86efac; }
    .btn-icon-act.approve:hover { background: #bbf7d0; }
    .btn-icon-act.reject { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }
    .btn-icon-act.reject:hover { background: #fecaca; }

    .pagination-wrap { padding: 14px 18px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; }
    .tb-left { display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1; }
    .tb-left h2 { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .mob-sales-list { display: none; padding: 12px; flex-direction: column; gap: 10px; }
    .mob-sale-card {
        background: #ffffff; border: 1px solid var(--border); border-radius: 10px;
        padding: 13px 14px; display: flex; flex-direction: column; gap: 8px;
        box-shadow: 0 1px 4px rgba(59, 39, 24, 0.04);
    }
    .mob-sale-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-bottom: 8px; border-bottom: 1px solid #f3ece0; }
    .mob-sale-inv { font-size: 12px; font-weight: 800; color: var(--text); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
    .mob-sale-date { font-size: 11px; color: var(--muted); margin-top: 1px; }
    .mob-sale-cust { font-size: 13px; font-weight: 700; color: var(--text); }
    .mob-sale-addr {
        font-size: 11.5px; color: var(--muted); line-height: 1.35; margin-top: 2px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .mob-sale-mid {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 7px 0; border-top: 1px dashed #efe8dc; border-bottom: 1px dashed #efe8dc;
    }
    .mob-sale-price { font-size: 13.5px; font-weight: 800; color: #3b2718; white-space: nowrap; flex-shrink: 0; }
    .mob-sale-foot { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; }

    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } }
    @media (max-width: 720px) {
        .filter-card { padding: 12px; gap: 10px; }
        .filter-tabs {
            display: grid; grid-template-columns: 1fr 1fr; width: 100%; gap: 7px;
        }
        .tab-btn {
            white-space: nowrap; justify-content: space-between; font-size: 11.5px;
            padding: 8px 10px; border-radius: 9px; min-width: 0;
        }
        .search-form { width: 100%; }
        .search-input { width: 100% !important; flex: 1; min-width: 0; height: 38px; }
        .btn-search-icon { width: 38px; height: 38px; }
        .tbl-wrap { display: none; }
        .mob-sales-list { display: flex; }
        .select-status { width: 100%; padding: 7px 9px; font-size: 12px; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    @include('partials.admin_sidebar')

    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Transaksi Terbaru & Pesanan Daring</h2>
            </div>
            <div class="tb-right">
                @include('partials.profile_dropdown')
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="filter-card">
                <div class="filter-tabs">
                    <a href="{{ route('sales.index') }}" class="tab-btn {{ empty($shippingStatus) && empty($paymentStatus) ? 'active' : '' }}">
                        <span>Semua</span>
                        <span class="tab-cnt">{{ $totalSalesCount }}</span>
                    </a>
                    <a href="{{ route('sales.index', ['shipping_status' => 'waiting']) }}" class="tab-btn {{ $shippingStatus == 'waiting' ? 'active' : '' }}">
                        <span>Menunggu</span>
                        <span class="tab-cnt">{{ $waitingConfirmCount }}</span>
                    </a>
                    <a href="{{ route('sales.index', ['payment_status' => 'paid']) }}" class="tab-btn {{ $paymentStatus == 'paid' ? 'active' : '' }}">
                        <span>Sudah Dibayar</span>
                        <span class="tab-cnt">{{ $paidCount }}</span>
                    </a>
                    <a href="{{ route('sales.index', ['shipping_status' => 'shipping']) }}" class="tab-btn {{ $shippingStatus == 'shipping' ? 'active' : '' }}">
                        <span>Dikirim</span>
                        <span class="tab-cnt">{{ $shippingCount }}</span>
                    </a>
                </div>

                <form method="GET" action="{{ route('sales.index') }}" class="search-form">
                    <input type="text" name="search" class="search-input" placeholder="Masukkan no. invoice atau nama pelanggan" value="{{ $search }}">
                    <button type="submit" class="btn-search-icon" title="Cari Pesanan" aria-label="Cari">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="card">
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice & Tanggal</th>
                                <th>Pelanggan & Alamat</th>
                                <th>Detail Produk</th>
                                <th>Total & Transfer Bank</th>
                                <th>Status Pesanan</th>
                                <th style="text-align: center;">Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                            <tr>
                                <td>
                                    <strong style="color: var(--text);">{{ $sale->invoice_no }}</strong>
                                    <div style="font-size: 11px; color: var(--muted);">{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</div>
                                </td>
                                <td>
                                    <strong>{{ $sale->customer ? $sale->customer->name : 'Pelanggan' }}</strong>
                                    @if($sale->delivery_address)
                                        <div style="font-size: 11px; color: var(--muted); max-width: 190px; white-space: normal;">
                                            {{ $sale->delivery_address }}
                                        </div>
                                    @endif
                                </td>
                                <td style="white-space: nowrap;">
                                    @foreach($sale->items as $it)
                                        @php
                                            $pName = $it->product ? $it->product->name : 'Tahu';
                                            $pUnit = $it->product ? $it->product->unit : '';
                                            $isKuning = stripos($pName, 'kuning') !== false;
                                        @endphp
                                        <div style="display: flex; align-items: center; gap: 7px; margin-bottom: {{ $loop->last ? '0' : '5px' }}; font-size: 12.5px; white-space: nowrap;">
                                            <span style="width: 9px; height: 9px; border-radius: 2.5px; flex-shrink: 0; {{ $isKuning ? 'background:#ebd282;border:1.5px solid #b8942e;' : 'background:#f5efe2;border:1.5px solid #c5b49b;' }}"></span>
                                            <span style="font-weight: 700; color: var(--text);">{{ $pName }}</span>
                                            <span style="color: var(--muted); font-size: 12px;">({{ number_format($it->qty, 0, ',', '.') }}{{ $pUnit ? ' ' . $pUnit : '' }})</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    <strong style="font-size: 13.5px;">Rp {{ number_format($sale->total, 0, ',', '.') }}</strong>
                                    <div style="margin-top: 3px;">
                                        <span class="badge-status {{ $sale->payment_status === 'paid' ? 'paid' : 'unpaid' }}">
                                            {{ $sale->payment_label }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @php $curSt = $sale->shipping_status ?: 'waiting'; @endphp
                                    @if($curSt === 'waiting')
                                        <div class="confirm-actions">
                                            <span class="badge-status waiting">{{ $sale->shipping_label }}</span>
                                            <button type="button" class="btn-icon-act approve" title="Konfirmasi Pesanan" onclick="submitStatusDirect({{ $sale->id }}, 'confirmed')">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                            </button>
                                            <button type="button" class="btn-icon-act reject" title="Tolak Pesanan" onclick="submitStatusDirect({{ $sale->id }}, 'rejected', '{{ $sale->invoice_no }}')">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                            </button>
                                        </div>
                                    @else
                                        <span class="badge-status {{ $curSt }}">
                                            {{ $sale->shipping_label }}
                                        </span>
                                    @endif

                                    @if($sale->tracking_estimate)
                                        <div style="font-size: 11px; color: var(--muted); max-width: 210px; white-space: normal; margin-top: 4px;">
                                            {{ $sale->tracking_estimate }}
                                        </div>
                                    @endif
                                    @if($sale->rejection_reason && $sale->shipping_status === 'rejected')
                                        <div style="font-size: 11px; color: #b91c1c; max-width: 190px; white-space: normal; margin-top: 2px;">
                                            Alasan: {{ $sale->rejection_reason }}
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <a href="{{ route('sales.invoice', $sale->id) }}" target="_blank" class="btn-action-sm">Lihat</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 36px; color: var(--muted);">Tidak ada transaksi yang cocok.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mob-sales-list">
                    @forelse($sales as $sale)
                    <div class="mob-sale-card">
                        <div class="mob-sale-top">
                            <div>
                                <div class="mob-sale-inv">{{ $sale->invoice_no }}</div>
                                <div class="mob-sale-date">{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</div>
                            </div>
                            <a href="{{ route('sales.invoice', $sale->id) }}" target="_blank" class="btn-action-sm">Lihat</a>
                        </div>

                        <div>
                            <div class="mob-sale-cust">{{ $sale->customer ? $sale->customer->name : 'Pelanggan' }}</div>
                            @if($sale->delivery_address)
                                <div class="mob-sale-addr">{{ $sale->delivery_address }}</div>
                            @endif
                        </div>

                        <div class="mob-sale-mid">
                            <div style="min-width: 0;">
                                @foreach($sale->items as $it)
                                    @php
                                        $pName = $it->product ? $it->product->name : 'Tahu';
                                        $pUnit = $it->product ? $it->product->unit : '';
                                        $isKuning = stripos($pName, 'kuning') !== false;
                                    @endphp
                                    <div style="display: flex; align-items: center; gap: 6px; font-size: 12px;">
                                        <span style="width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; {{ $isKuning ? 'background:#ebd282;border:1px solid #b8942e;' : 'background:#f5efe2;border:1px solid #c5b49b;' }}"></span>
                                        <strong style="color: var(--text);">{{ $pName }}</strong>
                                        <span style="color: var(--muted);">({{ number_format($it->qty, 0, ',', '.') }}{{ $pUnit ? ' ' . $pUnit : '' }})</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mob-sale-price">Rp {{ number_format($sale->total, 0, ',', '.') }}</div>
                        </div>

                        <div class="mob-sale-foot">
                            @php $curSt = $sale->shipping_status ?: 'waiting'; @endphp
                            @if($curSt === 'waiting')
                                <div class="confirm-actions">
                                    <span class="badge-status waiting">{{ $sale->shipping_label }}</span>
                                    <button type="button" class="btn-icon-act approve" title="Konfirmasi Pesanan" onclick="submitStatusDirect({{ $sale->id }}, 'confirmed')">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </button>
                                    <button type="button" class="btn-icon-act reject" title="Tolak Pesanan" onclick="submitStatusDirect({{ $sale->id }}, 'rejected', '{{ $sale->invoice_no }}')">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    </button>
                                </div>
                            @else
                                <span class="badge-status {{ $curSt }}">{{ $sale->shipping_label }}</span>
                            @endif

                            <span style="font-size: 11px; font-weight: 600; color: {{ $sale->payment_status === 'paid' ? '#15803d' : '#b45309' }};">
                                {{ $sale->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                @if($sale->tracking_estimate)
                                    • <span style="color: var(--muted); font-weight: 500;">{{ $sale->tracking_estimate }}</span>
                                @endif
                            </span>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 28px; color: var(--muted); font-size: 13px;">Tidak ada transaksi yang cocok.</div>
                    @endforelse
                </div>

                <div class="pagination-wrap">
                    {{ $sales->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
<form id="statusUpdateForm" method="POST" action="" style="display: none;">
    @csrf
    <input type="hidden" name="shipping_status" id="statusUpdateInput" value="">
</form>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) wrap.classList.remove('open'); });
});

function submitStatusDirect(saleId, newStatus, invoiceNo = '') {
    if (newStatus === 'rejected' && !confirm('Tolak pesanan ' + invoiceNo + '?')) {
        return;
    }
    const form = document.getElementById('statusUpdateForm');
    form.action = '/transaksi/' + saleId + '/status';
    document.getElementById('statusUpdateInput').value = newStatus;
    form.submit();
}
</script>
@endpush
