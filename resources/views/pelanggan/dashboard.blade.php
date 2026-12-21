@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan — TahuFlow')
@section('page-eyebrow', 'Ringkasan Pelanggan')
@section('page-title', 'Dashboard Pelanggan')

@push('pelanggan-styles')
<style>
    .welcome-hero {
        background: linear-gradient(135deg, #3b2718 0%, #5c3d24 100%);
        border-radius: 16px;
        padding: 24px 26px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        animation: fadeUp 0.45s ease both;
        box-shadow: 0 10px 26px rgba(59, 39, 24, 0.14);
        position: relative;
        overflow: hidden;
    }
    .welcome-hero::after {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(235, 210, 130, 0.16) 0%, transparent 70%);
        pointer-events: none;
    }
    .hero-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        margin-bottom: 10px;
        border: 1px solid rgba(255,255,255,0.18);
        background: rgba(255,255,255,0.08);
        color: rgba(255,255,255,0.92);
    }
    .hero-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25);
    }
    .hero-status-dot.closed {
        background: #f87171;
        box-shadow: 0 0 0 3px rgba(248, 113, 113, 0.25);
    }
    .welcome-hero h1 { font-size: 21px; font-weight: 800; margin-bottom: 6px; letter-spacing: -0.3px; }
    .welcome-hero h1 span { color: var(--yellow); }
    .welcome-hero p { font-size: 13px; color: rgba(255,255,255,0.8); max-width: 540px; line-height: 1.55; }
    .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; z-index: 1; }
    .btn-hero-gold {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: var(--yellow); color: #3b2718; font-size: 13px; font-weight: 800;
        padding: 10px 16px; border-radius: 9px; text-decoration: none;
        transition: background .15s, transform .12s;
    }
    .btn-hero-gold:hover { background: var(--yellow-dark); color: #3b2718; transform: translateY(-1px); }
    .btn-hero-outline {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: rgba(255,255,255,0.1); color: #ffffff; font-size: 13px; font-weight: 600;
        padding: 10px 15px; border-radius: 9px; text-decoration: none;
        border: 1px solid rgba(235, 210, 130, 0.35);
        transition: background .15s, border-color .15s;
    }
    .btn-hero-outline:hover { background: rgba(255,255,255,0.18); border-color: var(--yellow); color: #ffffff; }

    /* STAT CARDS (INTERACTIVE FILTER) */
    .stat-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .stat-item { min-width: 0; opacity: 0; animation: fadeUp 0.5s cubic-bezier(.22,1,.36,1) both; }
    .stat-item:nth-child(1) { animation-delay: 0.06s; }
    .stat-item:nth-child(2) { animation-delay: 0.12s; }
    .stat-item:nth-child(3) { animation-delay: 0.18s; }
    .stat-item:nth-child(4) { animation-delay: 0.24s; }
    .stat {
        width: 100%;
        height: 100%;
        text-align: left;
        font-family: inherit;
        cursor: pointer;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px 18px;
        position: relative;
        overflow: hidden;
        min-width: 0;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
    }
    .stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(59, 39, 24, 0.09);
        border-color: var(--yellow);
    }
    .stat.is-active {
        border-color: #9e7b24;
        background: #fffdf7;
        box-shadow: 0 8px 20px rgba(158, 123, 36, 0.14);
    }
    .stat-accent { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
    .stat-accent.brown  { background: #8d6342; }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.amber  { background: #d97706; }
    .stat-accent.blue   { background: #2563eb; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px; }
    .stat-val { font-size: 25px; font-weight: 800; color: var(--text); line-height: 1.15; }
    .stat-val .unit { font-size: 12.5px; font-weight: 500; color: var(--muted); }
    .stat-sub { font-size: 11.5px; color: var(--muted); margin-top: 6px; }

    /* MAIN GRID */
    .info-grid {
        display: grid;
        grid-template-columns: 1.3fr 0.9fr;
        gap: 18px;
        align-items: start;
    }
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        animation: fadeUp 0.55s ease both;
        box-shadow: 0 2px 10px rgba(59, 39, 24, 0.03);
    }
    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 15px 18px;
        border-bottom: 1px solid var(--border);
        background: #fdfaf5;
    }
    .card-head h3 { font-size: 14.5px; font-weight: 800; color: #3b2718; }
    .section-link { font-size: 12.5px; color: #9e7b24; font-weight: 700; text-decoration: none; }
    .section-link:hover { text-decoration: underline; }
    .card-body { padding: 18px; display: flex; flex-direction: column; gap: 16px; }

    /* LATEST ORDER MINI STEPPER */
    .latest-spotlight {
        border: 1px solid #ebd282;
        background: linear-gradient(180deg, #fffdf5 0%, #fdf8e7 100%);
        border-radius: 12px;
        padding: 15px 16px;
    }
    .latest-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 6px; }
    .latest-inv { font-size: 14.5px; font-weight: 800; color: #3b2718; }
    .latest-meta { font-size: 12.5px; color: #5c4a3c; line-height: 1.5; margin-bottom: 12px; }
    .mini-stepper {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 6px;
        margin-bottom: 12px;
    }
    .mini-step {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .mini-step-bar {
        height: 5px;
        border-radius: 999px;
        background: #e8dfd3;
        transition: background .25s ease;
    }
    .mini-step.done .mini-step-bar { background: #16a34a; }
    .mini-step.active .mini-step-bar { background: #d97706; }
    .mini-step.bad .mini-step-bar { background: #dc2626; }
    .mini-step-lbl { font-size: 10.5px; font-weight: 700; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .mini-step.done .mini-step-lbl { color: #15803d; }
    .mini-step.active .mini-step-lbl { color: #92400e; }
    .mini-step.bad .mini-step-lbl { color: #b91c1c; }

    /* INTERACTIVE FILTER TABS */
    .order-tabs {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding-bottom: 2px;
        scrollbar-width: none;
    }
    .order-tabs::-webkit-scrollbar { display: none; }
    .order-tab {
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid var(--border);
        background: #faf7f2;
        color: #5c4a3c;
        font-size: 12px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        white-space: nowrap;
        transition: all .15s ease;
    }
    .order-tab:hover { border-color: var(--yellow); background: var(--yellow-bg); }
    .order-tab.active {
        background: #3b2718;
        color: var(--yellow);
        border-color: #3b2718;
    }

    /* INTERACTIVE RECENT ORDER LIST */
    .recent-list { display: flex; flex-direction: column; gap: 10px; }
    .recent-item {
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 13px 15px;
        background: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        transition: border-color .18s, box-shadow .18s, transform .18s;
    }
    .recent-item:hover {
        border-color: var(--yellow);
        box-shadow: 0 6px 16px rgba(59, 39, 24, 0.06);
        transform: translateY(-1px);
    }
    .recent-main { min-width: 0; flex: 1; }
    .recent-head { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px; }
    .recent-inv { font-size: 13.5px; font-weight: 800; color: #3b2718; }
    .recent-sub { font-size: 12px; color: var(--muted); line-height: 1.45; }
    .recent-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .recent-total { font-size: 13.5px; font-weight: 800; color: #9e7b24; margin-right: 4px; }

    .btn-mini {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 6px 11px; border-radius: 7px; font-size: 12px; font-weight: 700;
        text-decoration: none; border: 1px solid var(--border); background: #fff; color: #3b2718;
        transition: background .15s, border-color .15s;
    }
    .btn-mini:hover { background: #f8f4ec; border-color: #d4b65e; }
    .btn-mini.gold { background: var(--yellow); border-color: var(--yellow); color: #3b2718; }
    .btn-mini.gold:hover { background: var(--yellow-dark); }
    .btn-mini.dark { background: #3b2718; border-color: #3b2718; color: var(--yellow); }

    .empty-filter-box {
        text-align: center;
        padding: 24px 16px;
        border: 1px dashed var(--border);
        border-radius: 10px;
        color: var(--muted);
        font-size: 13px;
        display: none;
    }

    /* RIGHT COLUMN: PROFILE & SUMMARY */
    .side-stack { display: flex; flex-direction: column; gap: 18px; }
    .summary-metrics { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .metric-box {
        background: #faf7f2;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 12px 14px;
    }
    .metric-box.wide { grid-column: 1 / -1; background: var(--yellow-bg); border-color: #ebd282; }
    .metric-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 4px; }
    .metric-val { font-size: 18px; font-weight: 800; color: #3b2718; }

    .profile-summary-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1e9dc;
    }
    .cust-avatar {
        width: 44px; height: 44px; border-radius: 11px;
        background: #3b2718; color: var(--yellow);
        font-size: 17px; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; border: 2px solid var(--yellow);
    }
    .cust-name { font-size: 15.5px; font-weight: 800; color: #3b2718; }
    .cust-role-row { display: flex; align-items: center; gap: 8px; margin-top: 3px; flex-wrap: wrap; }
    .badge-active {
        display: inline-block; padding: 2px 8px; border-radius: 999px;
        font-size: 11px; font-weight: 700;
        background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;
    }
    .info-rows { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .info-field .lbl { font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 2px; }
    .info-field .val { font-size: 12.5px; font-weight: 600; color: var(--text); line-height: 1.45; word-break: break-word; }
    .info-field.full { grid-column: 1 / -1; }

    .btn-card-gold {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 9px 14px; border-radius: 8px; background: var(--yellow); color: #3b2718;
        font-size: 12.5px; font-weight: 700; text-decoration: none;
    }
    .btn-card-gold:hover { background: var(--yellow-dark); color: #3b2718; }

    @media (max-width: 1100px) {
        .stat-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .info-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .welcome-hero { padding: 18px 16px; border-radius: 13px; }
        .welcome-hero h1 { font-size: 18.5px; }
        .hero-actions { width: 100%; display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .btn-hero-gold { grid-column: 1 / -1; width: 100%; }
        .btn-hero-outline { width: 100%; padding: 9px 10px; font-size: 12.5px; }
        .stat-row { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .stat { padding: 13px 13px; }
        .stat-val { font-size: 21px; }
        .card-head { padding: 13px 14px; }
        .card-body { padding: 14px; gap: 14px; }
        .recent-item { flex-direction: column; align-items: flex-start; gap: 10px; }
        .recent-right { width: 100%; justify-content: space-between; }
        .info-rows { grid-template-columns: 1fr; }
        .mini-step-lbl { font-size: 9.5px; }
    }
</style>
@endpush

@section('pelanggan-content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="welcome-hero">
        <div>
            <div class="hero-status-pill">
                <span class="hero-status-dot {{ $isOrderOpen ? '' : 'closed' }}"></span>
                <span>{{ $isOrderOpen ? 'Open Order Dibuka' : 'Open Order Tutup' }} • {{ $orderHoursLabel }}</span>
            </div>
            <h1>Halo, <span>{{ $user->name }}</span>!</h1>
            <p>Pantau pesanan, status pembayaran Virtual Account, dan pengiriman tahu segar Pabrik Tahu ADR langsung dari satu tempat.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('pelanggan.orderForm') }}" class="btn-hero-gold">+ Buat Pesanan Baru</a>
            <a href="{{ route('pelanggan.catalog') }}" class="btn-hero-outline">Katalog Produk</a>
            <a href="{{ route('pelanggan.orders') }}" class="btn-hero-outline">Riwayat Pesanan</a>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat-item">
            <button type="button" class="stat is-active" data-stat-filter="all" onclick="filterDashboardOrders('all', this)">
                <div class="stat-accent brown"></div>
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-val"><span class="count-num" data-target="{{ $totalOrdersCount }}">{{ $totalOrdersCount }}</span> <span class="unit">pesanan</span></div>
                <div class="stat-sub">{{ $completedOrdersCount }} pesanan selesai</div>
            </button>
        </div>
        <div class="stat-item">
            <button type="button" class="stat" data-stat-filter="waiting" onclick="filterDashboardOrders('waiting', this)">
                <div class="stat-accent yellow"></div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-val"><span class="count-num" data-target="{{ $waitingConfirmationCount }}">{{ $waitingConfirmationCount }}</span> <span class="unit">pesanan</span></div>
                <div class="stat-sub">Menunggu konfirmasi Admin</div>
            </button>
        </div>
        <div class="stat-item">
            <button type="button" class="stat" data-stat-filter="unpaid" onclick="filterDashboardOrders('unpaid', this)">
                <div class="stat-accent amber"></div>
                <div class="stat-label">Menunggu Pembayaran</div>
                <div class="stat-val"><span class="count-num" data-target="{{ $waitingPaymentCount }}">{{ $waitingPaymentCount }}</span> <span class="unit">pesanan</span></div>
                <div class="stat-sub">Tagihan belum lunas</div>
            </button>
        </div>
        <div class="stat-item">
            <button type="button" class="stat" data-stat-filter="process" onclick="filterDashboardOrders('process', this)">
                <div class="stat-accent blue"></div>
                <div class="stat-label">Diproses / Dikirim</div>
                <div class="stat-val"><span class="count-num" data-target="{{ $processingOrShippingCount }}">{{ $processingOrShippingCount }}</span> <span class="unit">pesanan</span></div>
                <div class="stat-sub">Dikemas atau dalam perjalanan</div>
            </button>
        </div>
    </div>

    <div class="info-grid">
        {{-- KOLOM KIRI: SOROTAN PESANAN TERAKHIR + DAFTAR INTERAKTIF --}}
        <div class="card" id="recentOrdersCard">
            <div class="card-head">
                <h3>Aktivitas &amp; Pesanan Terbaru</h3>
                <a href="{{ route('pelanggan.orders') }}" class="section-link">Semua Riwayat →</a>
            </div>
            <div class="card-body">
                @if($latestOrder)
                    @php
                        $isBadLatest = in_array($latestOrder->shipping_status, ['cancelled', 'rejected'], true);
                        $step1 = $latestOrder->shipping_status === 'waiting' ? 'active' : ($isBadLatest ? 'bad' : 'done');
                        $step2 = $latestOrder->payment_status === 'paid'
                            ? 'done'
                            : (!$isBadLatest && $latestOrder->shipping_status !== 'waiting' ? 'active' : '');
                        $step3 = in_array($latestOrder->shipping_status, ['shipping', 'delivered'], true)
                            ? ($latestOrder->shipping_status === 'delivered' ? 'done' : 'active')
                            : ($latestOrder->payment_status === 'paid' && in_array($latestOrder->shipping_status, ['confirmed', 'packing'], true) ? 'active' : '');
                        $step4 = $latestOrder->shipping_status === 'delivered' ? 'done' : '';
                    @endphp
                    <div class="latest-spotlight">
                        <div class="latest-top">
                            <span class="latest-inv">{{ $latestOrder->invoice_no }}</span>
                            <span class="badge-status {{ $latestOrder->customer_shipping_badge_class }}">
                                {{ $latestOrder->customer_shipping_label }}
                            </span>
                        </div>
                        <div class="latest-meta">
                            {{ \Carbon\Carbon::parse($latestOrder->date)->translatedFormat('d F Y') }} •
                            {{ $latestOrder->pickup_label }} •
                            <strong>Rp {{ number_format($latestOrder->total, 0, ',', '.') }}</strong>
                            ({{ $latestOrder->payment_label }})
                        </div>
                        <div class="mini-stepper">
                            <div class="mini-step {{ $step1 }}">
                                <div class="mini-step-bar"></div>
                                <div class="mini-step-lbl">Konfirmasi</div>
                            </div>
                            <div class="mini-step {{ $step2 }}">
                                <div class="mini-step-bar"></div>
                                <div class="mini-step-lbl">Pembayaran</div>
                            </div>
                            <div class="mini-step {{ $step3 }}">
                                <div class="mini-step-bar"></div>
                                <div class="mini-step-lbl">{{ $latestOrder->is_pickup ? 'Disiapkan' : 'Diantar' }}</div>
                            </div>
                            <div class="mini-step {{ $step4 }}">
                                <div class="mini-step-bar"></div>
                                <div class="mini-step-lbl">Selesai</div>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <a href="{{ route('pelanggan.orderDetail', $latestOrder->id) }}" class="btn-mini gold">Detail Pesanan</a>
                            @if($latestOrder->shipping_status !== 'waiting' && !$isBadLatest && $latestOrder->payment_status !== 'paid')
                                <a href="{{ $latestOrder->payment_gateway_ref ? route('pelanggan.payment', $latestOrder->id) : route('pelanggan.orderDetail', $latestOrder->id) }}" class="btn-mini dark">
                                    Bayar VA
                                </a>
                            @endif
                            @if(!$isBadLatest && $latestOrder->shipping_status !== 'waiting')
                                <a href="{{ route('pelanggan.track', $latestOrder->id) }}" class="btn-mini">Lacak Pengiriman</a>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="order-tabs" id="orderFilterTabs">
                    <button type="button" class="order-tab active" data-filter="all" onclick="filterDashboardOrders('all')">Semua</button>
                    <button type="button" class="order-tab" data-filter="waiting" onclick="filterDashboardOrders('waiting')">Konfirmasi</button>
                    <button type="button" class="order-tab" data-filter="unpaid" onclick="filterDashboardOrders('unpaid')">Perlu Bayar</button>
                    <button type="button" class="order-tab" data-filter="process" onclick="filterDashboardOrders('process')">Diproses</button>
                    <button type="button" class="order-tab" data-filter="done" onclick="filterDashboardOrders('done')">Selesai</button>
                </div>

                @if($recentOrders->isEmpty())
                    <div style="padding: 24px 16px; border: 1px dashed var(--border); border-radius: 10px; text-align: center; color: var(--muted); font-size: 13px;">
                        Anda belum memiliki pesanan. Yuk pilih produk tahu segar di <a href="{{ route('pelanggan.catalog') }}" style="color: #9e7b24; font-weight: 700;">Katalog Produk</a>.
                    </div>
                @else
                    <div class="recent-list" id="dashboardRecentList">
                        @foreach($recentOrders as $ord)
                            @php
                                $isWaiting = $ord->shipping_status === 'waiting';
                                $isCancelledOrRejected = in_array($ord->shipping_status, ['cancelled', 'rejected'], true);
                                $isUnpaid = in_array($ord->payment_status, ['unpaid', 'failed', 'expired'], true) && !$isCancelledOrRejected;
                                $isProcess = $ord->shipping_status === 'shipping' || (in_array($ord->shipping_status, ['confirmed', 'packing'], true) && $ord->payment_status === 'paid');
                                $isDone = $ord->shipping_status === 'delivered';
                                $tags = ['all'];
                                if ($isWaiting) $tags[] = 'waiting';
                                if ($isUnpaid) $tags[] = 'unpaid';
                                if ($isProcess) $tags[] = 'process';
                                if ($isDone) $tags[] = 'done';
                            @endphp
                            <div class="recent-item" data-order-tags="{{ implode(' ', $tags) }}">
                                <div class="recent-main">
                                    <div class="recent-head">
                                        <span class="recent-inv">{{ $ord->invoice_no }}</span>
                                        <span class="badge-status {{ $ord->customer_shipping_badge_class }}">{{ $ord->customer_shipping_label }}</span>
                                        <span class="badge-status {{ $ord->payment_status ?: 'unpaid' }}">{{ $ord->payment_label }}</span>
                                    </div>
                                    <div class="recent-sub">
                                        {{ \Carbon\Carbon::parse($ord->date)->translatedFormat('d M Y') }} • {{ $ord->pickup_label }} •
                                        {{ $ord->items->count() }} item
                                    </div>
                                </div>
                                <div class="recent-right">
                                    <span class="recent-total">Rp {{ number_format($ord->total, 0, ',', '.') }}</span>
                                    <a href="{{ route('pelanggan.orderDetail', $ord->id) }}" class="btn-mini">Detail</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="empty-filter-box" id="emptyFilterBox">
                        Tidak ada pesanan terbaru pada kategori ini.
                    </div>
                @endif
            </div>
        </div>

        {{-- KOLOM KANAN: RINGKASAN BELANJA & PROFIL --}}
        <div class="side-stack">
            <div class="card">
                <div class="card-head">
                    <h3>Ringkasan Transaksi</h3>
                </div>
                <div class="card-body">
                    <div class="summary-metrics">
                        <div class="metric-box wide">
                            <div class="metric-lbl">Total Transaksi Lunas</div>
                            <div class="metric-val" style="color: #9e7b24;">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
                        </div>
                        <div class="metric-box">
                            <div class="metric-lbl">Pesanan Selesai</div>
                            <div class="metric-val">{{ $completedOrdersCount }}</div>
                        </div>
                        <div class="metric-box">
                            <div class="metric-lbl">Dibatalkan / Ditolak</div>
                            <div class="metric-val">{{ $cancelledOrRejectedCount }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <h3>Informasi Akun</h3>
                    <a href="{{ route('profile.edit') }}" class="section-link">Edit Profil →</a>
                </div>
                <div class="card-body">
                    <div class="profile-summary-head">
                        <div class="cust-avatar">
                            {{ strtoupper(substr(trim($user->name), 0, 1) ?: 'P') }}
                        </div>
                        <div>
                            <div class="cust-name">{{ $user->name }}</div>
                            <div class="cust-role-row">
                                <span class="badge-active">{{ $user->is_active ? 'Akun Aktif' : 'Nonaktif' }}</span>
                                <span style="font-size: 12px; color: var(--muted);">Pelanggan</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-rows">
                        <div class="info-field">
                            <div class="lbl">Email</div>
                            <div class="val">{{ $user->email }}</div>
                        </div>
                        <div class="info-field">
                            <div class="lbl">Telepon / WhatsApp</div>
                            <div class="val">{{ $user->phone ?: 'Belum diisi' }}</div>
                        </div>
                        <div class="info-field full">
                            <div class="lbl">Alamat Utama</div>
                            <div class="val">{{ $user->address ?: 'Belum diisi — silakan lengkapi di halaman Profil.' }}</div>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="btn-card-gold">Kelola Profil &amp; Kata Sandi</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('pelanggan-scripts')
<script>
function filterDashboardOrders(filterKey, statBtnEl) {
    document.querySelectorAll('.stat[data-stat-filter]').forEach(function (btn) {
        btn.classList.toggle('is-active', btn.getAttribute('data-stat-filter') === filterKey);
    });
    document.querySelectorAll('#orderFilterTabs .order-tab').forEach(function (tab) {
        tab.classList.toggle('active', tab.getAttribute('data-filter') === filterKey);
    });

    const items = document.querySelectorAll('#dashboardRecentList .recent-item');
    let visibleCount = 0;
    items.forEach(function (item) {
        const tags = (item.getAttribute('data-order-tags') || '').split(/\s+/);
        const match = filterKey === 'all' || tags.includes(filterKey);
        item.style.display = match ? '' : 'none';
        if (match) visibleCount++;
    });

    const emptyBox = document.getElementById('emptyFilterBox');
    if (emptyBox) {
        emptyBox.style.display = (items.length > 0 && visibleCount === 0) ? 'block' : 'none';
    }

    if (statBtnEl && window.innerWidth <= 900) {
        const targetCard = document.getElementById('recentOrdersCard');
        if (targetCard) {
            targetCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.count-num[data-target]').forEach(function (el) {
        const target = parseInt(el.getAttribute('data-target') || '0', 10);
        if (target <= 0) return;
        let current = 0;
        const steps = 18;
        const increment = Math.max(1, Math.ceil(target / steps));
        const timer = setInterval(function () {
            current = Math.min(target, current + increment);
            el.textContent = current;
            if (current >= target) clearInterval(timer);
        }, 24);
    });
});
</script>
@endpush
