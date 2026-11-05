@extends('layouts.app')

@section('title', 'Pesan Tahu Baru — TahuFlow')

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
    .btn-back {
        padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: 7px;
        border: 1px solid var(--border); background: var(--white); text-decoration: none; color: var(--text);
    }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    .grid-order {
        display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start;
    }

    .card {
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        padding: 22px; animation: fadeUp 0.5s ease both;
    }
    .card-title { font-size: 15px; font-weight: 700; margin-bottom: 16px; color: var(--text); }

    .f-group { margin-bottom: 15px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .f-input {
        width: 100%; padding: 9px 12px; border: 1px solid var(--border);
        border-radius: 7px; font-size: 13px; outline: none; font-family: inherit;
    }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(201,168,76,0.14); }

    /* ITEM ROW */
    .item-row {
        display: grid; grid-template-columns: 2fr 1fr 1fr 40px; gap: 10px; align-items: center;
        padding: 10px 0; border-bottom: 1px solid #f3f4f6;
    }
    .btn-remove {
        background: #fee2e2; border: 1px solid #fca5a5; color: #b91c1c; border-radius: 6px;
        height: 34px; width: 34px; cursor: pointer; font-weight: bold;
    }

    /* SUMMARY CARD */
    .summary-card {
        background: #fffdf9; border: 2px solid var(--yellow); border-radius: 11px;
        padding: 22px; position: sticky; top: 76px; animation: fadeUp 0.6s ease both;
    }
    .sum-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; color: #4b5563; }
    .sum-row.total { font-size: 18px; font-weight: 800; color: #111827; border-top: 1px dashed #d1d5db; padding-top: 14px; margin-top: 14px; }

    .btn-submit {
        width: 100%; padding: 13px; background: var(--yellow); border: none; border-radius: 8px;
        font-size: 14.5px; font-weight: 800; color: #2a1c00; cursor: pointer; margin-top: 18px;
        transition: background .15s, transform .1s;
    }
    .btn-submit:hover { background: var(--yellow-dark); color: #fff; transform: translateY(-1px); }

    @media (max-width: 900px) {
        .grid-order { grid-template-columns: 1fr; }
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
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link active">Pesan Tahu Baru</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link">Pesanan Saya</a>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Formulir Pemesanan Tahu Baru</h2>
            </div>
            <div>
                <a href="{{ route('pelanggan.dashboard') }}" class="btn-back">← Kembali</a>
            </div>
        </header>

        <div class="content">
            @if($errors->any())
                <div style="padding: 12px 16px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('pelanggan.placeOrder') }}">
                @csrf
                <div class="grid-order">
                    {{-- LEFT: ITEMS & ADDRESS --}}
                    <div>
                        <div class="card" style="margin-bottom: 18px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                <div class="card-title" style="margin-bottom: 0;">1. Pilih Varian Tahu & Jumlah</div>
                                <button type="button" class="btn-back" onclick="addItemRow()">+ Tambah Produk</button>
                            </div>

                            <div id="itemsContainer">
                                <div class="item-row" id="row-0">
                                    <div>
                                        <select name="items[0][product_id]" class="f-input product-select" required onchange="calculateTotal()">
                                            <option value="">-- Pilih Tahu --</option>
                                            @foreach($products as $p)
                                                <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}">
                                                    {{ $p->name }} (Rp {{ number_format($p->price, 0) }} / {{ $p->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <input type="number" min="1" step="any" name="items[0][qty]" class="f-input qty-input" value="1" placeholder="Jumlah" required oninput="calculateTotal()">
                                    </div>
                                    <div style="font-weight: 700; text-align: right; font-size: 13.5px;" class="row-subtotal">
                                        Rp 0
                                    </div>
                                    <div style="text-align: center;">
                                        <button type="button" class="btn-remove" onclick="removeRow(0)">&times;</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-title">2. Detail Pengiriman & Catatan</div>
                            <div class="f-group">
                                <label>Alamat Lengkap Pengiriman</label>
                                <textarea name="delivery_address" class="f-input" rows="3" placeholder="Masukkan alamat lengkap pengantaran tahu..." required>{{ $user->address ?? '' }}</textarea>
                            </div>
                            <div class="f-group" style="margin-bottom: 0;">
                                <label>Catatan Tambahan (Opsional)</label>
                                <input type="text" name="notes" class="f-input" placeholder="Contoh: Kirim sebelum jam 9 pagi / Tahu baru diangkat">
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: SUMMARY --}}
                    <div>
                        <div class="summary-card">
                            <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: #111827;">Ringkasan Pesanan</h3>

                            <div class="sum-row">
                                <span>Pemesan:</span>
                                <strong>{{ $user->name }}</strong>
                            </div>
                            <div class="sum-row">
                                <span>Metode:</span>
                                <strong style="color: #0284c7;">Pemesanan Online</strong>
                            </div>
                            <div class="sum-row total">
                                <span>Estimasi Total:</span>
                                <span id="grandTotalText" style="color: #b45309;">Rp 0</span>
                            </div>

                            <button type="submit" class="btn-submit">
                                🚀 Kirim Pesanan Sekarang
                            </button>
                            <p style="font-size: 11px; color: var(--muted); text-align: center; margin-top: 10px;">
                                Tim pabrik tahu akan segera memverifikasi dan menyiapkan pesanan Anda.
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
<script>
let rowCount = 1;

const productOptions = `
    <option value="">-- Pilih Tahu --</option>
    @foreach($products as $p)
        <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}">
            {{ $p->name }} (Rp {{ number_format($p->price, 0) }} / {{ $p->unit }})
        </option>
    @endforeach
`;

function addItemRow() {
    const container = document.getElementById('itemsContainer');
    const rowId = rowCount++;
    const rowHtml = `
        <div class="item-row" id="row-${rowId}">
            <div>
                <select name="items[${rowId}][product_id]" class="f-input product-select" required onchange="calculateTotal()">
                    ${productOptions}
                </select>
            </div>
            <div>
                <input type="number" min="1" step="any" name="items[${rowId}][qty]" class="f-input qty-input" value="1" placeholder="Jumlah" required oninput="calculateTotal()">
            </div>
            <div style="font-weight: 700; text-align: right; font-size: 13.5px;" class="row-subtotal">
                Rp 0
            </div>
            <div style="text-align: center;">
                <button type="button" class="btn-remove" onclick="removeRow(${rowId})">&times;</button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', rowHtml);
    calculateTotal();
}

function removeRow(id) {
    const row = document.getElementById('row-' + id);
    const allRows = document.querySelectorAll('.item-row');
    if (allRows.length > 1) {
        row.remove();
        calculateTotal();
    } else {
        alert('Minimal harus ada 1 produk tahu yang dipesan.');
    }
}

function calculateTotal() {
    let grandTotal = 0;
    const rows = document.querySelectorAll('.item-row');
    rows.forEach(r => {
        const select = r.querySelector('.product-select');
        const qtyInput = r.querySelector('.qty-input');
        const subtotalEl = r.querySelector('.row-subtotal');

        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption.getAttribute('data-price') || 0);
        const qty = parseFloat(qtyInput.value || 0);

        const subtotal = price * qty;
        subtotalEl.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');

        if (price > 0 && qty > 0) {
            grandTotal += subtotal;
        }
    });

    document.getElementById('grandTotalText').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

document.addEventListener("DOMContentLoaded", function () {
    calculateTotal();
});
</script>
@endpush

