@extends('layouts.app')

@section('title', 'Pesanan & Pengiriman — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 240px;
        --yellow: #c9a84c;
        --yellow-bg: #fdf8ed;
        --yellow-dark: #a8862e;
        --bg: #f4f6f9;
        --white: #ffffff;
        --border: #dde2ea;
        --text: #111827;
        --muted: #6b7280;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--bg); color: var(--text); font-family: 'Inter', system-ui, sans-serif; min-height: 100vh; overflow-x: hidden; }

    .wrap { display: flex; min-height: 100vh; }
    .sidebar { width: var(--sw); min-width: var(--sw); background: #1a2232; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; z-index: 50; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(201,168,76,0.4); }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; }
    .s-link { display: flex; align-items: center; padding: 9px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 3px; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #2a1c00; font-weight: 700; }

    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; }
    .tb-left h2 { font-size: 15px; font-weight: 700; }
    .btn-new-order { padding: 7px 14px; background: var(--yellow); color: #2a1c00; font-weight: 700; font-size: 12.5px; border-radius: 7px; text-decoration: none; }

    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; overflow: hidden; }
    .card-head { padding: 16px 20px; border-bottom: 1px solid var(--border); }
    .card-head h3 { font-size: 14.5px; font-weight: 700; }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th { text-align: left; padding: 10px 14px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); background: #f9fafb; border-bottom: 1px solid var(--border); white-space: nowrap; }
    .tbl tbody td { padding: 13px 14px; border-bottom: 1px solid #f3f4f6; color: #374151; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:hover td { background: #fffbf2; }

    .badge-status { display: inline-block; padding: 3.5px 9px; border-radius: 5px; font-size: 11.5px; font-weight: 700; }
    .badge-status.waiting, .badge-status.unpaid { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.confirmed, .badge-status.packing, .badge-status.shipping { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.delivered, .badge-status.paid { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.rejected, .badge-status.cancelled { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .btn-action-sm { padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid var(--border); background: var(--white); text-decoration: none; color: var(--text); display: inline-flex; align-items: center; gap: 4px; cursor: pointer; }
    .btn-action-sm.pay { background: var(--yellow); border-color: var(--yellow); color: #2a1c00; font-weight: 700; }
    .btn-action-sm.cancel { color: #b91c1c; border-color: #fca5a5; }
    .btn-action-sm.cancel:hover { background: #fef2f2; }

    .pagination-wrap { padding: 14px 18px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; }
    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } }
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
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link">Katalog & Beranda</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu Daring</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link active">Pesanan & Pengiriman</a>
            <div class="s-label">Akun</div>
            <a href="{{ route('password.change') }}" class="s-link">Ubah Kata Sandi</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="tb-left"><h2>Lacak Pesanan & Pengiriman Anda</h2></div>
            <div><a href="{{ route('pelanggan.orderForm') }}" class="btn-new-order">+ Pesan Tahu Baru</a></div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="card">
                <div class="card-head">
                    <h3>Riwayat Pesanan, Pembayaran Transfer Bank & Pelacakan Pengiriman</h3>
                    <p>Pantau progres pengiriman tahu Anda secara langsung atau unduh invoice resmi PDF.</p>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Item Tahu</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status Pengiriman</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td><strong>{{ $order->invoice_no }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</td>
                                <td style="white-space: normal; max-width: 220px;">
                                    @foreach($order->items as $it)
                                        <div>• {{ $it->product ? $it->product->name : 'Tahu' }} ({{ number_format($it->qty, 0) }})</div>
                                    @endforeach
                                </td>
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
                                    @if($order->rejection_reason && $order->shipping_status === 'rejected')
                                        <div style="font-size: 11px; color: #b91c1c; white-space: normal; max-width: 180px;">
                                            {{ $order->rejection_reason }}
                                        </div>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    @if($order->payment_status !== 'paid' && !in_array($order->shipping_status, ['cancelled', 'rejected']))
                                        <a href="{{ route('pelanggan.payment', $order->id) }}" class="btn-action-sm pay">Bayar VA</a>
                                    @endif

                                    @if($order->shipping_status === 'waiting')
                                        <form method="POST" action="{{ route('pelanggan.cancelOrder', $order->id) }}" style="display:inline;" onsubmit="return confirm('Batalkan pesanan {{ $order->invoice_no }}? Stok akan otomatis dikembalikan.');">
                                            @csrf
                                            <button type="submit" class="btn-action-sm cancel">Batalkan</button>
                                        </form>
                                    @endif

                                    <a href="{{ route('pelanggan.invoicePdf', $order->id) }}" class="btn-action-sm">PDF</a>
                                    <a href="{{ route('pelanggan.invoice', $order->id) }}" target="_blank" class="btn-action-sm">Lihat</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: var(--muted);">
                                    Belum ada pesanan. Klik "+ Pesan Tahu Baru" untuk memesan tahu segar Pabrik Tahu ADR.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">{{ $orders->links() }}</div>
            </div>
        </div>
    </main>
</div>
@endsection
