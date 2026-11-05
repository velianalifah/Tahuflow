@extends('layouts.app')

@section('title', 'Riwayat Transaksi — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 256px;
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

    /* SIDEBAR */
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
        padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68);
        text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 2px;
        transition: background .15s, color .15s; white-space: nowrap; overflow: hidden;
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
    .tb-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--yellow); color: #3d2500; font-size: 12.5px;
        font-weight: 700; padding: 7px 13px; border-radius: 7px;
        border: none; cursor: pointer; text-decoration: none; white-space: nowrap;
    }
    .btn-primary:hover { background: var(--yellow-dark); color: #fff; }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    /* FILTER TABS & SEARCH */
    .filter-card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        padding: 14px 18px; margin-bottom: 18px; display: flex;
        justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;
        animation: fadeUp 0.4s ease both;
    }
    .filter-tabs { display: flex; gap: 6px; }
    .tab-btn {
        padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: 7px;
        text-decoration: none; color: #4b5563; border: 1px solid transparent;
        transition: all .15s;
    }
    .tab-btn:hover { background: #f3f4f6; }
    .tab-btn.active { background: var(--yellow-bg); border-color: var(--yellow); color: #7a5c1e; font-weight: 700; }

    .search-input {
        padding: 6.5px 12px; border: 1px solid var(--border); border-radius: 7px;
        font-size: 12.5px; outline: none; font-family: inherit; width: 220px;
    }
    .search-input:focus { border-color: var(--yellow); }

    /* CARD & TABLE */
    .card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        overflow: hidden; animation: fadeUp 0.5s ease both;
    }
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

    /* BADGES */
    .badge-type {
        display: inline-block; padding: 2px 7px; border-radius: 4px;
        font-size: 11px; font-weight: 700; text-transform: uppercase;
    }
    .badge-type.online  { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .badge-type.offline { background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; }

    .badge-status {
        display: inline-block; padding: 3px 9px; border-radius: 5px;
        font-size: 11.5px; font-weight: 700;
    }
    .badge-status.pending    { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.processing { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.completed  { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.cancelled  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .btn-action-sm {
        padding: 4px 9px; font-size: 11.5px; font-weight: 600; border-radius: 5px;
        border: 1px solid var(--border); background: var(--white); text-decoration: none;
        color: var(--text); cursor: pointer; display: inline-flex; align-items: center; gap: 4px;
    }
    .btn-action-sm:hover { background: #f3f4f6; }

    .select-status {
        padding: 3px 6px; font-size: 11px; font-weight: 600; border-radius: 5px;
        border: 1px solid var(--border); background: var(--white); outline: none;
    }

    .pagination-wrap {
        padding: 14px 18px; border-top: 1px solid var(--border);
        display: flex; justify-content: flex-end;
    }

    @media (max-width: 860px) {
        .sidebar { display: none; }
        .main { margin-left: 0; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="s-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="s-logo">
            <h1>Tahu<span>Flow</span></h1>
        </div>
        <nav class="s-nav">
            <div class="s-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="s-link">Dashboard</a>

            <div class="s-label">Kelola Produk</div>
            <a href="{{ route('products.index') }}" class="s-link">Stok Tahu Siap Jual</a>

            <div class="s-label">Transaksi</div>
            <a href="{{ route('sales.create') }}" class="s-link">Transaksi Baru (Kasir)</a>
            <a href="{{ route('sales.index') }}" class="s-link active">Riwayat Transaksi</a>

            <div class="s-label">Pelanggan</div>
            <a href="{{ route('customers.index') }}" class="s-link">Kelola Akun Pelanggan</a>

            <div class="s-label">Laporan</div>
            <a href="{{ route('reports.sales') }}" class="s-link">Laporan Penjualan</a>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Riwayat Transaksi (Online & Offline)</h2>
            </div>
            <div class="tb-right">
                <a href="{{ route('sales.create') }}" class="btn-primary">+ Transaksi Kasir</a>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div style="padding: 12px 16px; background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FILTER TABS & SEARCH --}}
            <div class="filter-card">
                <div class="filter-tabs">
                    <a href="{{ route('sales.index') }}" class="tab-btn {{ empty($type) ? 'active' : '' }}">
                        Semua Transaksi ({{ $totalSalesCount }})
                    </a>
                    <a href="{{ route('sales.index', ['type' => 'online']) }}" class="tab-btn {{ $type == 'online' ? 'active' : '' }}">
                        Pesanan Online ({{ $onlineOrdersCount }})
                        @if($pendingOrdersCount > 0)
                            <span style="background: #ef4444; color: #fff; font-size: 10px; padding: 1px 5px; border-radius: 10px; margin-left: 3px;">{{ $pendingOrdersCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('sales.index', ['type' => 'offline']) }}" class="tab-btn {{ $type == 'offline' ? 'active' : '' }}">
                        Kasir / Offline ({{ $offlineSalesCount }})
                    </a>
                </div>

                <form method="GET" action="{{ route('sales.index') }}" style="display: flex; gap: 8px;">
                    @if($type)
                        <input type="hidden" name="type" value="{{ $type }}">
                    @endif
                    <input type="text" name="search" class="search-input" placeholder="Cari invoice atau pembeli..." value="{{ $search }}">
                    <button type="submit" class="btn-action-sm">Cari</button>
                </form>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tipe</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total Penjualan</th>
                                <th>Status Pesanan</th>
                                <th>Kelola Status</th>
                                <th style="text-align: right;">Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $sale)
                            <tr>
                                <td><strong style="color: var(--text);">{{ $sale->invoice_no }}</strong></td>
                                <td>
                                    <span class="badge-type {{ $sale->type }}">
                                        {{ $sale->type == 'online' ? '🌐 Online' : '🏪 Offline' }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</td>
                                <td>
                                    <strong>{{ $sale->customer ? $sale->customer->name : 'Pembeli Umum' }}</strong>
                                    @if($sale->type == 'online' && $sale->delivery_address)
                                        <div style="font-size: 11px; color: var(--muted); max-width: 200px; white-space: normal; overflow: hidden; text-overflow: ellipsis;">
                                            📍 {{ $sale->delivery_address }}
                                        </div>
                                    @endif
                                </td>
                                <td><strong style="font-size: 13.5px;">Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></td>
                                <td>
                                    @php
                                        $s = $sale->status;
                                        $label = match($s) {
                                            'pending' => 'Menunggu Konfirmasi',
                                            'processing' => 'Sedang Diproses',
                                            'completed', 'paid' => 'Selesai',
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
                                <td>
                                    <form method="POST" action="{{ route('sales.updateStatus', $sale->id) }}" style="display: inline-block;">
                                        @csrf
                                        <select name="status" class="select-status" onchange="this.form.submit()">
                                            <option value="pending" {{ $sale->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="processing" {{ $sale->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                            <option value="completed" {{ in_array($sale->status, ['completed', 'paid']) ? 'selected' : '' }}>Selesai</option>
                                            <option value="cancelled" {{ $sale->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('sales.invoice', $sale->id) }}" target="_blank" class="btn-action-sm">
                                        📄 Invoice
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 36px; color: var(--muted);">Tidak ada transaksi yang cocok.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    {{ $sales->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

