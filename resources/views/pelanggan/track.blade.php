@extends('layouts.pelanggan')

@section('title', 'Lacak Pengiriman ' . $sale->invoice_no . ' — TahuFlow')
@section('page-eyebrow', 'Pelacakan Pengiriman')
@section('page-title', 'Lacak Pengiriman — ' . $sale->invoice_no)

@section('topbar-actions')
    <a href="{{ route('pelanggan.orderDetail', $sale->id) }}" class="btn-back">← Kembali ke Detail Pesanan</a>
@endsection

@push('pelanggan-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .track-summary-bar {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 18px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
    }
    .track-summary-top {
        padding: 14px 20px;
        background: #fdfaf5;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .track-inv-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .track-inv-code {
        font-size: 14.5px;
        font-weight: 800;
        color: #3b2718;
    }
    .track-method-chip {
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        background: var(--yellow-bg);
        border: 1px solid #ebd282;
        color: #6b4f1d;
    }
    .track-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }
    .track-status-pill .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    /* PROGRESS TRACKER */
    .progress-body {
        display: flex;
        align-items: stretch;
    }
    .progress-stages-wrap {
        flex: 1;
        min-width: 0;
        padding: 24px 28px;
        display: flex;
        align-items: center;
    }
    .progress-track {
        position: relative;
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .progress-line-bg {
        position: absolute;
        top: 18px;
        left: 16%;
        right: 16%;
        height: 3px;
        background: #e8dfd3;
        border-radius: 3px;
        z-index: 1;
        overflow: hidden;
    }
    .progress-line-fill {
        height: 100%;
        background: #3b2718;
        transition: width .45s cubic-bezier(.22, 1, .36, 1);
    }
    .progress-line-fill.flowing {
        background: repeating-linear-gradient(90deg, #3b2718 0 12px, #d4b65e 12px 20px);
        background-size: 20px 100%;
        animation: trackLineFlow 0.85s linear infinite;
    }
    @keyframes trackLineFlow {
        from { background-position: 0 0; }
        to   { background-position: 20px 0; }
    }
    @keyframes stepPulseRing {
        0%   { box-shadow: 0 0 0 0 rgba(212, 182, 94, 0.55); }
        70%  { box-shadow: 0 0 0 10px rgba(212, 182, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(212, 182, 94, 0); }
    }
    .p-step {
        position: relative;
        z-index: 2;
        width: 33.333%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 0 6px;
    }
    .p-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f4ec;
        border: 1.5px solid #d6c7b2;
        color: #9c8f84;
        transition: background .25s, border-color .25s, transform .25s;
    }
    .p-step.passed .p-circle {
        background: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }
    .p-step.active .p-circle {
        background: var(--yellow);
        border: 2px solid #3b2718;
        color: #3b2718;
        animation: stepPulseRing 1.7s infinite;
    }

    /* INTERACTIVE STAGE ANIMATION STRIP */
    .anim-stage-bar {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 22px;
        border-top: 1px solid #f0e9dd;
        background: linear-gradient(90deg, #fdfaf5 0%, #ffffff 100%);
    }
    .anim-stage-visual {
        width: 84px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 9px;
        background: #faf7f2;
        border: 1px solid #efe8dc;
        overflow: hidden;
    }
    .anim-stage-text { min-width: 0; flex: 1; }
    .anim-stage-title {
        font-size: 13.5px;
        font-weight: 800;
        color: #3b2718;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .anim-stage-sub {
        font-size: 12px;
        color: var(--muted);
        margin-top: 2px;
        line-height: 1.4;
    }

    /* SVG Keyframes (Tofu Packing, Truck Shipping, Done Pop) */
    @keyframes tofuDrop1 {
        0%, 10%   { transform: translateY(-10px); opacity: 0; }
        30%, 78%  { transform: translateY(3px); opacity: 1; }
        90%, 100% { transform: translateY(3px); opacity: 0; }
    }
    @keyframes tofuDrop2 {
        0%, 22%   { transform: translateY(-11px); opacity: 0; }
        42%, 78%  { transform: translateY(3px); opacity: 1; }
        90%, 100% { transform: translateY(3px); opacity: 0; }
    }
    @keyframes tofuDrop3 {
        0%, 34%   { transform: translateY(-12px); opacity: 0; }
        54%, 78%  { transform: translateY(3px); opacity: 1; }
        90%, 100% { transform: translateY(3px); opacity: 0; }
    }
    @keyframes boxBounce {
        0%, 50%, 100% { transform: translateY(0); }
        58% { transform: translateY(2px); }
    }
    @keyframes truckDrive {
        0%, 100% { transform: translate(0, 0); }
        25%      { transform: translate(1.5px, -1.5px); }
        50%      { transform: translate(0, 0); }
        75%      { transform: translate(-1.5px, -1px); }
    }
    @keyframes wheelSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    @keyframes roadMove {
        from { transform: translateX(0); }
        to   { transform: translateX(-18px); }
    }
    @keyframes windStreak {
        0%, 100% { opacity: 0.35; transform: translateX(0); }
        50%      { opacity: 0.95; transform: translateX(-4px); }
    }
    @keyframes donePop {
        0%   { transform: scale(0.8); }
        60%  { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    @keyframes courierPing {
        0%   { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.5); }
        70%  { box-shadow: 0 0 0 12px rgba(37, 99, 235, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }

    .svg-tofu-1 { animation: tofuDrop1 2.4s ease-in-out infinite; }
    .svg-tofu-2 { animation: tofuDrop2 2.4s ease-in-out infinite; }
    .svg-tofu-3 { animation: tofuDrop3 2.4s ease-in-out infinite; }
    .svg-box-body { animation: boxBounce 2.4s ease-in-out infinite; }
    .svg-truck-wrap { animation: truckDrive 1.1s ease-in-out infinite; }
    .svg-wheel { transform-box: fill-box; transform-origin: center; animation: wheelSpin 0.8s linear infinite; }
    .svg-road { animation: roadMove 0.7s linear infinite; }
    .svg-wind { animation: windStreak 0.9s ease-in-out infinite; }
    .svg-done-pop { animation: donePop 0.5s cubic-bezier(.22, 1, .36, 1) both; }
    .map-courier-pin {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #2563eb;
        border: 2.5px solid #ffffff;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        animation: courierPing 1.6s infinite;
    }
    .p-step-label {
        margin-top: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--muted);
    }
    .p-step.passed .p-step-label,
    .p-step.active .p-step-label {
        color: #3b2718;
        font-weight: 700;
    }

    .progress-eta-box {
        width: 250px;
        flex-shrink: 0;
        background: #fdf9ec;
        border-left: 1px solid var(--border);
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .eta-lbl {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #9e7b24;
        margin-bottom: 4px;
    }
    .eta-val {
        font-size: 14px;
        font-weight: 800;
        color: #3b2718;
        line-height: 1.4;
    }
    .eta-countdown {
        margin-top: 4px;
        font-size: 11.5px;
        font-weight: 700;
        color: #9e7b24;
    }
    .live-sync-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 600;
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 999px;
        padding: 3px 9px;
    }
    .live-sync-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #16a34a;
        animation: livePulse 1.8s ease-in-out infinite;
    }
    @keyframes livePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.85); }
    }

    /* FLEXIBLE TWO-COLUMN GRID */
    .track-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        gap: 18px;
        margin-bottom: 18px;
        align-items: stretch;
    }
    .track-grid:last-child { margin-bottom: 0; }

    .t-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-width: 0;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
    }
    .t-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 15px 20px;
        border-bottom: 1px solid var(--border);
        background: #fdfaf5;
    }
    .t-card-head h3 {
        font-size: 14.5px;
        font-weight: 800;
        color: #3b2718;
    }
    .t-card-body {
        padding: 18px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* GPS LEAFLET MAP */
    #trackingMap {
        width: 100%;
        height: 255px;
        border-radius: 9px;
        border: 1px solid var(--border);
        z-index: 1;
    }
    .btn-recenter {
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        border: 1px solid #ebd282;
        background: var(--yellow-bg);
        color: #3b2718;
        cursor: pointer;
    }
    .btn-recenter:hover { background: var(--yellow); }

    .map-info-bar {
        margin-top: 10px;
        padding: 9px 12px;
        border-radius: 8px;
        background: #f8f4ec;
        border: 1px solid var(--border);
        font-size: 12.5px;
        color: #4a3728;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .map-empty-box {
        height: 230px;
        border-radius: 9px;
        border: 1px dashed #d6c7b2;
        background: #faf7f2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px;
        color: var(--muted);
        font-size: 13px;
        gap: 6px;
    }

    /* VERTICAL STATUS HISTORY */
    .v-timeline {
        position: relative;
        padding-left: 22px;
        margin-top: 2px;
    }
    .v-timeline::before {
        content: '';
        position: absolute;
        left: 6px;
        top: 6px;
        bottom: 6px;
        width: 2px;
        background: #e8dfd3;
    }
    .v-item {
        position: relative;
        padding-bottom: 15px;
    }
    .v-item:last-child { padding-bottom: 0; }
    .v-dot {
        position: absolute;
        left: -22px;
        top: 3px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--white);
        border: 2px solid #d6c7b2;
    }
    .v-item.passed .v-dot {
        background: #16a34a;
        border-color: #16a34a;
    }
    .v-item.active .v-dot {
        background: var(--yellow);
        border: 2.5px solid #3b2718;
    }
    .v-item.bad .v-dot {
        background: #dc2626;
        border-color: #991b1b;
    }
    .v-row-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        flex-wrap: wrap;
    }
    .v-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--muted);
    }
    .v-item.passed .v-title,
    .v-item.active .v-title {
        color: #3b2718;
    }
    .v-item.bad .v-title { color: #b91c1c; }
    .v-time {
        font-size: 11px;
        color: var(--muted);
        white-space: nowrap;
    }
    .v-desc {
        font-size: 12px;
        color: #4a3728;
        margin-top: 2px;
        line-height: 1.45;
    }

    /* COURIER CARD */
    .courier-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f0e9dd;
        margin-bottom: 14px;
    }
    .courier-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #fdf9ec;
        border: 1.5px solid var(--yellow);
        color: #3b2718;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .courier-name {
        font-size: 14px;
        font-weight: 800;
        color: #3b2718;
    }
    .courier-phone {
        font-size: 12.5px;
        color: var(--muted);
        margin-top: 2px;
    }
    .courier-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }
    .meta-lbl {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--muted);
        margin-bottom: 4px;
    }
    .meta-val {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        line-height: 1.45;
        word-break: break-word;
    }
    .courier-foot-note {
        margin-top: auto;
        background: #f8f4ec;
        border: 1px solid #efe8dc;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12px;
        color: var(--muted);
    }

    /* ORDER INFO CARD */
    .order-kv {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: 13px;
        margin-bottom: 8px;
    }
    .order-kv span { color: var(--muted); }
    .order-kv strong { color: #3b2718; text-align: right; }
    .order-divider {
        border: none;
        border-top: 1px solid #f0e9dd;
        margin: 12px 0;
    }
    .prod-list {
        list-style: none;
        margin-bottom: 14px;
        font-size: 13px;
        color: #4a3728;
    }
    .prod-list li {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 5px 0;
        border-bottom: 1px dashed #f3ece0;
    }
    .prod-list li:last-child { border-bottom: none; }
    .order-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        border-radius: 8px;
        background: var(--yellow-bg);
        border: 1px solid #ebd282;
        margin-bottom: 14px;
        font-size: 13.5px;
        font-weight: 800;
        color: #3b2718;
    }
    .btn-invoice-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 10px 15px;
        background: var(--yellow);
        color: #3b2718;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        margin-top: auto;
        transition: background .15s;
    }
    .btn-invoice-pdf:hover { background: var(--yellow-dark); color: #3b2718; }

    .notice-inline {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 12.5px;
        margin-bottom: 16px;
        background: #fefce8;
        border: 1px solid #fde047;
        color: #854d0e;
        line-height: 1.5;
    }
    .notice-inline.bad {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    @media (max-width: 960px) {
        .progress-body { flex-direction: column; }
        .progress-stages-wrap { padding: 20px 16px; }
        .progress-eta-box {
            width: 100%;
            border-left: none;
            border-top: 1px solid var(--border);
            padding: 14px 18px;
        }
        .track-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .courier-meta-grid { grid-template-columns: 1fr; }
        #trackingMap { height: 220px; }
        .p-step-label { font-size: 11.5px; }
    }
</style>
@endpush

@section('pelanggan-content')
    <div id="trackNoticeContainer">
        @if($sale->shipping_status === 'waiting')
            <div class="notice-inline">
                Pesanan <strong>{{ $sale->invoice_no }}</strong> belum diproses untuk pengiriman karena masih menunggu konfirmasi Admin Pabrik Tahu ADR.
            </div>
        @elseif(in_array($sale->shipping_status, ['confirmed', 'packing'], true) && $sale->payment_status !== 'paid')
            <div class="notice-inline">
                Pesanan <strong>{{ $sale->invoice_no }}</strong> sedang menunggu pembayaran. Pengemasan dan pengiriman akan diproses setelah pembayaran lunas.
            </div>
        @elseif($sale->shipping_status === 'rejected')
            <div class="notice-inline bad">
                Pesanan ditolak oleh Admin{{ $sale->rejection_reason ? ': ' . $sale->rejection_reason : '.' }}
            </div>
        @elseif($sale->shipping_status === 'cancelled')
            <div class="notice-inline bad">
                Pesanan telah dibatalkan sehingga tidak dilanjutkan ke proses pengiriman.
            </div>
        @endif
    </div>

    @php
        $fillPercent = match ($deliveryStage) {
            2 => 50,
            3 => 100,
            default => 0,
        };

        $hasCoords = !$sale->is_pickup && $sale->latitude !== null && $sale->longitude !== null;
    @endphp

    {{-- B. RINGKASAN & PROGRESS STATUS PENGIRIMAN --}}
    <div class="track-summary-bar">
        <div class="track-summary-top">
            <div class="track-inv-wrap">
                <span class="track-inv-code">{{ $sale->invoice_no }}</span>
                <span class="track-method-chip">{{ $sale->pickup_label }}</span>
                @if(!$sale->is_pickup && $sale->distance_km !== null && (float) $sale->distance_km > 0)
                    <span class="track-method-chip" style="background: #f8f4ec; border-color: var(--border); color: #4a3728;">
                        Jarak {{ number_format($sale->distance_km, 1, ',', '.') }} km
                    </span>
                @endif
                <span class="live-sync-pill" id="liveSyncPill" title="Status diperbarui otomatis secara real-time">
                    <span class="live-sync-dot" id="liveSyncDot"></span>
                    <span id="liveSyncText">Real-time • {{ now()->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</span>
                </span>
            </div>
            <span class="badge-status {{ $sale->customer_shipping_badge_class }} track-status-pill" id="trackStatusPill">
                <span class="dot"></span>
                <span id="trackStatusLabel">{{ $sale->customer_shipping_label }}</span>
            </span>
        </div>

        <div class="progress-body">
            <div class="progress-stages-wrap">
                <div class="progress-track">
                    <div class="progress-line-bg">
                        <div class="progress-line-fill {{ in_array($deliveryStage, [1, 2], true) ? 'flowing' : '' }}" id="progressLineFill" style="width: {{ $fillPercent }}%;"></div>
                    </div>

                    {{-- Tahap 1: Dikemas --}}
                    <div class="p-step {{ $deliveryStage > 1 ? 'passed' : ($deliveryStage === 1 ? 'active' : '') }}" id="trackStep1">
                        <div class="p-circle" id="trackStep1Circle">
                            @if($deliveryStage > 1)
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            @elseif($deliveryStage === 1)
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                            @else
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>
                            @endif
                        </div>
                        <div class="p-step-label">{{ $sale->is_pickup ? 'Disiapkan' : 'Dikemas' }}</div>
                    </div>

                    {{-- Tahap 2: Dalam Perjalanan --}}
                    <div class="p-step {{ $deliveryStage > 2 ? 'passed' : ($deliveryStage === 2 ? 'active' : '') }}" id="trackStep2">
                        <div class="p-circle" id="trackStep2Circle">
                            @if($deliveryStage > 2)
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            @elseif($deliveryStage === 2)
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                            @else
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>
                            @endif
                        </div>
                        <div class="p-step-label">{{ $sale->is_pickup ? 'Siap Diambil' : 'Dalam Perjalanan' }}</div>
                    </div>

                    {{-- Tahap 3: Tiba / Selesai --}}
                    <div class="p-step {{ $deliveryStage >= 3 ? 'passed' : '' }}" id="trackStep3">
                        <div class="p-circle" id="trackStep3Circle">
                            @if($deliveryStage >= 3)
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            @else
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>
                            @endif
                        </div>
                        <div class="p-step-label">Tiba / Selesai</div>
                    </div>
                </div>
            </div>

            <div class="progress-eta-box">
                <div class="eta-lbl">Estimasi Tiba</div>
                <div class="eta-val" id="etaVal">{{ $etaDisplay }}</div>
                <div class="eta-countdown" id="etaCountdown" style="{{ $etaIso ? '' : 'display: none;' }}"></div>
            </div>
        </div>

        {{-- ANIMASI TAHAPAN INTERAKTIF --}}
        <div class="anim-stage-bar" id="animStageBar">
            <div class="anim-stage-visual" id="animStageVisual"></div>
            <div class="anim-stage-text">
                <div class="anim-stage-title" id="animStageTitle">{{ $sale->customer_shipping_label }}</div>
                <div class="anim-stage-sub" id="animStageSub">Memuat status pelacakan...</div>
            </div>
        </div>
    </div>

    {{-- C & D. BAGIAN TENGAH: PETA RUTE GPS + RIWAYAT PERUBAHAN STATUS --}}
    <div class="track-grid">
        <div class="t-card">
            <div class="t-card-head">
                <h3>Peta Rute Pengiriman</h3>
                @if($hasCoords || $sale->is_pickup)
                    <button type="button" class="btn-recenter" onclick="recenterTrackingMap()">Pusatkan Peta</button>
                @endif
            </div>

            <div class="t-card-body">
                @if($hasCoords || $sale->is_pickup)
                    <div id="trackingMap"></div>
                @else
                    <div class="map-empty-box">
                        <strong style="color: #3b2718;">Lokasi GPS tujuan belum tersedia</strong>
                        <span>Koordinat pin peta tidak tersimpan pada pesanan ini.</span>
                    </div>
                @endif

                <div class="map-info-bar">
                    <div>
                        @if($sale->is_pickup)
                            Lokasi Pengambilan: <strong>{{ $factoryName }}</strong>
                        @else
                            Rute: <strong>{{ $factoryName }}</strong> → <strong>{{ $sale->delivery_address ?: 'Tujuan Pelanggan' }}</strong>
                        @endif
                    </div>
                    <div>
                        @if(!$sale->is_pickup && $sale->distance_km !== null && (float) $sale->distance_km > 0)
                            <strong>Jarak: {{ number_format($sale->distance_km, 1, ',', '.') }} km</strong>
                        @elseif(!$sale->is_pickup)
                            <span>Jarak pengiriman belum tersedia</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="t-card">
            <div class="t-card-head">
                <h3>Riwayat Perubahan Status</h3>
            </div>

            <div class="t-card-body">
                <div class="v-timeline" id="vTimeline">
                    @foreach($timelineSteps as $step)
                        @php
                            $stateClass = '';
                            if (!empty($step['is_bad'])) {
                                $stateClass = 'bad';
                            } elseif ($step['key'] === $activeTimelineKey) {
                                $stateClass = 'active';
                            } elseif ($step['reached']) {
                                $stateClass = 'passed';
                            }
                        @endphp
                        <div class="v-item {{ $stateClass }}">
                            <div class="v-dot"></div>
                            <div class="v-row-top">
                                <span class="v-title">{{ $step['title'] }}</span>
                                <span class="v-time">
                                    @if(!empty($step['time']))
                                        {{ $step['time']->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                    @else
                                        Belum diproses
                                    @endif
                                </span>
                            </div>
                            <div class="v-desc">{{ $step['description'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- E & F. BAGIAN BAWAH: INFORMASI KURIR & PENGIRIMAN + INFO PESANAN --}}
    <div class="track-grid">
        <div class="t-card">
            <div class="t-card-head">
                <h3>Informasi Kurir &amp; Pengiriman</h3>
            </div>

            <div class="t-card-body">
                <div class="courier-row">
                    <div class="courier-avatar" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div>
                        <div class="courier-name" id="courierName">
                            @if($sale->is_pickup)
                                Tidak diperlukan (Ambil Sendiri)
                            @else
                                {{ $sale->courier_name ?: 'Belum ditentukan' }}
                            @endif
                        </div>
                        <div class="courier-phone">
                            Nomor Telepon Kurir:
                            <strong id="courierPhone">
                                @if($sale->is_pickup)
                                    -
                                @else
                                    {{ $sale->courier_phone ?: 'Belum ditentukan' }}
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="courier-meta-grid">
                    <div>
                        <div class="meta-lbl">{{ $sale->is_pickup ? 'Lokasi Pengambilan' : 'Alamat Pengiriman' }}</div>
                        <div class="meta-val">{{ $sale->delivery_address ?: 'Belum ditentukan' }}</div>
                    </div>
                    <div>
                        <div class="meta-lbl">Catatan Pengiriman</div>
                        <div class="meta-val" id="shippingNotes">{{ $sale->shipping_notes ?: ($sale->notes ?: 'Belum ditentukan') }}</div>
                    </div>
                </div>

                <div class="courier-foot-note" id="courierFootNote">
                    @if($sale->shipping_status === 'waiting')
                        Pesanan belum diproses untuk pengiriman.
                    @elseif($sale->tracking_estimate && !$sale->is_pickup)
                        {{ $sale->tracking_estimate }}
                    @else
                        Status pengiriman diperbarui langsung sesuai data transaksi pada sistem.
                    @endif
                </div>
            </div>
        </div>

        <div class="t-card">
            <div class="t-card-head">
                <h3>Info Pesanan</h3>
            </div>

            <div class="t-card-body">
                <div class="order-kv">
                    <span>Nomor Pesanan</span>
                    <strong>{{ $sale->invoice_no }}</strong>
                </div>
                <div class="order-kv">
                    <span>Tanggal Pemesanan</span>
                    <strong>{{ \Carbon\Carbon::parse($sale->date)->translatedFormat('d F Y') }}</strong>
                </div>
                <div class="order-kv" style="margin-bottom: 0;">
                    <span>Metode Pengambilan</span>
                    <strong>{{ $sale->pickup_label }}</strong>
                </div>

                <hr class="order-divider">

                <div class="meta-lbl" style="margin-bottom: 6px;">Produk</div>
                <ul class="prod-list">
                    @forelse($sale->items as $item)
                        <li>
                            <span>{{ $item->product ? $item->product->name : 'Produk Tahu' }} × {{ number_format($item->qty, 0, ',', '.') }} {{ $item->product ? $item->product->unit : '' }}</span>
                            <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        </li>
                    @empty
                        <li style="color: var(--muted);">Tidak ada data produk.</li>
                    @endforelse
                </ul>

                <div class="order-total-row">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('pelanggan.invoicePdf', $sale->id) }}" class="btn-invoice-pdf">
                    ⬇ Unduh Invoice PDF
                </a>
            </div>
        </div>
    </div>
@endsection

@push('pelanggan-scripts')
<script>
const TRACK_STATUS_URL = @json(route('pelanggan.trackStatus', $sale->id));
const TRACK_INVOICE_NO = @json($sale->invoice_no);
let currentEtaIso = @json($etaIso);
let currentShippingStatus = @json($sale->shipping_status ?: 'waiting');
let currentDeliveryStage = {{ (int) $deliveryStage }};
let currentIsPickup = {{ $sale->is_pickup ? 'true' : 'false' }};
let shippedAtMs = {{ $sale->shipped_at ? $sale->shipped_at->valueOf() : 'null' }};
let trackingPollTimer = null;

const SVG_STAGE_PACKING = `
<svg width="76" height="50" viewBox="0 0 64 46" fill="none">
    <rect class="svg-tofu-1" x="18" y="11" width="13" height="11" rx="2" fill="#fffbeb" stroke="#d97706" stroke-width="1.4"/>
    <rect class="svg-tofu-2" x="33" y="10" width="13" height="11" rx="2" fill="#fde68a" stroke="#b45309" stroke-width="1.4"/>
    <rect class="svg-tofu-3" x="25" y="8" width="14" height="11" rx="2" fill="#fef3c7" stroke="#d97706" stroke-width="1.4"/>
    <g class="svg-box-body">
        <path d="M15 23L21 17.5H43L49 23Z" fill="#925e28"/>
        <path d="M15 23L9 17.5L18.5 15.5L21 17.5" fill="#d49b57" stroke="#854d0e" stroke-width="1.2" stroke-linejoin="round"/>
        <path d="M49 23L55 17.5L45.5 15.5L43 17.5" fill="#d49b57" stroke="#854d0e" stroke-width="1.2" stroke-linejoin="round"/>
        <rect x="15" y="23" width="34" height="19" rx="2.5" fill="#c08a4b" stroke="#854d0e" stroke-width="1.4"/>
        <path d="M15 27.5H49" stroke="#925e28" stroke-width="1.2"/>
        <rect x="26.5" y="31" width="11" height="4.5" rx="1" fill="#fde68a" opacity="0.88"/>
    </g>
</svg>`;

const SVG_STAGE_SHIPPING = `
<svg width="78" height="48" viewBox="0 0 68 46" fill="none">
    <line x1="2" y1="39" x2="66" y2="39" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"/>
    <g class="svg-road">
        <line x1="4" y1="42" x2="14" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
        <line x1="22" y1="42" x2="32" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
        <line x1="40" y1="42" x2="50" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
        <line x1="58" y1="42" x2="68" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
    </g>
    <g class="svg-truck-wrap">
        <g class="svg-wind">
            <line x1="4" y1="16" x2="11" y2="16" stroke="#60a5fa" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="6" y1="22" x2="12" y2="22" stroke="#93c5fd" stroke-width="1.6" stroke-linecap="round"/>
        </g>
        <g>
            <rect x="13" y="11" width="26" height="19" rx="2.5" fill="#ebd282" stroke="#3b2718" stroke-width="1.5"/>
            <rect x="17" y="16" width="10" height="4" rx="1" fill="#3b2718" opacity="0.22"/>
            <path d="M39 16H49.5L55 22.5V30H39V16Z" fill="#ffffff" stroke="#1e40af" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M41.5 18.5H48L52 23H41.5V18.5Z" fill="#60a5fa"/>
            <rect x="53" y="25" width="2.5" height="2.5" rx="0.8" fill="#fbbf24"/>
        </g>
        <g class="svg-wheel">
            <circle cx="22" cy="32.5" r="4.6" fill="#1e293b" stroke="#ffffff" stroke-width="1.5"/>
            <line x1="22" y1="29" x2="22" y2="36" stroke="#94a3b8" stroke-width="1.2"/>
            <line x1="18.5" y1="32.5" x2="25.5" y2="32.5" stroke="#94a3b8" stroke-width="1.2"/>
        </g>
        <g class="svg-wheel">
            <circle cx="47" cy="32.5" r="4.6" fill="#1e293b" stroke="#ffffff" stroke-width="1.5"/>
            <line x1="47" y1="29" x2="47" y2="36" stroke="#94a3b8" stroke-width="1.2"/>
            <line x1="43.5" y1="32.5" x2="50.5" y2="32.5" stroke="#94a3b8" stroke-width="1.2"/>
        </g>
    </g>
</svg>`;

const SVG_STAGE_DONE = `
<svg class="svg-done-pop" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10" fill="#dcfce7"></circle>
    <polyline points="8 12.5 11 15.5 16.5 9.5"></polyline>
</svg>`;

const SVG_STAGE_WAIT = `
<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="9.5" fill="#fef9c3"></circle>
    <polyline points="12 7 12 12 15.5 14"></polyline>
</svg>`;

const SVG_STAGE_BAD = `
<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="9.5" fill="#fee2e2"></circle>
    <line x1="15" y1="9" x2="9" y2="15"></line>
    <line x1="9" y1="9" x2="15" y2="15"></line>
</svg>`;

function renderAnimStage(stage, status, isPickup, estimateText) {
    const visualEl = document.getElementById('animStageVisual');
    const titleEl = document.getElementById('animStageTitle');
    const subEl = document.getElementById('animStageSub');
    if (!visualEl || !titleEl || !subEl) return;

    if (status === 'cancelled' || status === 'rejected') {
        visualEl.innerHTML = SVG_STAGE_BAD;
        titleEl.textContent = status === 'rejected' ? 'Pesanan Ditolak' : 'Pesanan Dibatalkan';
        subEl.textContent = 'Proses pengiriman dihentikan.';
        return;
    }

    if (stage >= 3) {
        visualEl.innerHTML = SVG_STAGE_DONE;
        titleEl.textContent = isPickup ? 'Pesanan Telah Diambil' : 'Pesanan Telah Tiba / Selesai';
        subEl.textContent = estimateText || 'Terima kasih telah memesan di Pabrik Tahu ADR.';
    } else if (stage === 2) {
        visualEl.innerHTML = isPickup ? SVG_STAGE_DONE : SVG_STAGE_SHIPPING;
        titleEl.textContent = isPickup ? 'Pesanan Siap Diambil di Pabrik' : 'Kurir Sedang Dalam Perjalanan';
        subEl.textContent = estimateText || (isPickup ? 'Silakan ambil pesanan Anda di Pabrik Tahu ADR.' : 'Tahu segar sedang diantar menuju lokasi Anda.');
    } else if (stage === 1) {
        visualEl.innerHTML = SVG_STAGE_PACKING;
        titleEl.textContent = isPickup ? 'Pesanan Sedang Disiapkan' : 'Pesanan Sedang Dikemas';
        subEl.textContent = estimateText || 'Tim Pabrik Tahu ADR sedang menyiapkan pesanan Anda.';
    } else {
        visualEl.innerHTML = SVG_STAGE_WAIT;
        titleEl.textContent = status === 'waiting' ? 'Menunggu Konfirmasi Admin' : 'Menunggu Pembayaran';
        subEl.textContent = status === 'waiting'
            ? 'Pesanan akan diproses setelah dikonfirmasi oleh Admin.'
            : 'Selesaikan pembayaran agar pesanan segera dikemas.';
    }
}

const ICON_CHECK = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
const ICON_BOX = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>';
const ICON_TRUCK = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>';
const ICON_DOT = '<span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>';

function updateEtaCountdown() {
    const el = document.getElementById('etaCountdown');
    if (!el) return;

    if (!currentEtaIso || ['delivered', 'cancelled', 'rejected'].includes(currentShippingStatus)) {
        el.style.display = 'none';
        el.textContent = '';
        return;
    }

    const diffMs = new Date(currentEtaIso).getTime() - Date.now();
    el.style.display = 'block';

    if (diffMs <= 0) {
        el.textContent = 'Memperbarui status otomatis...';
        return;
    }

    const totalSec = Math.floor(diffMs / 1000);
    const hours = Math.floor(totalSec / 3600);
    const mins = Math.floor((totalSec % 3600) / 60);
    const secs = totalSec % 60;
    const pad = n => String(n).padStart(2, '0');
    el.textContent = 'Sisa waktu: ' + pad(hours) + ':' + pad(mins) + ':' + pad(secs);
}

function renderTrackNotice(data) {
    const container = document.getElementById('trackNoticeContainer');
    if (!container) return;
    container.textContent = '';

    let text = '';
    let isBad = false;
    if (data.shipping_status === 'waiting') {
        text = 'Pesanan ' + TRACK_INVOICE_NO + ' belum diproses untuk pengiriman karena masih menunggu konfirmasi Admin Pabrik Tahu ADR.';
    } else if (['confirmed', 'packing'].includes(data.shipping_status) && data.payment_status !== 'paid') {
        text = 'Pesanan ' + TRACK_INVOICE_NO + ' sedang menunggu pembayaran. Pengemasan dan pengiriman akan diproses setelah pembayaran lunas.';
    } else if (data.shipping_status === 'rejected') {
        isBad = true;
        text = 'Pesanan ditolak oleh Admin.';
    } else if (data.shipping_status === 'cancelled') {
        isBad = true;
        text = 'Pesanan telah dibatalkan sehingga tidak dilanjutkan ke proses pengiriman.';
    }

    if (text) {
        const div = document.createElement('div');
        div.className = 'notice-inline' + (isBad ? ' bad' : '');
        div.textContent = text;
        container.appendChild(div);
    }
}

function applyTrackingPayload(data) {
    currentShippingStatus = data.shipping_status;
    currentEtaIso = data.eta_iso || null;

    const pill = document.getElementById('trackStatusPill');
    const pillLabel = document.getElementById('trackStatusLabel');
    if (pill && pillLabel) {
        pill.className = 'badge-status ' + data.status_badge_class + ' track-status-pill';
        pillLabel.textContent = data.status_label;
    }

    const fill = document.getElementById('progressLineFill');
    if (fill) {
        fill.style.width = data.delivery_stage >= 3 ? '100%' : (data.delivery_stage === 2 ? '50%' : '0%');
        fill.classList.toggle('flowing', data.delivery_stage === 1 || data.delivery_stage === 2);
    }

    currentDeliveryStage = data.delivery_stage;
    renderAnimStage(data.delivery_stage, data.shipping_status, data.is_pickup, data.tracking_estimate);
    if (typeof updateCourierMarkerOnMap === 'function') {
        updateCourierMarkerOnMap();
    }

    const stageConfigs = [
        { id: 'trackStep1', circleId: 'trackStep1Circle', idx: 1, activeIcon: ICON_BOX },
        { id: 'trackStep2', circleId: 'trackStep2Circle', idx: 2, activeIcon: ICON_TRUCK },
        { id: 'trackStep3', circleId: 'trackStep3Circle', idx: 3, activeIcon: ICON_CHECK },
    ];
    stageConfigs.forEach(cfg => {
        const stepEl = document.getElementById(cfg.id);
        const circleEl = document.getElementById(cfg.circleId);
        if (!stepEl || !circleEl) return;

        let cls = 'p-step';
        if (cfg.idx < data.delivery_stage || (cfg.idx === 3 && data.delivery_stage >= 3)) {
            cls += ' passed';
            circleEl.innerHTML = ICON_CHECK;
        } else if (cfg.idx === data.delivery_stage) {
            cls += ' active';
            circleEl.innerHTML = cfg.activeIcon;
        } else {
            circleEl.innerHTML = ICON_DOT;
        }
        stepEl.className = cls;
    });

    const etaVal = document.getElementById('etaVal');
    if (etaVal) etaVal.textContent = data.eta_display;
    updateEtaCountdown();

    const syncText = document.getElementById('liveSyncText');
    if (syncText && data.server_time_wib) {
        syncText.textContent = 'Real-time • ' + data.server_time_wib;
    }

    const timelineEl = document.getElementById('vTimeline');
    if (timelineEl && Array.isArray(data.timeline)) {
        timelineEl.textContent = '';
        data.timeline.forEach(step => {
            const item = document.createElement('div');
            item.className = 'v-item' + (step.state ? ' ' + step.state : '');

            const dot = document.createElement('div');
            dot.className = 'v-dot';

            const rowTop = document.createElement('div');
            rowTop.className = 'v-row-top';

            const title = document.createElement('span');
            title.className = 'v-title';
            title.textContent = step.title;

            const time = document.createElement('span');
            time.className = 'v-time';
            time.textContent = step.time_formatted;

            rowTop.appendChild(title);
            rowTop.appendChild(time);

            const desc = document.createElement('div');
            desc.className = 'v-desc';
            desc.textContent = step.description;

            item.appendChild(dot);
            item.appendChild(rowTop);
            item.appendChild(desc);
            timelineEl.appendChild(item);
        });
    }

    const courierName = document.getElementById('courierName');
    const courierPhone = document.getElementById('courierPhone');
    const shippingNotes = document.getElementById('shippingNotes');
    const courierFoot = document.getElementById('courierFootNote');
    if (courierName) courierName.textContent = data.courier_name;
    if (courierPhone) courierPhone.textContent = data.courier_phone;
    if (shippingNotes) shippingNotes.textContent = data.shipping_notes;
    if (courierFoot) {
        if (data.shipping_status === 'waiting') {
            courierFoot.textContent = 'Pesanan belum diproses untuk pengiriman.';
        } else if (data.tracking_estimate && !data.is_pickup) {
            courierFoot.textContent = data.tracking_estimate;
        } else {
            courierFoot.textContent = 'Status pengiriman diperbarui langsung sesuai data transaksi pada sistem.';
        }
    }

    renderTrackNotice(data);

    if (['delivered', 'cancelled', 'rejected'].includes(data.shipping_status) && trackingPollTimer) {
        clearInterval(trackingPollTimer);
        trackingPollTimer = null;
        const dotEl = document.getElementById('liveSyncDot');
        if (dotEl) dotEl.style.animation = 'none';
    }
}

async function pollTrackingStatus() {
    if (document.hidden) return;
    try {
        const res = await fetch(TRACK_STATUS_URL, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            cache: 'no-store'
        });
        if (!res.ok) return;
        const data = await res.json();
        applyTrackingPayload(data);
    } catch (e) {
        // Ignore transient network errors and retry on next interval
    }
}

document.addEventListener('DOMContentLoaded', function () {
    renderAnimStage(
        currentDeliveryStage,
        currentShippingStatus,
        currentIsPickup,
        @json($sale->tracking_estimate)
    );
    updateEtaCountdown();
    setInterval(updateEtaCountdown, 1000);

    if (!['delivered', 'cancelled', 'rejected'].includes(currentShippingStatus)) {
        trackingPollTimer = setInterval(pollTrackingStatus, 15000);
    } else {
        const dotEl = document.getElementById('liveSyncDot');
        if (dotEl) dotEl.style.animation = 'none';
    }
});
</script>
@if($hasCoords || $sale->is_pickup)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const TRACK_FACTORY_LAT = {{ $factoryLat }};
const TRACK_FACTORY_LNG = {{ $factoryLng }};
const TRACK_FACTORY_NAME = @json($factoryName);
const TRACK_HAS_DEST = {{ $hasCoords ? 'true' : 'false' }};
const TRACK_DEST_LAT = {{ $hasCoords ? (float) $sale->latitude : $factoryLat }};
const TRACK_DEST_LNG = {{ $hasCoords ? (float) $sale->longitude : $factoryLng }};
const TRACK_DEST_ADDR = @json($sale->delivery_address ?: 'Tujuan Pelanggan');

let trackingMap, trackingBounds, courierMarker;

function updateCourierMarkerOnMap() {
    if (!trackingMap || !TRACK_HAS_DEST || typeof L === 'undefined') return;

    if (currentDeliveryStage !== 2) {
        if (courierMarker) {
            trackingMap.removeLayer(courierMarker);
            courierMarker = null;
        }
        return;
    }

    let progress = 0.55;
    if (shippedAtMs && currentEtaIso) {
        const etaMs = new Date(currentEtaIso).getTime();
        if (etaMs > shippedAtMs) {
            progress = Math.min(0.92, Math.max(0.12, (Date.now() - shippedAtMs) / (etaMs - shippedAtMs)));
        }
    }

    const curLat = TRACK_FACTORY_LAT + (TRACK_DEST_LAT - TRACK_FACTORY_LAT) * progress;
    const curLng = TRACK_FACTORY_LNG + (TRACK_DEST_LNG - TRACK_FACTORY_LNG) * progress;

    if (!courierMarker) {
        const courierIcon = L.divIcon({
            html: '<div class="map-courier-pin" title="Kurir Dalam Perjalanan"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg></div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });
        courierMarker = L.marker([curLat, curLng], { icon: courierIcon })
            .bindPopup('<strong>Kurir Dalam Perjalanan</strong><br>Menuju lokasi pelanggan')
            .addTo(trackingMap);
    } else {
        courierMarker.setLatLng([curLat, curLng]);
    }
}

function initTrackingMap() {
    if (typeof L === 'undefined') return;
    const mapEl = document.getElementById('trackingMap');
    if (!mapEl) return;

    trackingMap = L.map('trackingMap').setView([TRACK_FACTORY_LAT, TRACK_FACTORY_LNG], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(trackingMap);

    L.circle([TRACK_FACTORY_LAT, TRACK_FACTORY_LNG], {
        radius: 5000, color: '#16a34a', weight: 1.5, dashArray: '6 5',
        fillColor: '#16a34a', fillOpacity: 0.06
    }).addTo(trackingMap);

    L.circle([TRACK_FACTORY_LAT, TRACK_FACTORY_LNG], {
        radius: 10000, color: '#d97706', weight: 1.5, dashArray: '6 5',
        fillColor: '#ebd282', fillOpacity: 0.05
    }).addTo(trackingMap);

    const factoryIcon = L.divIcon({
        html: '<div style="background:#3b2718;color:#ebd282;font-size:10.5px;font-weight:800;padding:4px 8px;border-radius:6px;white-space:nowrap;border:1.5px solid #ebd282;box-shadow:0 2px 8px rgba(0,0,0,0.25);">' + TRACK_FACTORY_NAME + '</div>',
        className: '',
        iconAnchor: [55, 14]
    });
    L.marker([TRACK_FACTORY_LAT, TRACK_FACTORY_LNG], { icon: factoryIcon })
        .bindPopup('<strong>' + TRACK_FACTORY_NAME + '</strong><br>Lokasi asal pengiriman')
        .addTo(trackingMap);

    if (TRACK_HAS_DEST) {
        const destIcon = L.divIcon({
            html: '<div style="background:#ffffff;color:#3b2718;font-size:10.5px;font-weight:800;padding:4px 8px;border-radius:6px;white-space:nowrap;border:2px solid #3b2718;box-shadow:0 2px 8px rgba(0,0,0,0.22);">Tujuan Pelanggan</div>',
            className: '',
            iconAnchor: [55, 14]
        });
        L.marker([TRACK_DEST_LAT, TRACK_DEST_LNG], { icon: destIcon })
            .bindPopup('<strong>Tujuan Pelanggan</strong><br>' + TRACK_DEST_ADDR)
            .addTo(trackingMap);

        L.polyline(
            [[TRACK_FACTORY_LAT, TRACK_FACTORY_LNG], [TRACK_DEST_LAT, TRACK_DEST_LNG]],
            { color: '#3b2718', weight: 3, dashArray: '7 6', opacity: 0.85 }
        ).addTo(trackingMap);

        trackingBounds = L.latLngBounds(
            [TRACK_FACTORY_LAT, TRACK_FACTORY_LNG],
            [TRACK_DEST_LAT, TRACK_DEST_LNG]
        );
        trackingMap.fitBounds(trackingBounds, { padding: [42, 42], maxZoom: 15 });
        updateCourierMarkerOnMap();
    }
}

function recenterTrackingMap() {
    if (!trackingMap) return;
    if (trackingBounds) {
        trackingMap.fitBounds(trackingBounds, { padding: [42, 42], maxZoom: 15 });
    } else {
        trackingMap.setView([TRACK_FACTORY_LAT, TRACK_FACTORY_LNG], 13);
    }
}

document.addEventListener('DOMContentLoaded', initTrackingMap);
</script>
@endif
@endpush
