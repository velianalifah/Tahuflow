@php
    $stageType = match ($stepIndex) {
        2 => 'packing',
        3 => 'shipping',
        4 => 'delivered',
        default => 'waiting',
    };
@endphp
<div class="anim-stage {{ $stageType }}">
    <div class="anim-stage-visual">
        @if($stepIndex === 2)
            <svg width="78" height="58" viewBox="0 0 64 46" fill="none">
                <!-- 3 potong tahu besar jatuh masuk ke dalam kardus -->
                <rect class="svg-tofu-1" x="18" y="11" width="13" height="11" rx="2" fill="#fffbeb" stroke="#d97706" stroke-width="1.4"/>
                <rect class="svg-tofu-2" x="33" y="10" width="13" height="11" rx="2" fill="#fde68a" stroke="#b45309" stroke-width="1.4"/>
                <rect class="svg-tofu-3" x="25" y="8" width="14" height="11" rx="2" fill="#fef3c7" stroke="#d97706" stroke-width="1.4"/>
                <!-- Kardus terbuka -->
                <g class="svg-box-body">
                    <!-- Bagian dalam kardus -->
                    <path d="M15 23L21 17.5H43L49 23Z" fill="#925e28"/>
                    <!-- Flap kiri & kanan terbuka -->
                    <path d="M15 23L9 17.5L18.5 15.5L21 17.5" fill="#d49b57" stroke="#854d0e" stroke-width="1.2" stroke-linejoin="round"/>
                    <path d="M49 23L55 17.5L45.5 15.5L43 17.5" fill="#d49b57" stroke="#854d0e" stroke-width="1.2" stroke-linejoin="round"/>
                    <!-- Badan depan kardus -->
                    <rect x="15" y="23" width="34" height="19" rx="2.5" fill="#c08a4b" stroke="#854d0e" stroke-width="1.4"/>
                    <path d="M15 27.5H49" stroke="#925e28" stroke-width="1.2"/>
                    <rect x="26.5" y="31" width="11" height="4.5" rx="1" fill="#fde68a" opacity="0.88"/>
                </g>
            </svg>
        @elseif($stepIndex === 3)
            <svg width="82" height="56" viewBox="0 0 68 46" fill="none">
                <!-- Jalan bergerak -->
                <line x1="2" y1="39" x2="66" y2="39" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"/>
                <g class="svg-road">
                    <line x1="4" y1="42" x2="14" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="22" y1="42" x2="32" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="40" y1="42" x2="50" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
                    <line x1="58" y1="42" x2="68" y2="42" stroke="#60a5fa" stroke-width="1.6" stroke-linecap="round"/>
                </g>
                <!-- Truk berjalan -->
                <g class="svg-truck-wrap">
                    <g class="svg-wind">
                        <line x1="4" y1="16" x2="11" y2="16" stroke="#60a5fa" stroke-width="1.8" stroke-linecap="round"/>
                        <line x1="6" y1="22" x2="12" y2="22" stroke="#93c5fd" stroke-width="1.6" stroke-linecap="round"/>
                    </g>
                    <g class="svg-truck-body">
                        <!-- Bak kargo -->
                        <rect x="13" y="11" width="26" height="19" rx="2.5" fill="#ebd282" stroke="#3b2718" stroke-width="1.5"/>
                        <rect x="17" y="16" width="10" height="4" rx="1" fill="#3b2718" opacity="0.22"/>
                        <!-- Kabin depan -->
                        <path d="M39 16H49.5L55 22.5V30H39V16Z" fill="#ffffff" stroke="#1e40af" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M41.5 18.5H48L52 23H41.5V18.5Z" fill="#60a5fa"/>
                        <!-- Lampu depan -->
                        <rect x="53" y="25" width="2.5" height="2.5" rx="0.8" fill="#fbbf24"/>
                    </g>
                    <!-- Roda berputar -->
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
            </svg>
        @elseif($stepIndex === 4)
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" fill="#dcfce7"></circle>
                <polyline points="8 12.5 11 15.5 16.5 9.5"></polyline>
            </svg>
        @else
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9.5" fill="#fef9c3"></circle>
                <polyline points="12 7 12 12 15.5 14"></polyline>
            </svg>
        @endif
    </div>
    <div class="anim-stage-info">
        <div class="anim-stage-title">
            @if($stepIndex === 2)
                <span>Sedang Dikemas</span>
                <span class="pack-live-dot"></span>
            @elseif($stepIndex === 3)
                <span>Dalam Pengiriman</span>
                <span class="ship-live-dot"></span>
            @elseif($stepIndex === 4)
                <span>Pesanan Telah Sampai</span>
            @else
                <span>Menunggu Konfirmasi Admin</span>
            @endif
        </div>
        @if($stepIndex === 2)
            @if($order->tracking_estimate)
                <div class="anim-stage-sub">{{ $order->tracking_estimate }}</div>
            @endif
        @elseif($stepIndex === 3)
            @if($order->tracking_estimate)
                <div class="anim-stage-sub">{{ $order->tracking_estimate }}</div>
            @endif
        @elseif($stepIndex === 4)
            @if($order->tracking_estimate)
                <div class="anim-stage-sub">{{ $order->tracking_estimate }}</div>
            @endif
        @else
            <div class="anim-stage-sub">Menunggu konfirmasi admin.</div>
        @endif
    </div>
</div>
