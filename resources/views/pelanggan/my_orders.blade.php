@extends('layouts.app')

@section('title', 'Pesanan Saya — TahuFlow')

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
    .btn-new-order {
        padding: 7px 14px; background: var(--yellow); color: #2a1c00; font-weight: 700;
        font-size: 12.5px; border-radius: 7px; text-decoration: none;
    }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    .card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        overflow: hidden; animation: fadeUp 0.5s ease both;
    }
    .card-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px; border-bottom: 1px solid var(--border);
    }
    .card-head h3 { font-size: 14.5px; font-weight: 700; color: var(--text); }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th {
        text-align: left; padding: 10px 14px; font-size: 10.5px;
        font-weight: 700; text-transform: uppercase; color: var(--muted);
        background: #f9fafb; border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .tbl tbody td {
        padding: 13px 14px; border-bottom: 1px solid #f3f4f6;
        color: #374151; vertical-align: middle; white-space: nowrap;
    }
    .tbl tbody tr:hover td { background: #fffbf2; }

    /* STATUS BADGES */
    .badge-status {
        display: inline-block; padding: 4px 10px; border-radius: 6px;
        font-size: 11.5px; font-weight: 700;
    }
    .badge-status.pending    { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.processing { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.completed  { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.cancelled  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .btn-action-sm {
        padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px;
        border: 1px solid var(--border); background: var(--white); text-decoration: none;
        color: var(--text); display: inline-flex; align-items: center; gap: 4px;
    }
    .btn-action-sm:hover { background: var(--yellow-bg); border-color: var(--yellow); }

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
            <div class="s-label">Menu Pelanggan</div>
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link">Beranda</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu Baru</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link active">Pesanan Saya</a>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Pantau Status Pesanan & Pembelian Anda</h2>
            </div>
            <div>
                <a href="{{ route('pelanggan.orderForm') }}" class="btn-new-order">+ Pesan Tahu Baru</a>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div style="padding: 12px 16px; background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Riwayat & Status Pesanan Tahu</h3>
                        <p>Pantau perkembangan pesanan Anda dari tahap konfirmasi, persiapan, hingga pengantaran.</p>
                    </div>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal Pesan</th>
                                <th>Item Tahu yang Dipesan</th>
                                <th>Total Pembayaran</th>
                                <th>Status Pembelian</th>
                                <th style="text-align: right;">Invoice Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td><strong style="color: var(--text);">{{ $order->invoice_no }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</td>
                                <td>
                                    @foreach($order->items as $it)
                                        <div style="font-weight: 600;">• {{ $it->product ? $it->product->name : 'Tahu' }} ({{ $it->qty }} {{ $it->product ? $it->product->unit : '' }})</div>
                                    @endforeach
                                </td>
                                <td><strong style="font-size: 13.5px; color: #111827;">Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                                <td>
                                    @php
                                        $s = $order->status;
                                        $label = match($s) {
                                            'pending' => '⏳ Menunggu Konfirmasi Pabrik',
                                            'processing' => '🔄 Sedang Diproses & Disiapkan',
                                            'completed', 'paid' => '✅ Pesanan Selesai / Dikirim',
                                            'cancelled' => '❌ Pesanan Dibatalkan',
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
                                    <a href="{{ route('pelanggan.invoice', $order->id) }}" target="_blank" class="btn-action-sm">
                                        📄 Lihat & Cetak Invoice
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--muted);">
                                    Belum ada pesanan yang dilakukan. Silakan klik tombol "+ Pesan Tahu Baru" di atas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

