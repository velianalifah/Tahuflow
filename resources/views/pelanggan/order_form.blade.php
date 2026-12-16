@extends('layouts.app')

@section('title', 'Pesan Tahu Daring — TahuFlow')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
    .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .tb-left { display: flex; align-items: center; gap: 10px; min-width: 0; flex: 1; }
    .tb-left h2 { font-size: 15px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .btn-back { padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: 7px; border: 1px solid var(--border); background: var(--white); text-decoration: none; color: var(--text); cursor: pointer; white-space: nowrap; flex-shrink: 0; }

    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
    .grid-order { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; padding: 20px 22px; margin-bottom: 18px; box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03); }
    .card-head-inline { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid #f3ece0; }
    .card-title-wrap { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .card-bar-icon { width: 4px; height: 22px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #7c4d2b 100%); flex-shrink: 0; }
    .card-title { font-size: 14.5px; font-weight: 800; color: #3b2718; margin-bottom: 0; }

    .f-group { margin-bottom: 15px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #4a3728; margin-bottom: 6px; }
    .f-input { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 7px; font-size: 13px; outline: none; font-family: inherit; }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235,210,130,0.14); }

    .item-row { display: grid; grid-template-columns: 2fr 110px 1fr 34px; gap: 10px; align-items: center; padding: 10px 0; border-bottom: 1px solid #efe8dc; }
    .item-row:first-child { padding-top: 0; }
    .item-row:last-child { border-bottom: none; padding-bottom: 0; }
    .qty-wrap { position: relative; display: flex; align-items: center; }
    .qty-prefix { position: absolute; left: 10px; font-size: 11.5px; font-weight: 700; color: var(--muted); pointer-events: none; }
    .qty-wrap .qty-input { padding-left: 42px; text-align: right; font-weight: 700; }
    .btn-remove { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 7px; height: 34px; width: 34px; cursor: pointer; font-weight: bold; transition: background .15s; }
    .btn-remove:hover { background: #fee2e2; }

    /* CUSTOM PRODUCT PICKER */
    .prod-picker { position: relative; width: 100%; }
    .prod-picker-btn {
        width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px;
        background: #ffffff; color: var(--text); font-family: inherit; font-size: 13px;
        display: flex; align-items: center; justify-content: space-between; gap: 8px;
        cursor: pointer; text-align: left; transition: border-color .15s, box-shadow .15s;
    }
    .prod-picker-btn:hover, .prod-picker.open .prod-picker-btn {
        border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235, 210, 130, 0.16);
    }
    .pp-btn-left { display: flex; align-items: center; gap: 8px; min-width: 0; flex: 1; }
    .pp-placeholder { color: var(--muted); font-weight: 500; }
    .pp-selected-text { font-weight: 700; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .pp-chevron { color: var(--muted); flex-shrink: 0; transition: transform .2s ease; }
    .prod-picker.open .pp-chevron { transform: rotate(180deg); color: #3b2718; }
    .prod-picker-menu {
        position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 120;
        background: #ffffff; border: 1px solid var(--border); border-radius: 10px;
        box-shadow: 0 14px 32px rgba(43, 30, 22, 0.14); padding: 6px;
        display: none; max-height: 250px; overflow-y: auto;
    }
    .prod-picker.open .prod-picker-menu { display: block; animation: fadePop .16s ease both; }
    @keyframes fadePop { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
    .pp-opt {
        width: 100%; border: none; background: none; border-radius: 8px; padding: 9px 10px;
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        cursor: pointer; text-align: left; font-family: inherit; transition: background .12s;
    }
    .pp-opt:hover { background: #fdf9ec; }
    .pp-opt.selected { background: #fcf3d6; }
    .pp-opt-left { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .pp-swatch { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }
    .pp-swatch.putih { background: #f5efe2; border: 1.5px solid #c5b49b; }
    .pp-swatch.kuning { background: #ebd282; border: 1.5px solid #b8942e; }
    .pp-name { font-size: 13px; font-weight: 700; color: #2b1e16; }
    .pp-unit { font-size: 11px; font-weight: 700; color: #5c3d24; background: #f8f4ec; border: 1px solid #e8dfd3; padding: 1px 6px; border-radius: 4px; }
    .pp-opt-right { text-align: right; flex-shrink: 0; }
    .pp-price { font-size: 12.5px; font-weight: 800; color: #3b2718; }
    .pp-stock { font-size: 10.5px; font-weight: 700; color: #15803d; margin-top: 1px; }

    .summary-card { background: #fefcf5; border: 2px solid var(--yellow); border-radius: 11px; padding: 22px; position: sticky; top: 76px; }
    .sum-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; margin-bottom: 10px; font-size: 13px; color: #4b5563; }
    .sum-row span:first-child { flex-shrink: 0; color: var(--muted); }
    .sum-row strong { text-align: right; color: var(--text); word-break: break-word; }
    .sum-row.total { font-size: 18px; font-weight: 800; color: #2b1e16; border-top: 1px dashed #d1d5db; padding-top: 14px; margin-top: 14px; align-items: center; }
    .btn-submit { width: 100%; padding: 13px; background: var(--yellow); border: none; border-radius: 8px; font-size: 14.5px; font-weight: 800; color: #3b2718; cursor: pointer; margin-top: 18px; }
    .btn-submit:hover { background: #d4b65e; color: #3b2718; }

    #deliveryMap { width: 100%; height: 290px; border-radius: 9px; border: 1px solid var(--border); z-index: 1; }
    .map-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 8px; flex-wrap: wrap; }
    .btn-locate {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 11px; font-size: 12px; font-weight: 700;
        border-radius: 6px; border: 1px solid #ebd282; background: #fdf9ec;
        color: #3b2718; cursor: pointer; transition: background .15s;
    }
    .btn-locate:hover { background: #ebd282; }
    .distance-info {
        margin-top: 10px; padding: 10px 12px; border-radius: 8px;
        font-size: 12.5px; display: flex; flex-direction: column; gap: 4px;
        background: #f8f4ec; border: 1px solid var(--border); color: #4a3728;
    }
    .dist-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .distance-info.near { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
    .distance-info.far  { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .radius-pills { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .r-pill {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 600; color: #4a3728;
        background: #fdfaf5; border: 1px solid var(--border);
        padding: 3px 9px; border-radius: 999px;
    }
    .r-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }

    .mob-bottom-back { display: none; margin-top: 14px; }
    .btn-back-mob {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%; padding: 10px 14px; border-radius: 8px;
        background: #ffffff; border: 1px solid var(--border); color: #3b2718;
        font-size: 13px; font-weight: 700; text-decoration: none;
    }

    @media (max-width: 900px) { .grid-order { grid-template-columns: 1fr; } .sidebar { display: none; } .main { margin-left: 0; } .summary-card { position: static; } }
    @media (max-width: 860px) {
        .topbar .tb-back-desktop { display: none; }
        .mob-bottom-back { display: block; }
    }
    @media (max-width: 600px) {
        .card { padding: 15px 14px; margin-bottom: 14px; }
        .card-title { font-size: 14px; }
        .item-row { grid-template-columns: 105px 1fr 34px; gap: 8px; }
        .item-row > div:first-child { grid-column: 1 / -1; }
        .item-row .row-subtotal { text-align: right !important; }
        .map-head > div { display: grid !important; grid-template-columns: 1fr 1fr; width: 100%; gap: 6px; }
        .btn-locate { justify-content: center; padding: 7px 8px; font-size: 11.5px; }
        #deliveryMap { height: 230px; }
        .summary-card { padding: 16px 14px; }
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
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link active">Pesan Tahu</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link">Pesanan & Pengiriman</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="tb-left"><h2>Formulir Pemesanan Tahu Daring</h2></div>
            <div class="tb-back-desktop"><a href="{{ route('pelanggan.dashboard') }}" class="btn-back">← Kembali</a></div>
        </header>

        <div class="content">
            <div style="margin-bottom: 16px; padding: 11px 14px; border-radius: 9px; font-size: 12.5px; line-height: 1.45; {{ $isOrderOpen ? 'background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;' : 'background: #fffbeb; border: 1px solid #fde68a; color: #92400e;' }}">
                @if($isOrderOpen)
                    Terakhir order pukul <strong>16:00 WIB</strong>. Pesanan di atas pukul 16:00 WIB dikirim <strong>besok hari</strong>.
                @else
                    Sudah melewati batas order pukul <strong>16:00 WIB</strong> — pesanan yang dibuat sekarang tetap diproses &amp; dikirim <strong>besok hari</strong>.
                @endif
            </div>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('pelanggan.placeOrder') }}">
                @csrf
                <div class="grid-order">
                    <div>
                        <div class="card">
                            <div class="card-head-inline">
                                <div class="card-title-wrap">
                                    <div class="card-bar-icon"></div>
                                    <div class="card-title">Pilih Varian Tahu &amp; Jumlah</div>
                                </div>
                                <button type="button" class="btn-back" onclick="addItemRow()">+ Tambah</button>
                            </div>

                            <div id="itemsContainer">
                                <div class="item-row" id="row-0">
                                    <div>
                                        <div class="prod-picker">
                                            <input type="hidden" name="items[0][product_id]" class="product-id-input" value="" data-price="0">
                                            <button type="button" class="prod-picker-btn" onclick="toggleProdPicker(event, this)">
                                                <span class="pp-btn-left"><span class="pp-placeholder">Pilih Produk Tahu</span></span>
                                                <svg class="pp-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div class="prod-picker-menu">
                                                @foreach($products as $p)
                                                    @php $isKuning = stripos($p->name, 'kuning') !== false; @endphp
                                                    <button type="button" class="pp-opt"
                                                        onclick="selectProdOption(this, {{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->price }}, '{{ $p->unit }}', {{ $isKuning ? 'true' : 'false' }})">
                                                        <span class="pp-opt-left">
                                                            <span class="pp-swatch {{ $isKuning ? 'kuning' : 'putih' }}"></span>
                                                            <span class="pp-name">{{ $p->name }}</span>
                                                            <span class="pp-unit">{{ $p->unit }}</span>
                                                        </span>
                                                        <span class="pp-opt-right">
                                                            <div class="pp-price">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                                                            <div class="pp-stock">Stok: {{ number_format($p->stock, 0, ',', '.') }}</div>
                                                        </span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="qty-wrap">
                                        <span class="qty-prefix">Qty</span>
                                        <input type="number" min="1" step="1" name="items[0][qty]" class="f-input qty-input" value="1" required oninput="calculateTotal()">
                                    </div>
                                    <div style="font-weight: 800; text-align: right; font-size: 13.5px; color: #3b2718;" class="row-subtotal">Rp 0</div>
                                    <div style="text-align: center;">
                                        <button type="button" class="btn-remove" onclick="removeRow(0)" title="Hapus baris">&times;</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-head-inline">
                                <div class="card-title-wrap">
                                    <div class="card-bar-icon"></div>
                                    <div class="card-title">Metode Pembayaran &amp; Pengiriman</div>
                                </div>
                            </div>
                            <div class="f-group">
                                <label>Pilih Bank Transfer (Payment Gateway Sandbox)</label>
                                <select name="bank_code" class="f-input" required>
                                    @foreach($banks as $code => $label)
                                        <option value="{{ $code }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="f-group">
                                <label>Alamat Lengkap Pengiriman</label>
                                <textarea name="delivery_address" class="f-input" rows="3" placeholder="Masukkan alamat lengkap pengantaran tahu..." required>{{ old('delivery_address', $user->address ?? '') }}</textarea>
                            </div>
                            <div class="f-group">
                                <div class="map-head">
                                    <label style="margin-bottom: 0;">Pin Lokasi Pengiriman di Peta</label>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <button type="button" class="btn-locate" onclick="geocodeAddress(true)">Cari dari Alamat</button>
                                        <button type="button" class="btn-locate" onclick="useMyLocation()">Gunakan Lokasi Saya</button>
                                    </div>
                                </div>
                                <div id="deliveryMap"></div>
                                <div id="distanceInfo" class="distance-info">
                                    <div class="dist-row">
                                        <span>Jarak dari pabrik</span>
                                        <strong id="distanceText">-</strong>
                                    </div>
                                    <div class="dist-row">
                                        <span>Estimasi pengiriman</span>
                                        <strong id="etaText">-</strong>
                                    </div>
                                </div>
                                <div class="radius-pills">
                                    <span class="r-pill"><span class="r-dot" style="background:#16a34a;"></span> 1–5 km: 1 jam</span>
                                    <span class="r-pill"><span class="r-dot" style="background:#d97706;"></span> 5–10 km: 2 jam</span>
                                    <span class="r-pill"><span class="r-dot" style="background:#7c4d2b;"></span> 10–15 km: 3 jam</span>
                                </div>
                                <input type="hidden" name="latitude" id="latInput" value="{{ old('latitude', $factoryLat) }}">
                                <input type="hidden" name="longitude" id="lngInput" value="{{ old('longitude', $factoryLng) }}">
                            </div>
                            <div class="f-group" style="margin-bottom: 0;">
                                <label>Patokan</label>
                                <input type="text" name="notes" class="f-input" value="{{ old('notes') }}" placeholder="Contoh: Depan Masjid Al-Ikhlas / Sebelah Alfamart" required>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="summary-card">
                            <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px;">Ringkasan Pesanan</h3>
                            <div class="sum-row"><span>Pemesan:</span><strong>{{ $user->name }}</strong></div>
                            <div class="sum-row"><span>Pembayaran:</span><strong>Transfer Bank (Gateway)</strong></div>
                            <div class="sum-row"><span>Jarak Pengiriman:</span><strong id="sumDistance">-</strong></div>
                            <div class="sum-row"><span>Est. Pengiriman:</span><strong id="sumEta">-</strong></div>
                            <div class="sum-row total">
                                <span>Total Tagihan:</span>
                                <span id="grandTotalText" style="color: #b45309;">Rp 0</span>
                            </div>
                            <button type="submit" class="btn-submit">Buat Pesanan &amp; Bayar</button>
                            <p style="font-size: 11px; color: var(--muted); text-align: center; margin-top: 10px;">
                                Stok akan dicek & dikunci otomatis setelah pesanan dibuat.
                            </p>
                        </div>
                        <div class="mob-bottom-back">
                            <a href="{{ route('pelanggan.dashboard') }}" class="btn-back-mob">← Kembali ke Dashboard</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const FACTORY_LAT = {{ $factoryLat }};
const FACTORY_LNG = {{ $factoryLng }};
const FACTORY_NAME = @json($factoryName);
const IS_ORDER_OPEN = {{ $isOrderOpen ? 'true' : 'false' }};

let map, pinMarker;

function haversineKm(lat1, lng1, lat2, lng2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2)
        + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180)
        * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return Math.round(R * c * 100) / 100;
}

function updatePinLocation(lat, lng) {
    const latFixed = Number(lat).toFixed(7);
    const lngFixed = Number(lng).toFixed(7);
    document.getElementById('latInput').value = latFixed;
    document.getElementById('lngInput').value = lngFixed;

    const km = haversineKm(FACTORY_LAT, FACTORY_LNG, lat, lng);
    const isNear = km <= 5;
    const hours = km <= 5 ? 1 : (km <= 10 ? 2 : 3);
    const kmLabel = km.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const box = document.getElementById('distanceInfo');
    box.className = 'distance-info ' + (isNear ? 'near' : 'far');
    document.getElementById('distanceText').innerText = kmLabel + ' km';
    document.getElementById('etaText').innerText = 'Est. ' + hours + ' jam';

    document.getElementById('sumDistance').innerText = kmLabel + ' km';
    document.getElementById('sumEta').innerText = 'Est. ' + hours + ' jam';
}

function buildAddressCandidates(rawAddress) {
    const cleaned = rawAddress
        .replace(/\bRT\.?\s*\d+\s*\/?\s*RW\.?\s*\d+/gi, '')
        .replace(/\bNo\.?\s*\d+[A-Za-z]?/gi, '')
        .replace(/\bKp\.?\s*/gi, '')
        .replace(/\bDesa\s+/gi, '')
        .replace(/\bKelurahan\s+/gi, '')
        .replace(/\bKecamatan\s+/gi, '')
        .replace(/\bKec\.?\s*/gi, '')
        .replace(/\bKabupaten\s+/gi, '')
        .replace(/\bKab\.?\s*/gi, '')
        .replace(/,\s*,+/g, ',')
        .replace(/\s+/g, ' ')
        .trim();

    const parts = cleaned.split(',').map(s => s.trim()).filter(Boolean);
    const candidates = [];
    if (cleaned) candidates.push(cleaned);
    if (parts.length >= 3) candidates.push(parts.slice(-4).join(', '));
    if (parts.length >= 3) candidates.push(parts.slice(-3).join(', '));
    if (parts.length >= 2) candidates.push(parts.slice(-2).join(', '));

    return [...new Set(candidates)];
}

async function geocodeAddress(showNotFoundAlert = false) {
    const textarea = document.querySelector('textarea[name="delivery_address"]');
    if (!textarea) return;
    const raw = textarea.value.trim();
    if (!raw) {
        if (showNotFoundAlert) alert('Silakan isi alamat lengkap pengiriman terlebih dahulu.');
        return;
    }

    const candidates = buildAddressCandidates(raw);
    const distanceText = document.getElementById('distanceText');
    const prevText = distanceText.innerText;
    distanceText.innerText = 'Mendeteksi titik dari alamat...';

    for (const q of candidates) {
        try {
            const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=' + encodeURIComponent(q);
            const res = await fetch(url, { headers: { 'Accept-Language': 'id' } });
            if (!res.ok) continue;
            const data = await res.json();
            if (Array.isArray(data) && data.length > 0) {
                const lat = parseFloat(data[0].lat);
                const lng = parseFloat(data[0].lon);
                pinMarker.setLatLng([lat, lng]);
                map.setView([lat, lng], 14);
                updatePinLocation(lat, lng);
                return;
            }
        } catch (err) {
            // Coba kandidat alamat berikutnya
        }
    }

    distanceText.innerText = prevText;
    if (showNotFoundAlert) {
        alert('Alamat belum ditemukan otomatis di peta. Silakan klik atau geser pin secara manual.');
    }
}

function initDeliveryMap() {
    const startLat = parseFloat(document.getElementById('latInput').value) || FACTORY_LAT;
    const startLng = parseFloat(document.getElementById('lngInput').value) || FACTORY_LNG;

    map = L.map('deliveryMap').setView([startLat, startLng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Radius 5 km (hijau), 10 km (kuning), 15 km (coklat)
    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 5000, color: '#16a34a', weight: 1.5, dashArray: '6 5',
        fillColor: '#16a34a', fillOpacity: 0.06
    }).addTo(map);

    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 10000, color: '#d97706', weight: 1.5, dashArray: '6 5',
        fillColor: '#ebd282', fillOpacity: 0.05
    }).addTo(map);

    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 15000, color: '#7c4d2b', weight: 1.5, dashArray: '6 5',
        fillColor: '#7c4d2b', fillOpacity: 0.03
    }).addTo(map);

    // Marker pabrik
    const factoryIcon = L.divIcon({
        html: '<div style="background:#3b2718;color:#ebd282;font-size:10.5px;font-weight:800;padding:4px 8px;border-radius:6px;white-space:nowrap;border:1.5px solid #ebd282;box-shadow:0 2px 8px rgba(0,0,0,0.25);">' + FACTORY_NAME + '</div>',
        className: '',
        iconAnchor: [55, 14]
    });
    L.marker([FACTORY_LAT, FACTORY_LNG], { icon: factoryIcon }).addTo(map);

    // Pin pelanggan (dapat digeser)
    pinMarker = L.marker([startLat, startLng], { draggable: true }).addTo(map);
    pinMarker.on('dragend', function () {
        const pos = pinMarker.getLatLng();
        updatePinLocation(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        pinMarker.setLatLng(e.latlng);
        updatePinLocation(e.latlng.lat, e.latlng.lng);
    });

    updatePinLocation(startLat, startLng);
}

function useMyLocation() {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung fitur lokasi GPS.');
        return;
    }
    document.getElementById('distanceText').innerText = 'Mendeteksi lokasi Anda...';
    navigator.geolocation.getCurrentPosition(
        function (pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            pinMarker.setLatLng([lat, lng]);
            map.setView([lat, lng], 14);
            updatePinLocation(lat, lng);
        },
        function () {
            alert('Gagal mengambil lokasi GPS. Silakan klik atau geser pin secara manual pada peta.');
            const p = pinMarker.getLatLng();
            updatePinLocation(p.lat, p.lng);
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

let rowCount = 1;
const productOptionsHtml = `
    @foreach($products as $p)
        @php $isKuning = stripos($p->name, 'kuning') !== false; @endphp
        <button type="button" class="pp-opt"
            onclick="selectProdOption(this, {{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->price }}, '{{ $p->unit }}', {{ $isKuning ? 'true' : 'false' }})">
            <span class="pp-opt-left">
                <span class="pp-swatch {{ $isKuning ? 'kuning' : 'putih' }}"></span>
                <span class="pp-name">{{ $p->name }}</span>
                <span class="pp-unit">{{ $p->unit }}</span>
            </span>
            <span class="pp-opt-right">
                <div class="pp-price">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                <div class="pp-stock">Stok: {{ number_format($p->stock, 0, ',', '.') }}</div>
            </span>
        </button>
    @endforeach
`;

function closeAllProdPickers(except = null) {
    document.querySelectorAll('.prod-picker.open').forEach(p => {
        if (p !== except) p.classList.remove('open');
    });
}

function toggleProdPicker(e, btnEl) {
    e.stopPropagation();
    const picker = btnEl.closest('.prod-picker');
    const wasOpen = picker.classList.contains('open');
    closeAllProdPickers();
    if (!wasOpen) picker.classList.add('open');
}

function selectProdOption(optBtn, id, name, price, unit, isKuning) {
    const picker = optBtn.closest('.prod-picker');
    const hidden = picker.querySelector('.product-id-input');
    hidden.value = id;
    hidden.setAttribute('data-price', price);

    picker.querySelectorAll('.pp-opt').forEach(o => o.classList.remove('selected'));
    optBtn.classList.add('selected');

    const swatchCls = isKuning ? 'kuning' : 'putih';
    const priceFmt = Number(price).toLocaleString('id-ID');
    picker.querySelector('.pp-btn-left').innerHTML = `
        <span class="pp-swatch ${swatchCls}"></span>
        <span class="pp-selected-text">${name} (${unit}) · Rp ${priceFmt}</span>
    `;
    picker.classList.remove('open');
    calculateTotal();
}

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const rowId = rowCount++;
    container.insertAdjacentHTML('beforeend', `
        <div class="item-row" id="row-${rowId}">
            <div>
                <div class="prod-picker">
                    <input type="hidden" name="items[${rowId}][product_id]" class="product-id-input" value="" data-price="0">
                    <button type="button" class="prod-picker-btn" onclick="toggleProdPicker(event, this)">
                        <span class="pp-btn-left"><span class="pp-placeholder">Pilih Produk Tahu</span></span>
                        <svg class="pp-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="prod-picker-menu">${productOptionsHtml}</div>
                </div>
            </div>
            <div class="qty-wrap"><span class="qty-prefix">Qty</span><input type="number" min="1" step="1" name="items[${rowId}][qty]" class="f-input qty-input" value="1" required oninput="calculateTotal()"></div>
            <div style="font-weight: 800; text-align: right; font-size: 13.5px; color: #3b2718;" class="row-subtotal">Rp 0</div>
            <div style="text-align: center;"><button type="button" class="btn-remove" onclick="removeRow(${rowId})" title="Hapus baris">&times;</button></div>
        </div>
    `);
    calculateTotal();
}

function removeRow(id) {
    if (document.querySelectorAll('.item-row').length > 1) {
        document.getElementById('row-' + id).remove();
        calculateTotal();
    } else {
        alert('Minimal harus ada 1 produk tahu yang dipesan.');
    }
}

function calculateTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.item-row').forEach(r => {
        const hidden = r.querySelector('.product-id-input');
        const qty = parseFloat(r.querySelector('.qty-input').value || 0);
        const price = parseFloat((hidden && hidden.getAttribute('data-price')) || 0);
        const sub = price * qty;
        r.querySelector('.row-subtotal').innerText = 'Rp ' + sub.toLocaleString('id-ID');
        if (price > 0 && qty > 0) grandTotal += sub;
    });
    document.getElementById('grandTotalText').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

document.addEventListener("click", function () {
    closeAllProdPickers();
});

document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector('form[action*="pelanggan/pesan"], form');
    if (form) {
        form.addEventListener('submit', function (e) {
            const missing = Array.from(document.querySelectorAll('.product-id-input')).some(inp => !inp.value);
            if (missing) {
                e.preventDefault();
                alert('Silakan pilih varian produk tahu terlebih dahulu.');
            }
        });
    }
    calculateTotal();
    initDeliveryMap();

    const addrEl = document.querySelector('textarea[name="delivery_address"]');
    const hasSavedCoords = {{ old('latitude') ? 'true' : 'false' }};
    if (addrEl) {
        if (!hasSavedCoords && addrEl.value.trim().length > 5) {
            geocodeAddress(false);
        }
        let addrTimer;
        addrEl.addEventListener('blur', function () {
            if (addrEl.value.trim().length > 5) {
                clearTimeout(addrTimer);
                addrTimer = setTimeout(() => geocodeAddress(false), 300);
            }
        });
    }
});
</script>
@endpush
