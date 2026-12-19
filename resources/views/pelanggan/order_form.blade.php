@extends('layouts.pelanggan')

@section('title', 'Buat Pesanan Daring — TahuFlow')
@section('page-eyebrow', 'Pemesanan Produk')
@section('page-title', 'Formulir Pemesanan Tahu Daring')

@section('topbar-actions')
    <a href="{{ route('pelanggan.catalog') }}" class="btn-back">← Katalog Produk</a>
@endsection

@push('pelanggan-styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .grid-order { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; padding: 22px; margin-bottom: 18px; }
    .card-title { font-size: 15px; font-weight: 700; margin-bottom: 16px; color: #3b2718; }

    .f-group { margin-bottom: 15px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #4a3728; margin-bottom: 6px; }
    .f-input { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 7px; font-size: 13px; outline: none; font-family: inherit; background: #fff; }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235,210,130,0.14); }

    .grid-2-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .pickup-options { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .pickup-opt {
        display: flex; align-items: flex-start; gap: 9px; padding: 11px 12px;
        border: 1.5px solid var(--border); border-radius: 9px; cursor: pointer;
        background: #fff; transition: border-color .15s, background .15s;
    }
    .pickup-opt input { margin-top: 3px; accent-color: #3b2718; }
    .pickup-opt.active { border-color: #d4b65e; background: var(--yellow-bg); }
    .pickup-opt-title { font-size: 13px; font-weight: 700; color: #3b2718; }
    .pickup-opt-desc { font-size: 11px; color: var(--muted); margin-top: 2px; }

    .item-row { display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 10px; align-items: center; padding: 10px 0; border-bottom: 1px solid #efe8dc; }
    .btn-remove { background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; border-radius: 6px; height: 34px; width: 34px; cursor: pointer; font-weight: bold; }

    .summary-card { background: #fefcf5; border: 2px solid var(--yellow); border-radius: 11px; padding: 22px; position: sticky; top: 80px; }
    .sum-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; color: #4b5563; gap: 8px; }
    .sum-row.total { font-size: 18px; font-weight: 800; color: #2b1e16; border-top: 1px dashed #d1d5db; padding-top: 14px; margin-top: 14px; }
    .btn-submit { width: 100%; padding: 13px; background: var(--yellow); border: none; border-radius: 8px; font-size: 14px; font-weight: 800; color: #3b2718; cursor: pointer; margin-top: 18px; }
    .btn-submit:hover { background: #d4b65e; color: #3b2718; }

    #deliveryMap { width: 100%; height: 280px; border-radius: 9px; border: 1px solid var(--border); z-index: 1; }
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

    @media (max-width: 960px) { .grid-order { grid-template-columns: 1fr; } }
    @media (max-width: 600px) {
        .grid-2-fields, .pickup-options { grid-template-columns: 1fr; }
        .item-row { grid-template-columns: 1fr 1fr 36px; gap: 8px; }
        .item-row > div:first-child { grid-column: 1 / -1; }
        .item-row .row-subtotal { text-align: left !important; }
        #deliveryMap { height: 230px; }
    }
</style>
@endpush

@section('pelanggan-content')
    <div style="margin-bottom: 16px; padding: 12px 16px; border-radius: 9px; font-size: 13px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; {{ $isOrderOpen ? 'background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;' : 'background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;' }}">
        <div>
            <strong>{{ $isOrderOpen ? 'Open Order Sedang Dibuka' : 'Open Order Sedang Tutup' }}</strong>
            — Jam pemesanan daring: <strong>{{ $orderHoursLabel }}</strong>.
            @if(!$isOrderOpen)
                Silakan pesan kembali besok mulai pukul 07:00 WIB.
            @endif
        </div>
        <span style="font-size: 12px; font-weight: 600;">Pesanan baru berstatus Menunggu Konfirmasi Admin</span>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @php
        $oldItems = old('items', [
            ['product_id' => $selectedProductId ?: '', 'qty' => 1],
        ]);
        $oldPickup = old('pickup_method', 'delivery');
        $oldBank = old('bank_code', 'BCA');
    @endphp

    <form method="POST" action="{{ route('pelanggan.placeOrder') }}">
        @csrf
        <div class="grid-order">
            <div>
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <div class="card-title" style="margin-bottom: 0;">1. Pilih Produk Tahu &amp; Jumlah</div>
                        <button type="button" class="btn-back" onclick="addItemRow()">+ Tambah Produk</button>
                    </div>

                    <div id="itemsContainer">
                        @foreach($oldItems as $idx => $itemRow)
                            <div class="item-row" id="row-{{ $idx }}">
                                <div>
                                    <select name="items[{{ $idx }}][product_id]" class="f-input product-select" required onchange="calculateTotal()">
                                        <option value="">-- Pilih Produk Tahu --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}"
                                                {{ (int) ($itemRow['product_id'] ?? 0) === (int) $p->id ? 'selected' : '' }}>
                                                {{ $p->name }} (Rp {{ number_format($p->price, 0, ',', '.') }} / {{ $p->unit }} — Stok: {{ number_format($p->stock, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <input type="number" min="1" step="1" name="items[{{ $idx }}][qty]" class="f-input qty-input" value="{{ $itemRow['qty'] ?? 1 }}" required oninput="calculateTotal()">
                                </div>
                                <div style="font-weight: 700; text-align: right; font-size: 13.5px;" class="row-subtotal">Rp 0</div>
                                <div style="text-align: center;">
                                    <button type="button" class="btn-remove" onclick="removeRow({{ $idx }})">&times;</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">2. Tanggal Kebutuhan &amp; Metode Pengambilan</div>

                    <div class="f-group">
                        <label for="needed_date">Tanggal Kebutuhan</label>
                        <input type="date" id="needed_date" name="needed_date" class="f-input"
                               min="{{ $defaultNeededDate }}"
                               value="{{ old('needed_date', $defaultNeededDate) }}" required>
                    </div>

                    <div class="f-group">
                        <label>Metode Pengambilan</label>
                        <div class="pickup-options">
                            <label class="pickup-opt {{ $oldPickup === 'delivery' ? 'active' : '' }}" id="optDelivery">
                                <input type="radio" name="pickup_method" value="delivery" {{ $oldPickup === 'delivery' ? 'checked' : '' }} onchange="togglePickupMethod()">
                                <div>
                                    <div class="pickup-opt-title">Diantar</div>
                                    <div class="pickup-opt-desc">Pesanan diantar ke alamat &amp; titik lokasi Anda</div>
                                </div>
                            </label>
                            <label class="pickup-opt {{ $oldPickup === 'pickup' ? 'active' : '' }}" id="optPickup">
                                <input type="radio" name="pickup_method" value="pickup" {{ $oldPickup === 'pickup' ? 'checked' : '' }} onchange="togglePickupMethod()">
                                <div>
                                    <div class="pickup-opt-title">Ambil Sendiri</div>
                                    <div class="pickup-opt-desc">Diambil langsung di {{ $factoryName }}</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div id="deliveryFields">
                        <div class="f-group">
                            <label for="delivery_address">Alamat Lengkap Pengiriman</label>
                            <textarea id="delivery_address" name="delivery_address" class="f-input" rows="3" placeholder="Masukkan alamat lengkap pengantaran tahu...">{{ old('delivery_address', $user->address ?? '') }}</textarea>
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
                            <p class="map-hint">Lingkaran hijau = radius ≤ 5 km (est. 2 jam) • Lingkaran kuning = radius 10 km (est. 4 jam).</p>
                            <input type="hidden" name="latitude" id="latInput" value="{{ old('latitude', $factoryLat) }}">
                            <input type="hidden" name="longitude" id="lngInput" value="{{ old('longitude', $factoryLng) }}">
                        </div>
                    </div>

                    <div id="pickupNoteBox" style="display: none; padding: 12px 14px; border-radius: 9px; background: #fdf9ec; border: 1px solid #ebd282; font-size: 12.5px; color: #4a3728; margin-bottom: 15px;">
                        Pesanan akan disiapkan di <strong>{{ $factoryName }}</strong>. Anda dapat memantau status kesiapan pengambilan pada halaman Detail Pesanan.
                    </div>

                    <div class="f-group" style="margin-bottom: 0;">
                        <label for="notes">Catatan Tambahan (Opsional)</label>
                        <input type="text" id="notes" name="notes" class="f-input" value="{{ old('notes') }}" placeholder="Contoh: Diambil/kirim pagi jam 08.00">
                    </div>
                </div>

                <div class="card">
                    <div class="card-title">3. Bank Pembayaran Virtual Account</div>
                    <div class="pickup-options">
                        @foreach($banks as $code => $label)
                            <label class="pickup-opt bank-opt {{ $oldBank === $code ? 'active' : '' }}" data-bank-card="{{ $code }}">
                                <input type="radio" name="bank_code" value="{{ $code }}" data-bank-label="{{ $label }}" {{ $oldBank === $code ? 'checked' : '' }} onchange="syncBankSummary()">
                                <div>
                                    <div class="pickup-opt-title">{{ $code }} Virtual Account</div>
                                    <div class="pickup-opt-desc">{{ $label }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <div class="summary-card">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: #3b2718;">Ringkasan Pesanan</h3>
                    <div class="sum-row"><span>Pemesan:</span><strong>{{ $user->name }}</strong></div>
                    <div class="sum-row"><span>Tanggal Kebutuhan:</span><strong id="sumNeededDate">{{ old('needed_date', $defaultNeededDate) }}</strong></div>
                    <div class="sum-row"><span>Metode Pengambilan:</span><strong id="sumPickupMethod">{{ $oldPickup === 'pickup' ? 'Ambil Sendiri' : 'Diantar' }}</strong></div>
                    <div class="sum-row"><span>Bank Pembayaran:</span><strong id="sumBank">{{ $banks[$oldBank] ?? ($oldBank . ' Virtual Account') }}</strong></div>
                    <div class="sum-row" id="sumDistanceRow"><span>Jarak Pengiriman:</span><strong id="sumDistance">-</strong></div>
                    <div class="sum-row" id="sumEtaRow"><span>Est. Pengiriman:</span><strong id="sumEta">-</strong></div>
                    <div class="sum-row total">
                        <span>Total Tagihan:</span>
                        <span id="grandTotalText" style="color: #b45309;">Rp 0</span>
                    </div>
                    <button type="submit" class="btn-submit" {{ $isOrderOpen ? '' : 'disabled style=opacity:0.55;cursor:not-allowed;' }}>
                        {{ $isOrderOpen ? 'Konfirmasi & Buat Pesanan' : "Open Order Ditutup ({$orderHoursLabel})" }}
                    </button>
                    <p style="font-size: 11px; color: var(--muted); text-align: center; margin-top: 10px; line-height: 1.45;">
                        Pesanan akan masuk dengan status <strong>Menunggu Konfirmasi Admin</strong>. Pembayaran Virtual Account dapat dilanjutkan setelah pesanan dikonfirmasi.
                    </p>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('pelanggan-scripts')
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
    const kmLabel = km.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const box = document.getElementById('distanceInfo');
    box.className = 'distance-info ' + (isNear ? 'near' : 'far');
    document.getElementById('distanceText').innerText = 'Jarak dari pabrik: ' + kmLabel + ' km';
    document.getElementById('etaText').innerText = isNear
        ? 'Radius ≤ 5 km • Est. 2 jam'
        : 'Radius > 5 km • Est. 4 jam';

    document.getElementById('sumDistance').innerText = kmLabel + ' km';
    document.getElementById('sumEta').innerText = isNear
        ? 'Hari ini (est. 2 jam)'
        : 'Besok (est. 4 jam)';
}

function togglePickupMethod() {
    const selected = document.querySelector('input[name="pickup_method"]:checked');
    const isPickup = selected && selected.value === 'pickup';

    const deliveryFields = document.getElementById('deliveryFields');
    const pickupNoteBox = document.getElementById('pickupNoteBox');
    const addrInput = document.getElementById('delivery_address');
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');

    document.getElementById('optDelivery').classList.toggle('active', !isPickup);
    document.getElementById('optPickup').classList.toggle('active', isPickup);

    deliveryFields.style.display = isPickup ? 'none' : 'block';
    pickupNoteBox.style.display = isPickup ? 'block' : 'none';
    document.getElementById('sumDistanceRow').style.display = isPickup ? 'none' : 'flex';
    document.getElementById('sumEtaRow').style.display = isPickup ? 'none' : 'flex';
    document.getElementById('sumPickupMethod').innerText = isPickup ? 'Ambil Sendiri' : 'Diantar';

    if (addrInput) addrInput.required = !isPickup;
    if (latInput) latInput.disabled = isPickup;
    if (lngInput) lngInput.disabled = isPickup;

    if (!isPickup && map) {
        setTimeout(() => map.invalidateSize(), 150);
    }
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
            // Try next address candidate
        }
    }

    distanceText.innerText = prevText;
    if (showNotFoundAlert) {
        alert('Alamat belum ditemukan otomatis di peta. Silakan klik atau geser pin secara manual.');
    }
}

function initDeliveryMap() {
    if (typeof L === 'undefined') return;

    const startLat = parseFloat(document.getElementById('latInput').value) || FACTORY_LAT;
    const startLng = parseFloat(document.getElementById('lngInput').value) || FACTORY_LNG;

    map = L.map('deliveryMap').setView([startLat, startLng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 5000, color: '#16a34a', weight: 1.5, dashArray: '6 5',
        fillColor: '#16a34a', fillOpacity: 0.06
    }).addTo(map);

    L.circle([FACTORY_LAT, FACTORY_LNG], {
        radius: 10000, color: '#d97706', weight: 1.5, dashArray: '6 5',
        fillColor: '#ebd282', fillOpacity: 0.05
    }).addTo(map);

    const factoryIcon = L.divIcon({
        html: '<div style="background:#3b2718;color:#ebd282;font-size:10.5px;font-weight:800;padding:4px 8px;border-radius:6px;white-space:nowrap;border:1.5px solid #ebd282;box-shadow:0 2px 8px rgba(0,0,0,0.25);">' + FACTORY_NAME + '</div>',
        className: '',
        iconAnchor: [55, 14]
    });
    L.marker([FACTORY_LAT, FACTORY_LNG], { icon: factoryIcon }).addTo(map);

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

let rowCount = {{ count($oldItems) }};
const productOptions = `
    <option value="">-- Pilih Produk Tahu --</option>
    @foreach($products as $p)
        <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}">
            {{ $p->name }} (Rp {{ number_format($p->price, 0, ',', '.') }} / {{ $p->unit }} — Stok: {{ number_format($p->stock, 0, ',', '.') }})
        </option>
    @endforeach
`;

function addItemRow(initialProductId = '', initialQty = 1) {
    const container = document.getElementById('itemsContainer');
    const rowId = rowCount++;
    container.insertAdjacentHTML('beforeend', `
        <div class="item-row" id="row-${rowId}">
            <div><select name="items[${rowId}][product_id]" class="f-input product-select" required onchange="calculateTotal()">${productOptions}</select></div>
            <div><input type="number" min="1" step="1" name="items[${rowId}][qty]" class="f-input qty-input" value="${initialQty}" required oninput="calculateTotal()"></div>
            <div style="font-weight: 700; text-align: right; font-size: 13.5px;" class="row-subtotal">Rp 0</div>
            <div style="text-align: center;"><button type="button" class="btn-remove" onclick="removeRow(${rowId})">&times;</button></div>
        </div>
    `);
    if (initialProductId) {
        const sel = document.querySelector('#row-' + rowId + ' .product-select');
        if (sel) sel.value = String(initialProductId);
    }
    calculateTotal();
}

function hydrateCartFromCatalog() {
    const hasOldItems = {{ old('items') ? 'true' : 'false' }};
    const hasSelectedProduct = {{ $selectedProductId > 0 ? 'true' : 'false' }};
    if (hasOldItems || hasSelectedProduct) return;

    try {
        const raw = localStorage.getItem('tahuflow_cart');
        const cart = raw ? JSON.parse(raw) : [];
        if (!Array.isArray(cart) || cart.length === 0) return;

        const container = document.getElementById('itemsContainer');
        if (!container) return;

        const validItems = cart.filter(it => Number(it.product_id) > 0 && Number(it.qty) > 0);
        if (validItems.length === 0) return;

        container.innerHTML = '';
        rowCount = 0;
        validItems.forEach(it => addItemRow(it.product_id, it.qty));
    } catch (e) {
        // Ignore invalid localStorage state
    }
}

function syncOrderFormToCatalogCart() {
    try {
        if (!localStorage.getItem('tahuflow_cart')) return;
        const items = [];
        document.querySelectorAll('.item-row').forEach(r => {
            const pid = Number(r.querySelector('.product-select')?.value || 0);
            const qty = Number(r.querySelector('.qty-input')?.value || 0);
            if (pid > 0 && qty > 0) {
                items.push({ product_id: pid, qty: qty });
            }
        });
        if (items.length === 0) {
            localStorage.removeItem('tahuflow_cart');
        } else {
            localStorage.setItem('tahuflow_cart', JSON.stringify(items));
        }
    } catch (e) {
        // Ignore storage errors
    }
}

function removeRow(id) {
    if (document.querySelectorAll('.item-row').length > 1) {
        document.getElementById('row-' + id).remove();
        calculateTotal();
        syncOrderFormToCatalogCart();
    } else {
        alert('Minimal harus ada 1 produk tahu yang dipesan.');
    }
}

function calculateTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.item-row').forEach(r => {
        const select = r.querySelector('.product-select');
        const qty = parseFloat(r.querySelector('.qty-input').value || 0);
        const opt = select.options[select.selectedIndex];
        const price = opt ? parseFloat(opt.getAttribute('data-price') || 0) : 0;
        const sub = price * qty;
        r.querySelector('.row-subtotal').innerText = 'Rp ' + sub.toLocaleString('id-ID');
        if (price > 0 && qty > 0) grandTotal += sub;
    });
    document.getElementById('grandTotalText').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    syncOrderFormToCatalogCart();
}

function syncBankSummary() {
    const selected = document.querySelector('input[name="bank_code"]:checked');
    document.querySelectorAll('.bank-opt').forEach(el => {
        const code = el.getAttribute('data-bank-card');
        el.classList.toggle('active', Boolean(selected && selected.value === code));
    });
    const sumBank = document.getElementById('sumBank');
    if (sumBank && selected) {
        sumBank.innerText = selected.getAttribute('data-bank-label') || (selected.value + ' Virtual Account');
    }
}

document.addEventListener("DOMContentLoaded", function () {
    hydrateCartFromCatalog();
    calculateTotal();
    initDeliveryMap();
    togglePickupMethod();
    syncBankSummary();

    const orderForm = document.querySelector('form[action="{{ route('pelanggan.placeOrder') }}"]');
    if (orderForm) {
        orderForm.addEventListener('submit', function () {
            try {
                localStorage.removeItem('tahuflow_cart');
            } catch (e) {
                // Ignore storage errors
            }
        });
    }

    const neededInput = document.getElementById('needed_date');
    if (neededInput) {
        neededInput.addEventListener('change', function () {
            document.getElementById('sumNeededDate').innerText = neededInput.value || '-';
        });
    }

    const addrEl = document.querySelector('textarea[name="delivery_address"]');
    const hasSavedCoords = {{ old('latitude') ? 'true' : 'false' }};
    if (addrEl) {
        if (!hasSavedCoords && addrEl.value.trim().length > 5 && document.querySelector('input[name="pickup_method"]:checked')?.value === 'delivery') {
            geocodeAddress(false);
        }
        let addrTimer;
        addrEl.addEventListener('blur', function () {
            if (addrEl.value.trim().length > 5 && document.querySelector('input[name="pickup_method"]:checked')?.value === 'delivery') {
                clearTimeout(addrTimer);
                addrTimer = setTimeout(() => geocodeAddress(false), 300);
            }
        });
    }
});
</script>
@endpush
