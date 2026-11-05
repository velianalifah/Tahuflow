@extends('layouts.app')

@section('title', 'Stok Tahu Siap Jual — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 256px;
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
    html { font-size: 14px; }
    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInDown { from { transform: translateY(-56px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floatLogo { 0%, 100% { transform: translateY(0px) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    .wrap { display: flex; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar {
        width: var(--sw); min-width: var(--sw); max-width: var(--sw);
        background: #1a2232;
        display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0;
        z-index: 50; overflow-y: auto; overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }
    .sidebar::-webkit-scrollbar { width: 0; }

    .s-brand {
        display: flex; align-items: center; gap: 11px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
        flex-shrink: 0;
    }
    .s-logo {
        width: 36px; height: 36px; border-radius: 9px;
        object-fit: cover; border: 2px solid rgba(201,168,76,0.4);
        flex-shrink: 0; animation: floatLogo 3.2s ease-in-out infinite;
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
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
        padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68);
        text-decoration: none; font-size: 13px; font-weight: 500;
        margin-bottom: 2px; transition: background .15s, color .15s;
        white-space: nowrap; overflow: hidden;
    }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #2a1c00; font-weight: 700; }
    .s-badge {
        font-size: 11px; font-weight: 700; padding: 1px 7px;
        border-radius: 20px; background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.65); flex-shrink: 0;
    }
    .s-link.active .s-badge { background: rgba(0,0,0,0.12); color: #3d2500; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }

    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border);
        padding: 0 24px; height: 56px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; position: sticky; top: 0; z-index: 40; min-width: 0;
        animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left h2 { font-size: 15px; font-weight: 700; color: var(--text); }
    .tb-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--yellow); color: #3d2500;
        font-size: 12.5px; font-weight: 700; padding: 7px 13px;
        border-radius: 7px; border: none; cursor: pointer;
        text-decoration: none; white-space: nowrap; transition: background .15s;
    }
    .btn-primary:hover { background: var(--yellow-dark); color: #fff; }

    /* Profile */
    .profile-wrap { position: relative; }
    .profile-btn {
        display: flex; align-items: center; gap: 7px; background: none;
        border: 1px solid var(--border); border-radius: 8px;
        padding: 5px 10px 5px 5px; cursor: pointer;
    }
    .p-avatar {
        width: 28px; height: 28px; background: var(--yellow); border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #3d2500;
    }
    .p-dropdown {
        position: absolute; top: calc(100% + 6px); right: 0; width: 210px;
        background: var(--white); border: 1px solid var(--border);
        border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.09);
        padding: 6px; opacity: 0; visibility: hidden;
        transform: translateY(-5px); transition: all .18s ease; z-index: 100;
    }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-info { padding: 10px; border-bottom: 1px solid #f1f5f9; margin-bottom: 4px; }
    .p-item {
        display: flex; align-items: center; width: 100%; padding: 7px 10px;
        font-size: 12.5px; font-weight: 500; color: #374151; border-radius: 6px;
        background: none; border: none; cursor: pointer; text-align: left;
    }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

    /* STATS */
    .stat-row {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px; margin-bottom: 18px;
    }
    .stat {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 11px; padding: 18px 20px; position: relative;
        overflow: hidden; animation: fadeUp 0.5s ease both;
    }
    .stat-accent {
        position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
        border-radius: 11px 0 0 11px;
    }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.blue { background: #2563eb; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; margin-bottom: 6px; }
    .stat-val { font-size: 26px; font-weight: 800; color: var(--text); }
    .stat-val .unit { font-size: 14px; font-weight: 500; color: var(--muted); margin-left: 3px; }

    /* CARD & TABLE */
    .card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 11px; overflow: hidden; animation: fadeUp 0.6s ease both;
    }
    .card-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 16px 20px; border-bottom: 1px solid var(--border);
    }
    .card-head h3 { font-size: 14.5px; font-weight: 700; color: var(--text); }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th {
        text-align: left; padding: 10px 14px; font-size: 10.5px;
        font-weight: 700; text-transform: uppercase; color: var(--muted);
        background: #f9fafb; border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .tbl tbody td {
        padding: 12px 14px; border-bottom: 1px solid #f3f4f6;
        color: #374151; vertical-align: middle; white-space: nowrap;
    }
    .tbl tbody tr:hover td { background: #fffbf2; }

    .stock-badge {
        display: inline-block; padding: 4px 10px; border-radius: 6px;
        font-size: 13px; font-weight: 700;
    }
    .stock-badge.ready { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .stock-badge.low   { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .btn-sm {
        padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px;
        border: 1px solid var(--border); background: var(--white); cursor: pointer;
        transition: all .15s;
    }
    .btn-sm:hover { background: var(--yellow-bg); border-color: var(--yellow); }
    .btn-sm.primary { background: var(--yellow); color: #2a1c00; border: none; font-weight: 700; }
    .btn-sm.primary:hover { background: var(--yellow-dark); color: #fff; }

    /* MODAL */
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,0.5);
        display: none; align-items: center; justify-content: center;
        z-index: 1000; padding: 20px;
    }
    .modal-overlay.active { display: flex; animation: fadeUp .25s ease both; }
    .modal-box {
        background: var(--white); border-radius: 12px; width: 100%; max-width: 440px;
        padding: 22px; box-shadow: 0 16px 36px rgba(0,0,0,0.2);
    }
    .modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .modal-head h3 { font-size: 16px; font-weight: 700; color: var(--text); }
    .close-btn { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); }

    .f-group { margin-bottom: 14px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; color: #374151; }
    .f-input {
        width: 100%; padding: 8px 12px; border: 1px solid var(--border);
        border-radius: 7px; font-size: 13px; font-family: inherit; outline: none;
    }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(201,168,76,0.14); }

    @media (max-width: 860px) {
        .sidebar { display: none; }
        .main { margin-left: 0; }
        .stat-row { grid-template-columns: 1fr; }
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
            <div class="s-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="s-link">Dashboard</a>

            <div class="s-label">Kelola Produk</div>
            <a href="{{ route('products.index') }}" class="s-link active">
                Stok Tahu Siap Jual
                <span class="s-badge">{{ $totalVariants }}</span>
            </a>

            <div class="s-label">Transaksi</div>
            <a href="{{ route('sales.create') }}" class="s-link">Transaksi Baru (Kasir)</a>
            <a href="{{ route('sales.index') }}" class="s-link">Riwayat Transaksi</a>

            <div class="s-label">Pelanggan</div>
            <a href="{{ route('customers.index') }}" class="s-link">Kelola Akun Pelanggan</a>

            <div class="s-label">Laporan</div>
            <a href="{{ route('reports.sales') }}" class="s-link">Laporan Penjualan</a>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Kelola Stok Tahu Siap Jual</h2>
            </div>
            <div class="tb-right">
                <button type="button" class="btn-primary" onclick="openProductModal()">+ Tambah Varian Tahu</button>

                <div class="profile-wrap" id="profileWrap">
                    <button class="profile-btn" id="profileBtn" type="button">
                        <div class="p-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span style="font-size: 12.5px; font-weight: 600;">{{ Auth::user()->name }}</span>
                        <span style="font-size: 10px; color: var(--muted);">▾</span>
                    </button>
                    <div class="p-dropdown">
                        <div class="p-info">
                            <div style="font-size: 13px; font-weight: 700;">{{ Auth::user()->name }}</div>
                            <div style="font-size: 11.5px; color: var(--muted);">{{ Auth::user()->email }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-item logout">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div style="padding: 12px 16px; background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- STATS --}}
            <div class="stat-row">
                <div class="stat">
                    <div class="stat-accent yellow"></div>
                    <div class="stat-label">Total Stok Siap Jual (Semua Varian)</div>
                    <div class="stat-val">{{ number_format($totalStock, 0, ',', '.') }} <span class="unit">unit</span></div>
                </div>
                <div class="stat">
                    <div class="stat-accent blue"></div>
                    <div class="stat-label">Jumlah Varian Produk Tahu</div>
                    <div class="stat-val">{{ $totalVariants }} <span class="unit">varian</span></div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Daftar Produk Tahu Siap Jual</h3>
                        <p>Kelola persediaan stok tahu yang telah diproduksi dan siap dipasarkan.</p>
                    </div>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Produk Tahu</th>
                                <th>Satuan Jual</th>
                                <th>Harga Satuan (Rp)</th>
                                <th>Stok Siap Jual</th>
                                <th style="text-align: right;">Aksi Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr>
                                <td><strong style="color: #6b7280;">{{ $product->code }}</strong></td>
                                <td><strong style="font-size: 13.5px; color: var(--text);">{{ $product->name }}</strong></td>
                                <td><span style="background: #f1f5f9; padding: 2px 7px; border-radius: 4px; font-weight: 600; font-size: 11.5px;">{{ $product->unit }}</span></td>
                                <td><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="stock-badge {{ $product->stock > 0 ? 'ready' : 'low' }}">
                                        {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <button type="button" class="btn-sm primary" onclick="openStockModal({{ $product->id }}, '{{ $product->name }}', {{ $product->stock }}, '{{ $product->unit }}')">
                                        + Update Stok
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 36px; color: var(--muted);">Belum ada produk tahu terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

{{-- MODAL UPDATE STOK --}}
<div class="modal-overlay" id="stockModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="modalProductName">Update Stok Tahu</h3>
            <button class="close-btn" onclick="closeStockModal()">&times;</button>
        </div>
        <form id="stockForm" method="POST" action="">
            @csrf
            <div class="f-group">
                <label>Pilihan Perubahan Stok</label>
                <select name="adjustment_type" class="f-input" required>
                    <option value="add">Tambah Stok (+ Hasil Produksi Siap Jual)</option>
                    <option value="set">Atur Ulang / Set Total Stok Fisik</option>
                </select>
            </div>
            <div class="f-group">
                <label id="modalAmountLabel">Jumlah (Unit/Pack/Papan)</label>
                <input type="number" step="any" min="0" name="amount" class="f-input" placeholder="Masukkan jumlah unit" required>
            </div>
            <div class="f-group">
                <label>Catatan (Opsional)</label>
                <input type="text" name="notes" class="f-input" placeholder="Contoh: Produksi batch pagi, retur, dll">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeStockModal()">Batal</button>
                <button type="submit" class="btn-sm primary">Simpan Perubahan Stok</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH PRODUK BARU --}}
<div class="modal-overlay" id="productModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Tambah Varian Produk Tahu</h3>
            <button class="close-btn" onclick="closeProductModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="f-group">
                <label>Kode Produk</label>
                <input type="text" name="code" class="f-input" placeholder="Contoh: TH-PUTIH-01" required>
            </div>
            <div class="f-group">
                <label>Nama Produk Tahu</label>
                <input type="text" name="name" class="f-input" placeholder="Contoh: Tahu Sutra Putih" required>
            </div>
            <div class="f-group">
                <label>Satuan Jual</label>
                <input type="text" name="unit" class="f-input" placeholder="Contoh: pcs, pack, papan, keranjang" required>
            </div>
            <div class="f-group">
                <label>Harga Jual Satuan (Rp)</label>
                <input type="number" step="any" min="0" name="price" class="f-input" placeholder="Contoh: 15000" required>
            </div>
            <div class="f-group">
                <label>Stok Awal Siap Jual</label>
                <input type="number" step="any" min="0" name="stock" class="f-input" value="0" required>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeProductModal()">Batal</button>
                <button type="submit" class="btn-sm primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) wrap.classList.remove('open'); });
});

function openStockModal(productId, productName, currentStock, unit) {
    document.getElementById('modalProductName').innerText = 'Update Stok: ' + productName;
    document.getElementById('modalAmountLabel').innerText = 'Jumlah (' + unit + ') — Stok saat ini: ' + currentStock + ' ' + unit;
    document.getElementById('stockForm').action = '/stok-tahu/' + productId + '/update-stok';
    document.getElementById('stockModal').classList.add('active');
}

function closeStockModal() {
    document.getElementById('stockModal').classList.remove('active');
}

function openProductModal() {
    document.getElementById('productModal').classList.add('active');
}

function closeProductModal() {
    document.getElementById('productModal').classList.remove('active');
}
</script>
@endpush

