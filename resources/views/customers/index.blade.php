@extends('layouts.app')

@section('title', 'Kelola Akun Pelanggan — TahuFlow')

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
        padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68);
        text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 2px;
        transition: background .15s, color .15s; white-space: nowrap; overflow: hidden;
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
    .tb-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--yellow); color: #3d2500; font-size: 12.5px;
        font-weight: 700; padding: 7px 13px; border-radius: 7px;
        border: none; cursor: pointer; text-decoration: none; white-space: nowrap;
    }
    .btn-primary:hover { background: var(--yellow-dark); color: #fff; }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }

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
        background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        overflow: hidden; animation: fadeUp 0.6s ease both;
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

    .badge-account {
        display: inline-block; padding: 3px 8px; border-radius: 5px;
        font-size: 11.5px; font-weight: 700;
    }
    .badge-account.active { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-account.offline { background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; }

    /* MODAL */
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,0.5);
        display: none; align-items: center; justify-content: center;
        z-index: 1000; padding: 20px;
    }
    .modal-overlay.active { display: flex; animation: fadeUp .25s ease both; }
    .modal-box {
        background: var(--white); border-radius: 12px; width: 100%; max-width: 460px;
        padding: 22px; box-shadow: 0 16px 36px rgba(0,0,0,0.2);
    }
    .modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .modal-head h3 { font-size: 16px; font-weight: 700; color: var(--text); }
    .close-btn { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); }

    .f-group { margin-bottom: 14px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; color: #374151; }
    .f-input {
        width: 100%; padding: 8.5px 12px; border: 1px solid var(--border);
        border-radius: 7px; font-size: 13px; font-family: inherit; outline: none;
    }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(201,168,76,0.14); }

    .btn-sm {
        padding: 7px 14px; font-size: 12.5px; font-weight: 600; border-radius: 6px;
        border: 1px solid var(--border); background: var(--white); cursor: pointer;
    }
    .btn-sm.primary { background: var(--yellow); color: #2a1c00; border: none; font-weight: 700; }
    .btn-sm.primary:hover { background: var(--yellow-dark); color: #fff; }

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
            <a href="{{ route('products.index') }}" class="s-link">Stok Tahu Siap Jual</a>

            <div class="s-label">Transaksi</div>
            <a href="{{ route('sales.create') }}" class="s-link">Transaksi Baru (Kasir)</a>
            <a href="{{ route('sales.index') }}" class="s-link">Riwayat Transaksi</a>

            <div class="s-label">Pelanggan</div>
            <a href="{{ route('customers.index') }}" class="s-link active">Kelola Akun Pelanggan</a>

            <div class="s-label">Laporan</div>
            <a href="{{ route('reports.sales') }}" class="s-link">Laporan Penjualan</a>
        </nav>
    </aside>

    {{-- MAIN --}}
    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Kelola Akun Pelanggan</h2>
            </div>
            <div class="tb-right">
                <button type="button" class="btn-primary" onclick="openCustomerModal()">+ Buat Akun Pelanggan</button>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div style="padding: 12px 16px; background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="padding: 12px 16px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- STATS --}}
            <div class="stat-row">
                <div class="stat">
                    <div class="stat-accent yellow"></div>
                    <div class="stat-label">Total Pelanggan Terdata</div>
                    <div class="stat-val">{{ $totalCustomers }} <span class="unit">pelanggan</span></div>
                </div>
                <div class="stat">
                    <div class="stat-accent blue"></div>
                    <div class="stat-label">Akun Pelanggan Aktif (Bisa Login)</div>
                    <div class="stat-val">{{ $registeredAccounts }} <span class="unit">akun</span></div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Daftar Pelanggan & Akun Akses</h3>
                        <p>Kelola data pelanggan dan buatkan akun agar pelanggan dapat memesan tahu secara online.</p>
                    </div>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Email Login</th>
                                <th>No. Telepon / WA</th>
                                <th>Alamat Pengiriman</th>
                                <th>Akses Akun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $idx => $c)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong style="color: var(--text);">{{ $c->name }}</strong></td>
                                <td>{{ $c->user ? $c->user->email : ($c->email ?? '-') }}</td>
                                <td>{{ $c->phone ?? '-' }}</td>
                                <td>
                                    <div style="max-width: 240px; white-space: normal; color: var(--muted); font-size: 12px;">
                                        {{ $c->address ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    @if($c->user_id)
                                        <span class="badge-account active">✓ Akun Login Aktif</span>
                                    @else
                                        <span class="badge-account offline">Pelanggan Offline</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 36px; color: var(--muted);">Belum ada pelanggan terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

{{-- MODAL BUAT AKUN PELANGGAN BARU --}}
<div class="modal-overlay" id="customerModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Buat Akun Pelanggan Baru</h3>
            <button class="close-btn" onclick="closeCustomerModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            <div class="f-group">
                <label>Nama Lengkap Pelanggan / Usaha</label>
                <input type="text" name="name" class="f-input" placeholder="Contoh: Toko Tahu Pak Rudi / Ibu Ani" required>
            </div>
            <div class="f-group">
                <label>Alamat Email (Digunakan untuk Login)</label>
                <input type="email" name="email" class="f-input" placeholder="contoh: pakrudi@email.com" required>
            </div>
            <div class="f-group">
                <label>Kata Sandi / Password Awal (Min. 6 Karakter)</label>
                <input type="password" name="password" class="f-input" placeholder="Buatkan password awal untuk pelanggan" required>
            </div>
            <div class="f-group">
                <label>Nomor Telepon / WhatsApp (Opsional)</label>
                <input type="text" name="phone" class="f-input" placeholder="Contoh: 081234567890">
            </div>
            <div class="f-group">
                <label>Alamat Pengiriman (Opsional)</label>
                <textarea name="address" class="f-input" rows="2" placeholder="Contoh: Jl. Merdeka No. 10, Pasar Baru"></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeCustomerModal()">Batal</button>
                <button type="submit" class="btn-sm primary">Buat Akun Pelanggan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openCustomerModal() {
    document.getElementById('customerModal').classList.add('active');
}
function closeCustomerModal() {
    document.getElementById('customerModal').classList.remove('active');
}
</script>
@endpush

