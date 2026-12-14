@extends('layouts.app')

@section('title', 'Pesanan & Pengiriman — TahuFlow')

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

    .wrap { display: flex; min-height: 100vh; }
    .sidebar { width: var(--sw); min-width: var(--sw); background: #3b2718; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; z-index: 50; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(235,210,130,0.4); }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; }
    .s-link { display: flex; align-items: center; padding: 9px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 3px; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }

    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; }
    .tb-left h2 { font-size: 15px; font-weight: 700; }
    .btn-new-order { padding: 7px 14px; background: var(--yellow); color: #3b2718; font-weight: 700; font-size: 12.5px; border-radius: 7px; text-decoration: none; }

    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; overflow: hidden; }
    .card-head { padding: 16px 20px; border-bottom: 1px solid var(--border); }
    .card-head h3 { font-size: 14.5px; font-weight: 700; }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th { text-align: left; padding: 10px 14px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap; }
    .tbl tbody td { padding: 13px 14px; border-bottom: 1px solid #efe8dc; color: #4a3728; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:hover td { background: #fdf9ec; }

    .badge-status { display: inline-block; padding: 3.5px 9px; border-radius: 5px; font-size: 11.5px; font-weight: 700; }
    .badge-status.waiting, .badge-status.unpaid { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.confirmed, .badge-status.packing, .badge-status.shipping { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.delivered, .badge-status.paid { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.rejected, .badge-status.cancelled { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .btn-action-sm { padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid var(--border); background: var(--white); text-decoration: none; color: var(--text); display: inline-flex; align-items: center; gap: 4px; cursor: pointer; }
    .btn-action-sm.pay { background: var(--yellow); border-color: var(--yellow); color: #3b2718; font-weight: 700; }
    .btn-action-sm.cancel { color: #b91c1c; border-color: #fca5a5; }
    .btn-action-sm.cancel:hover { background: #fef2f2; }

    .pagination-wrap { padding: 14px 18px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; }

    /* GOJEK-STYLE DELIVERY TRACKER */
    .track-row td { background: #fcfaf6 !important; padding: 14px 20px 18px !important; border-bottom: 1px solid #e8dfd3 !important; }
    .tracker-wrap { max-width: 680px; margin: 0 auto; }
    .tracker-steps { position: relative; display: flex; justify-content: space-between; align-items: flex-start; padding-top: 26px; }
    .tracker-line-bg {
        position: absolute; top: 38px; left: 32px; right: 32px; height: 4px;
        background: #e8dfd3; border-radius: 4px; overflow: hidden;
    }
    .tracker-line-fill {
        height: 100%; border-radius: 4px;
        transition: width .5s cubic-bezier(.22,1,.36,1);
    }
    .tracker-line-fill.active {
        background: repeating-linear-gradient(90deg, #ebd282 0 12px, #3b2718 12px 20px);
        background-size: 20px 100%;
        animation: trackFlow 0.8s linear infinite;
    }
    .tracker-line-fill.shipping {
        background: repeating-linear-gradient(90deg, #2563eb 0 12px, #93c5fd 12px 20px);
        background-size: 20px 100%;
        animation: trackFlow 0.65s linear infinite;
    }
    .tracker-line-fill.done { background: #16a34a; }

    @keyframes trackFlow {
        from { background-position: 0 0; }
        to   { background-position: 20px 0; }
    }
    @keyframes stagePulse {
        0%   { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.45); }
        70%  { box-shadow: 0 0 0 10px rgba(37, 99, 235, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }
    @keyframes stagePulseWarm {
        0%   { box-shadow: 0 0 0 0 rgba(217, 119, 6, 0.45); }
        70%  { box-shadow: 0 0 0 10px rgba(217, 119, 6, 0); }
        100% { box-shadow: 0 0 0 0 rgba(217, 119, 6, 0); }
    }
    @keyframes motorRide {
        0%   { left: 66%; transform: translate(-50%, 0); }
        25%  { transform: translate(-50%, -2.5px); }
        50%  { left: 78%; transform: translate(-50%, 0); }
        75%  { transform: translate(-50%, -2px); }
        100% { left: 66%; transform: translate(-50%, 0); }
    }
    @keyframes motorBob {
        0%, 100% { transform: translate(-50%, 0); }
        50%      { transform: translate(-50%, -3px); }
    }

    .courier-rider {
        position: absolute; top: 0; z-index: 5;
        display: inline-flex; align-items: center; gap: 4px;
        background: #2563eb; color: #fff; font-size: 10px; font-weight: 700;
        padding: 3px 8px; border-radius: 999px;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        white-space: nowrap;
        animation: motorRide 3.2s ease-in-out infinite;
    }
    .courier-rider.packing {
        left: 34%; background: #3b2718; color: #ebd282;
        box-shadow: 0 4px 10px rgba(59, 39, 24, 0.25);
        animation: motorBob 1.2s ease-in-out infinite;
    }

    .t-step { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: center; width: 76px; text-align: center; }
    .t-dot {
        width: 26px; height: 26px; border-radius: 50%;
        background: #fff; border: 2.5px solid #d6c7b2; color: #9ca3af;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800; transition: all .25s;
    }
    .t-step.done .t-dot { background: #16a34a; border-color: #16a34a; color: #fff; }
    .t-step.active.warm .t-dot { background: #ebd282; border-color: #d97706; color: #3b2718; animation: stagePulseWarm 1.6s infinite; }
    .t-step.active.blue .t-dot { background: #2563eb; border-color: #2563eb; color: #fff; animation: stagePulse 1.5s infinite; }
    .t-label { font-size: 11px; font-weight: 600; color: var(--muted); margin-top: 6px; white-space: nowrap; }
    .t-step.done .t-label, .t-step.active .t-label { color: var(--text); font-weight: 700; }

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
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link">Dashboard</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link active">Pesanan & Pengiriman</a>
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
                                    @if($order->tracking_estimate)
                                        <div style="font-size: 11px; color: var(--muted); white-space: normal; max-width: 210px; margin-top: 3px;">
                                            {{ $order->tracking_estimate }}
                                        </div>
                                    @endif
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

                                    <a href="{{ route('pelanggan.invoice', $order->id) }}" target="_blank" class="btn-action-sm">Invoice</a>
                                </td>
                            </tr>
                            @if(!in_array($order->shipping_status, ['cancelled', 'rejected'], true))
                                @php
                                    $st = $order->shipping_status ?: 'waiting';
                                    $stepIndex = match ($st) {
                                        'waiting' => 1,
                                        'confirmed', 'packing' => 2,
                                        'shipping' => 3,
                                        'delivered' => 4,
                                        default => 1,
                                    };
                                    $fillPct = match ($stepIndex) {
                                        1 => 0,
                                        2 => 33,
                                        3 => 68,
                                        4 => 100,
                                        default => 0,
                                    };
                                    $fillClass = $stepIndex === 4 ? 'done' : ($stepIndex === 3 ? 'shipping' : 'active');
                                @endphp
                                <tr class="track-row">
                                    <td colspan="7">
                                        <div class="tracker-wrap">
                                            <div class="tracker-steps">
                                                <div class="tracker-line-bg">
                                                    <div class="tracker-line-fill {{ $fillClass }}" style="width: {{ $fillPct }}%;"></div>
                                                </div>

                                                @if($stepIndex === 2)
                                                    <div class="courier-rider packing">📦 Sedang Dikemas</div>
                                                @elseif($stepIndex === 3)
                                                    <div class="courier-rider">🛵 Menuju Lokasi</div>
                                                @endif

                                                <div class="t-step {{ $stepIndex > 1 ? 'done' : 'active warm' }}">
                                                    <div class="t-dot">{{ $stepIndex > 1 ? '✓' : '1' }}</div>
                                                    <div class="t-label">Menunggu</div>
                                                </div>
                                                <div class="t-step {{ $stepIndex > 2 ? 'done' : ($stepIndex === 2 ? 'active warm' : '') }}">
                                                    <div class="t-dot">{{ $stepIndex > 2 ? '✓' : '2' }}</div>
                                                    <div class="t-label">Dikemas</div>
                                                </div>
                                                <div class="t-step {{ $stepIndex > 3 ? 'done' : ($stepIndex === 3 ? 'active blue' : '') }}">
                                                    <div class="t-dot">{{ $stepIndex > 3 ? '✓' : '3' }}</div>
                                                    <div class="t-label">Dikirim</div>
                                                </div>
                                                <div class="t-step {{ $stepIndex === 4 ? 'done' : '' }}">
                                                    <div class="t-dot">{{ $stepIndex === 4 ? '✓' : '4' }}</div>
                                                    <div class="t-label">Sampai</div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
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
