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
    .tracker-line-bg {
        position: absolute; top: 17px; left: 32px; right: 32px; height: 5px;
        background: #ece4d8; border-radius: 999px; overflow: hidden;
    }
    .tracker-line-fill {
        position: relative; height: 100%; border-radius: 999px; overflow: hidden;
        transition: width .6s cubic-bezier(.22,1,.36,1);
    }
    .tracker-line-fill.active,
    .tracker-line-fill.shipping,
    .tracker-line-fill.done {
        background: linear-gradient(90deg, #3b2718 0%, #9a6b32 45%, #ebd282 100%);
    }
    .tracker-line-fill.active::after,
    .tracker-line-fill.shipping::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.65) 50%, transparent 100%);
        transform: translateX(-100%);
        animation: trackSweep 1.6s ease-in-out infinite;
    }

    @keyframes trackSweep {
        0%   { transform: translateX(-100%); }
        100% { transform: translateX(180%); }
    }
    @keyframes stagePulse {
        0%   { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.45); }
        70%  { box-shadow: 0 0 0 11px rgba(37, 99, 235, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }
    @keyframes stagePulseWarm {
        0%   { box-shadow: 0 0 0 0 rgba(217, 119, 6, 0.42); }
        70%  { box-shadow: 0 0 0 11px rgba(217, 119, 6, 0); }
        100% { box-shadow: 0 0 0 0 rgba(217, 119, 6, 0); }
    }
    /* ANIMATED STAGE BANNER */
    .anim-stage {
        display: flex; align-items: center; gap: 12px;
        padding: 10px 12px; border-radius: 10px; margin-bottom: 12px;
        border: 1px solid #ece3d5; background: #fffdf8;
        overflow: hidden;
    }
    .anim-stage.packing {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-color: #fde68a;
    }
    .anim-stage.shipping {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-color: #bfdbfe;
    }
    .anim-stage.waiting {
        background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);
        border-color: #fde047;
    }
    .anim-stage.delivered {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-color: #bbf7d0;
    }
    .anim-stage-visual {
        width: 88px; height: 64px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px; background: rgba(255, 255, 255, 0.78);
        border: 1px solid rgba(59, 39, 24, 0.09);
        overflow: hidden; position: relative;
    }
    .anim-stage-info { flex: 1; min-width: 0; }
    .anim-stage-title {
        display: flex; align-items: center; gap: 6px;
        font-size: 12.5px; font-weight: 800; color: #3b2718;
    }
    .anim-stage.shipping .anim-stage-title { color: #1e40af; }
    .anim-stage.delivered .anim-stage-title { color: #15803d; }
    .anim-stage-sub {
        font-size: 11px; color: #6b5344; margin-top: 2px; line-height: 1.35;
    }

    @keyframes truckDrive {
        0%   { transform: translateX(-8px); }
        50%  { transform: translateX(8px); }
        100% { transform: translateX(-8px); }
    }
    @keyframes truckBounce {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-2px); }
    }
    @keyframes wheelSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    @keyframes roadScroll {
        from { transform: translateX(0); }
        to   { transform: translateX(-16px); }
    }
    @keyframes windDash {
        0%, 100% { opacity: 0.25; transform: translateX(0); }
        50%      { opacity: 0.95; transform: translateX(-4px); }
    }
    @keyframes tofuDrop1 {
        0%      { opacity: 0; transform: translate(0, -18px) rotate(-14deg) scale(0.85); }
        18%     { opacity: 1; transform: translate(0, -8px) rotate(-5deg) scale(1); }
        42%     { opacity: 1; transform: translate(0, 4px) rotate(0deg) scale(1); }
        78%     { opacity: 1; transform: translate(0, 4px) rotate(0deg) scale(0.96); }
        100%    { opacity: 0; transform: translate(0, 6px) scale(0.8); }
    }
    @keyframes tofuDrop2 {
        0%, 22% { opacity: 0; transform: translate(0, -18px) rotate(14deg) scale(0.85); }
        40%     { opacity: 1; transform: translate(0, -7px) rotate(5deg) scale(1); }
        62%     { opacity: 1; transform: translate(0, 4px) rotate(0deg) scale(1); }
        82%     { opacity: 1; transform: translate(0, 4px) rotate(0deg) scale(0.96); }
        100%    { opacity: 0; transform: translate(0, 6px) scale(0.8); }
    }
    @keyframes tofuDrop3 {
        0%, 44% { opacity: 0; transform: translate(0, -18px) rotate(-8deg) scale(0.85); }
        60%     { opacity: 1; transform: translate(0, -6px) rotate(-2deg) scale(1); }
        78%     { opacity: 1; transform: translate(0, 2px) rotate(0deg) scale(1); }
        90%     { opacity: 1; transform: translate(0, 2px) rotate(0deg) scale(0.96); }
        100%    { opacity: 0; transform: translate(0, 5px) scale(0.8); }
    }
    @keyframes boxCatch {
        0%, 38%, 58%, 74%, 100% { transform: scaleY(1) scaleX(1); }
        43%, 63%, 79%           { transform: scaleY(0.92) scaleX(1.05); }
    }
    @keyframes livePing {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%      { opacity: 0.4; transform: scale(0.72); }
    }

    .tracker-steps { position: relative; display: flex; justify-content: space-between; align-items: flex-start; padding-top: 6px; }
    .tracker-line-bg {
        position: absolute; top: 17px; left: 32px; right: 32px; height: 5px;
        background: #ece4d8; border-radius: 999px; overflow: hidden;
    }
    .svg-tofu-1 { animation: tofuDrop1 2.2s ease-in-out infinite; transform-box: fill-box; transform-origin: center; }
    .svg-tofu-2 { animation: tofuDrop2 2.2s ease-in-out infinite; transform-box: fill-box; transform-origin: center; }
    .svg-tofu-3 { animation: tofuDrop3 2.2s ease-in-out infinite; transform-box: fill-box; transform-origin: center; }
    .svg-box-body { animation: boxCatch 2.2s ease-in-out infinite; transform-box: fill-box; transform-origin: bottom center; }
    .svg-truck-wrap { animation: truckDrive 2.8s ease-in-out infinite; }
    .svg-truck-body { animation: truckBounce 0.45s ease-in-out infinite; }
    .svg-wheel { animation: wheelSpin 0.55s linear infinite; transform-box: fill-box; transform-origin: center; }
    .svg-road { animation: roadScroll 0.6s linear infinite; }
    .svg-wind { animation: windDash 0.65s ease-in-out infinite; }
    .pack-live-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #d97706; display: inline-block;
        animation: livePing 1.2s ease-in-out infinite;
    }
    .ship-live-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: #2563eb; display: inline-block;
        animation: livePing 1.1s ease-in-out infinite;
    }

    .t-step { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: center; width: 76px; text-align: center; }
    .t-dot {
        width: 26px; height: 26px; border-radius: 50%;
        background: #fff; border: 2.5px solid #d6c7b2; color: #9ca3af;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800; transition: all .25s;
    }
    .t-step.done .t-dot { background: #3b2718; border-color: #3b2718; color: #ebd282; }
    .t-step.active.warm .t-dot,
    .t-step.active.blue .t-dot { background: #ebd282; border-color: #3b2718; color: #3b2718; animation: stagePulseWarm 1.6s infinite; }
    .t-label { font-size: 11px; font-weight: 600; color: var(--muted); margin-top: 6px; white-space: nowrap; }
    .t-step.done .t-label, .t-step.active .t-label { color: var(--text); font-weight: 700; }

    .mob-orders-list { display: none; padding: 12px; flex-direction: column; gap: 12px; }
    .mob-order-card {
        background: #ffffff; border: 1px solid var(--border); border-radius: 10px;
        padding: 13px; display: flex; flex-direction: column; gap: 9px;
        box-shadow: 0 1px 4px rgba(59, 39, 24, 0.04);
    }
    .mob-ord-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; padding-bottom: 8px; border-bottom: 1px solid #f3ece0; }
    .mob-ord-mid { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .mob-ord-badges { display: flex; flex-wrap: wrap; gap: 5px; align-items: center; }
    .mob-ord-track { background: #fcfaf6; border: 1px solid #efe8dc; border-radius: 8px; padding: 10px 8px 12px; }
    .mob-card-new { display: none; margin-top: 10px; width: 100%; justify-content: center; text-align: center; }

    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } }
    @media (max-width: 720px) {
        .tb-new-desktop { display: none; }
        .mob-card-new { display: inline-flex; }
        .tbl-wrap { display: none; }
        .mob-orders-list { display: flex; }
        .tracker-steps { padding-top: 4px; }
        .tracker-line-bg { top: 13px; left: 24px; right: 24px; height: 4px; }
        .t-step { width: 56px; }
        .t-dot { width: 22px; height: 22px; font-size: 10.5px; border-width: 2px; }
        .t-label { font-size: 10px; margin-top: 5px; }
        .card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 14px; }
        .card-head h3 { font-size: 14px; margin: 0; }
        .card-head p { display: none; }
        .mob-card-new { display: inline-flex; margin-top: 0; width: auto; padding: 7px 12px; font-size: 12px; flex-shrink: 0; }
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
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link">Dashboard</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link active">Pesanan & Pengiriman</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="tb-left"><h2>Lacak Pesanan & Pengiriman Anda</h2></div>
            <div class="tb-new-desktop"><a href="{{ route('pelanggan.orderForm') }}" class="btn-new-order">+ Pesan Tahu Baru</a></div>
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
                    <h3>Riwayat Pesanan</h3>
                    <p>Pantau progres pengiriman tahu Anda secara langsung.</p>
                    <a href="{{ route('pelanggan.orderForm') }}" class="btn-new-order mob-card-new">+ Pesan Baru</a>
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
                                <td style="white-space: normal; max-width: 240px;">
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        @foreach($order->items as $it)
                                            @php
                                                $pName = $it->product ? $it->product->name : 'Tahu';
                                                $pUnit = $it->product ? $it->product->unit : '';
                                                $isKuning = stripos($pName, 'kuning') !== false;
                                            @endphp
                                            <div style="display: flex; align-items: center; gap: 7px; font-size: 12.5px;">
                                                <span style="width: 9px; height: 9px; border-radius: 2.5px; flex-shrink: 0; {{ $isKuning ? 'background:#ebd282;border:1px solid #b8942e;' : 'background:#f5efe2;border:1px solid #c5b49b;' }}"></span>
                                                <strong style="color: var(--text);">{{ $pName }}</strong>
                                                <span style="color: var(--muted); font-size: 12px;">({{ number_format($it->qty, 0, ',', '.') }}{{ $pUnit ? ' ' . $pUnit : '' }})</span>
                                            </div>
                                        @endforeach
                                    </div>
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
                                            @include('partials.order_anim_stage', ['stepIndex' => $stepIndex, 'order' => $order])
                                            <div class="tracker-steps">
                                                <div class="tracker-line-bg">
                                                    <div class="tracker-line-fill {{ $fillClass }}" style="width: {{ $fillPct }}%;"></div>
                                                </div>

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

                <div class="mob-orders-list">
                    @forelse($orders as $order)
                    <div class="mob-order-card">
                        <div class="mob-ord-top">
                            <div>
                                <div style="font-size: 12px; font-weight: 800; color: var(--text);">{{ $order->invoice_no }}</div>
                                <div style="font-size: 11px; color: var(--muted); margin-top: 1px;">{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</div>
                            </div>
                            <div style="display: flex; gap: 5px; flex-wrap: wrap; justify-content: flex-end;">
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
                            </div>
                        </div>

                        <div class="mob-ord-mid">
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                @foreach($order->items as $it)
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
                            <strong style="font-size: 13.5px; color: #3b2718; white-space: nowrap;">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </div>

                        @if(in_array($order->shipping_status, ['cancelled', 'rejected'], true))
                            <div class="mob-ord-badges">
                                <span class="badge-status {{ $order->shipping_status }}">
                                    {{ $order->shipping_label }}
                                </span>
                                @if($order->rejection_reason && $order->shipping_status === 'rejected')
                                    <span style="font-size: 11px; color: #b91c1c;">{{ $order->rejection_reason }}</span>
                                @endif
                            </div>
                        @endif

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
                            <div class="mob-ord-track">
                                @include('partials.order_anim_stage', ['stepIndex' => $stepIndex, 'order' => $order])
                                <div class="tracker-steps">
                                    <div class="tracker-line-bg">
                                        <div class="tracker-line-fill {{ $fillClass }}" style="width: {{ $fillPct }}%;"></div>
                                    </div>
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
                        @endif
                    </div>
                    @empty
                    <div style="text-align: center; padding: 28px; color: var(--muted); font-size: 13px;">
                        Belum ada pesanan. Klik "+ Pesan Tahu Baru" untuk memesan tahu segar.
                    </div>
                    @endforelse
                </div>

                <div class="pagination-wrap">{{ $orders->links() }}</div>
            </div>
        </div>
    </main>
</div>
@endsection
