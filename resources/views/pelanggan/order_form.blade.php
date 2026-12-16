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
    .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; }
    .tb-left h2 { font-size: 15px; font-weight: 700; }
    .btn-back { padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: 7px; border: 1px solid var(--border); background: var(--white); text-decoration: none; color: var(--text); cursor: pointer; }

    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
    .grid-order { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; padding: 22px; margin-bottom: 18px; }
    .card-title { font-size: 15px; font-weight: 700; margin-bottom: 16px; }

    .f-group { margin-bottom: 15px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #4a3728; margin-bottom: 6px; }
    .f-input { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 7px; font-size: 13px; outline: none; font-family: inherit; }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235,210,130,0.14); }

    .item-row { display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 10px; align-items: center; padding: 10px 0; border-bottom: 1px solid #efe8dc; }
    .btn-remove { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; border-radius: 6px; height: 34px; width: 34px; cursor: pointer; font-weight: bold; }

    .summary-card { background: #fefcf5; border: 2px solid var(--yellow); border-radius: 11px; padding: 22px; position: sticky; top: 76px; }
    .sum-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; color: #4b5563; }
    .sum-row.total { font-size: 18px; font-weight: 800; color: #2b1e16; border-top: 1px dashed #d1d5db; padding-top: 14px; margin-top: 14px; }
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
        margin-top: 9px; padding: 9px 12px; border-radius: 8px;
        font-size: 12.5px; font-weight: 600; display: flex;
        align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;
        background: #f8f4ec; border: 1px solid var(--border); color: #4a3728;
    }
    .distance-info.near { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
    .distance-info.far  { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .map-hint { font-size: 11.5px; color: var(--muted); margin-top: 5px; }

    @media (max-width: 900px) { .grid-order { grid-template-columns: 1fr; } .sidebar { display: none; } .main { margin-left: 0; } }
    @media (max-width: 600px) {
        .item-row { grid-template-columns: 1fr 1fr 36px; gap: 8px; }
        .item-row > div:first-child { grid-column: 1 / -1; }
        .item-row .row-subtotal { text-align: left !important; }
        #deliveryMap { height: 240px; }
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
            <div><a href="{{ route('pelanggan.dashboard') }}" class="btn-back">← Kembali</a></div>
        </header>

        <div class="content">
            <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 9px; font-size: 13px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; {{ $isOrderOpen ? 'background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;' : 'background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;' }}">
                <div>
                    <strong>{{ $isOrderOpen ? 'Open Order Sedang Dibuka' : 'Open Order Sedang Tutup' }}</strong>
                    — Jam pemesanan daring: <strong>{{ $orderHoursLabel }}</strong>.
                    @if(!$isOrderOpen)
                        Silakan pesan kembali besok mulai pukul 07:00 WIB.
                    @endif
                </div>
                <span style="font-size: 12px; font-weight: 600;">≤ 5 km: kirim hari ini • &gt; 5 km: kirim besok</span>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('pelanggan.placeOrder') }}">
                @csrf
                <div class="grid-order">
                    <div>
                        <div class="card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                <div class="card-title" style="margin-bottom: 0;">1. Pilih Varian Tahu & Jumlah</div>
                                <button type="button" class="btn-back" onclick="addItemRow()">+ Tambah Produk</button>
                            </div>

                            <div id="itemsContainer">
                                <div class="item-row" id="row-0">
                                    <div>
                                        <select name="items[0][product_id]" class="f-input product-select" required onchange="calculateTotal()">
                                            <option value="">-- Pilih Produk Tahu --</option>
                                            @foreach($products as $p)
                                                <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}">
                                                    {{ $p->name }} (Rp {{ number_format($p->price, 0) }} / {{ $p->unit }} — Stok: {{ number_format($p->stock, 0) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <input type="number" min="1" step="1" name="items[0][qty]" class="f-input qty-input" value="1" required oninput="calculateTotal()">
                                    </div>
                                    <div style="font-weight: 700; text-align: right; font-size: 13.5px;" class="row-subtotal">Rp 0</div>
                                    <div style="text-align: center;">
                                        <button type="button" class="btn-remove" onclick="removeRow(0)">&times;</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-title">2. Metode Pembayaran Transfer Bank & Pengiriman</div>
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
                                    <span id="distanceText">Klik peta atau geser pin ke lokasi pengiriman Anda.</span>
                                    <strong id="etaText"></strong>
                                </div>
                                <p class="map-hint">Lingkaran hijau = radius ≤ 5 km (dikirim hari ini, est. 2 jam) • Lingkaran kuning = radius 10 km (dikirim besok, est. 4 jam).</p>
                                <input type="hidden" name="latitude" id="latInput" value="{{ old('latitude', $factoryLat) }}">
                                <input type="hidden" name="longitude" id="lngInput" value="{{ old('longitude', $factoryLng) }}">
                            </div>
                            <div class="f-group" style="margin-bottom: 0;">
                                <label>Catatan Tambahan (Opsional)</label>
                                <input type="text" name="notes" class="f-input" value="{{ old('notes') }}" placeholder="Contoh: Kirim pagi jam 7">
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
                            <button type="submit" class="btn-submit" {{ $isOrderOpen ? '' : 'disabled style=opacity:0.55;cursor:not-allowed;' }}>
                                {{ $isOrderOpen ? 'Buat Pesanan & Bayar' : "Open Order Ditutup ({$orderHoursLabel})" }}
                            </button>
                            <p style="font-size: 11px; color: var(--muted); text-align: center; margin-top: 10px;">
                                Stok akan dicek & dikunci otomatis setelah pesanan dibuat.
                            </p>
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
    const hours = isNear ? 2 : 4;
    const kmLabel = km.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const box = document.getElementById('distanceInfo');
    box.className = 'distance-info ' + (isNear ? 'near' : 'far');
    document.getElementById('distanceText').innerText = 'Jarak dari pabrik: ' + kmLabel + ' km';
    document.getElementById('etaText').innerText = isNear
        ? 'Radius ≤ 5 km • Dikirim hari ini (est. 2 jam)'
        : 'Radius > 5 km • Dikirim besok (est. 4 jam)';

    document.getElementById('sumDistance').innerText = kmLabel + ' km';
    document.getElementById('sumEta').innerText = isNear
        ? 'Hari ini (est. 2 jam)'
        : 'Besok (est. 4 jam)';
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

    // Radius 5 km (hijau) & 10 km (kuning)
    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 5000, color: '#16a34a', weight: 1.5, dashArray: '6 5',
        fillColor: '#16a34a', fillOpacity: 0.06
    }).addTo(map);

    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 10000, color: '#d97706', weight: 1.5, dashArray: '6 5',
        fillColor: '#ebd282', fillOpacity: 0.05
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
const productOptions = `
    <option value="">-- Pilih Produk Tahu --</option>
    @foreach($products as $p)
        <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}">
            {{ $p->name }} (Rp {{ number_format($p->price, 0) }} / {{ $p->unit }} — Stok: {{ number_format($p->stock, 0) }})
        </option>
    @endforeach
`;

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const rowId = rowCount++;
    container.insertAdjacentHTML('beforeend', `
        <div class="item-row" id="row-${rowId}">
            <div><select name="items[${rowId}][product_id]" class="f-input product-select" required onchange="calculateTotal()">${productOptions}</select></div>
            <div><input type="number" min="1" step="1" name="items[${rowId}][qty]" class="f-input qty-input" value="1" required oninput="calculateTotal()"></div>
            <div style="font-weight: 700; text-align: right; font-size: 13.5px;" class="row-subtotal">Rp 0</div>
            <div style="text-align: center;"><button type="button" class="btn-remove" onclick="removeRow(${rowId})">&times;</button></div>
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
        const select = r.querySelector('.product-select');
        const qty = parseFloat(r.querySelector('.qty-input').value || 0);
        const price = parseFloat(select.options[select.selectedIndex].getAttribute('data-price') || 0);
        const sub = price * qty;
        r.querySelector('.row-subtotal').innerText = 'Rp ' + sub.toLocaleString('id-ID');
        if (price > 0 && qty > 0) grandTotal += sub;
    });
    document.getElementById('grandTotalText').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

document.addEventListener("DOMContentLoaded", function () {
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
