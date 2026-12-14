@extends('layouts.app')

@section('title', 'Riwayat Akun Pelanggan — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 256px;
        --yellow:      #ebd282;
        --yellow-bg:   #fdf9ec;
        --yellow-dark: #d4b65e;
        --bg:    #faf7f2;
        --white: #ffffff;
        --border:#e8dfd3;
        --text:  #2b1e16;
        --muted: #78675a;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { font-size: 14px; }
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
        background: #3b2718; display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0; z-index: 50;
        overflow-y: auto; overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); flex-shrink: 0; }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(235,210,130,0.4); flex-shrink: 0; animation: floatLogo 3.2s ease-in-out infinite; box-shadow: 0 4px 10px rgba(0,0,0,0.18); }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; letter-spacing: -0.3px; white-space: nowrap; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; white-space: nowrap; }
    .s-link { display: flex; align-items: center; justify-content: space-between; padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 2px; transition: background .15s, color .15s; white-space: nowrap; overflow: hidden; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }
    .s-badge { font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 20px; background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.65); flex-shrink: 0; }
    .s-link.active .s-badge { background: rgba(0,0,0,0.12); color: #3b2718; }
    .s-badge.red { background: #fee2e2; color: #b91c1c; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border); padding: 10px 24px; min-height: 64px;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        position: sticky; top: 0; z-index: 40; animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left { min-width: 0; flex-shrink: 1; display: flex; align-items: center; gap: 12px; }
    .tb-accent { width: 4px; height: 32px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%); flex-shrink: 0; }
    .tb-title-group { min-width: 0; }
    .tb-eyebrow { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #9e7b24; margin-bottom: 1px; }
    .tb-left h2 { font-size: 16.5px; font-weight: 800; color: #3b2718; letter-spacing: -0.3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tb-right { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
    .date-widget { display: flex; align-items: center; gap: 9px; padding-right: 14px; border-right: 1px solid var(--border); white-space: nowrap; }
    .date-cal { width: 32px; height: 32px; border-radius: 7px; background: #3b2718; color: #ebd282; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; letter-spacing: -0.5px; flex-shrink: 0; }
    .date-text { line-height: 1.2; }
    .date-day { font-size: 11px; font-weight: 700; color: #9e7b24; text-transform: uppercase; letter-spacing: 0.04em; }
    .date-full { font-size: 12.5px; font-weight: 600; color: #3b2718; }
    .btn-primary {
        display: inline-flex; align-items: center; gap: 5px; background: var(--yellow); color: #3b2718;
        font-size: 12.5px; font-weight: 700; padding: 8px 14px; border-radius: 8px; border: none;
        cursor: pointer; text-decoration: none; white-space: nowrap;
        box-shadow: 0 2px 6px rgba(59, 39, 24, 0.08);
        transition: background .15s, transform .12s, box-shadow .15s;
    }
    .btn-primary:hover { background: #d4b65e; color: #3b2718; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(59, 39, 24, 0.14); }

    /* PROFILE DROPDOWN */
    .profile-wrap { position: relative; flex-shrink: 0; }
    .profile-btn { display: flex; align-items: center; gap: 7px; background: none; border: 1px solid var(--border); border-radius: 8px; padding: 5px 10px 5px 5px; cursor: pointer; }
    .p-avatar { width: 28px; height: 28px; background: var(--yellow); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #3b2718; }
    .p-name { font-size: 12.5px; font-weight: 600; color: var(--text); }
    .p-chevron { font-size: 10px; color: var(--muted); }
    .p-dropdown { position: absolute; top: calc(100% + 6px); right: 0; width: 210px; background: var(--white); border: 1px solid var(--border); border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.09); padding: 6px; opacity: 0; visibility: hidden; transform: translateY(-5px); transition: all .18s ease; z-index: 100; }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-info { padding: 10px; border-bottom: 1px solid #f3ece0; margin-bottom: 4px; }
    .p-info-name { font-size: 13px; font-weight: 700; }
    .p-info-email { font-size: 11.5px; color: var(--muted); margin-top: 1px; }
    .p-role { display: inline-block; margin-top: 5px; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; background: #fcf3d6; color: #6b4f1d; text-transform: uppercase; }
    .p-item { display: flex; align-items: center; width: 100%; padding: 7px 10px; font-size: 12.5px; font-weight: 500; color: #4a3728; border-radius: 6px; background: none; border: none; cursor: pointer; text-align: left; text-decoration: none; }
    .p-item:hover { background: #f8f4ec; }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    /* CONTENT */
    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
    .stat-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
    .stat { background: var(--white); border: 1px solid var(--border); border-radius: 11px; padding: 18px 20px; position: relative; overflow: hidden; animation: fadeUp 0.5s ease both; }
    .stat-accent { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; border-radius: 11px 0 0 11px; }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.blue   { background: #8d6342; }
    .stat-accent.green  { background: #16a34a; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; margin-bottom: 6px; }
    .stat-val { font-size: 24px; font-weight: 800; color: var(--text); }
    .stat-val .unit { font-size: 13px; font-weight: 500; color: var(--muted); margin-left: 3px; }

    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; overflow: hidden; animation: fadeUp 0.6s ease both; box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03); }
    .card-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 22px; border-bottom: 1px solid var(--border); background: #fdfaf5; flex-wrap: wrap; gap: 12px; }
    .card-title-wrap { display: flex; align-items: center; gap: 11px; }
    .card-bar-icon { width: 4px; height: 26px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #7c4d2b 100%); flex-shrink: 0; }
    .card-head h3 { font-size: 15px; font-weight: 800; color: #3b2718; letter-spacing: -0.2px; }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th { text-align: left; padding: 10px 14px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap; }
    .tbl tbody td { padding: 12px 14px; border-bottom: 1px solid #efe8dc; color: #4a3728; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:hover td { background: #fdf9ec; }

    .badge-account { display: inline-block; padding: 3px 8px; border-radius: 5px; font-size: 11.5px; font-weight: 700; }
    .badge-account.active   { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-account.inactive { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
    .badge-account.offline  { background: #efe8dc; color: #78675a; border: 1px solid #e5e7eb; }

    .btn-sm { padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid var(--border); background: var(--white); cursor: pointer; }
    .btn-sm:hover { background: var(--yellow-bg); border-color: var(--yellow); }
    .btn-sm.primary { background: var(--yellow); color: #3b2718; border: none; font-weight: 700; }
    .btn-sm.primary:hover { background: #d4b65e; color: #3b2718; }

    /* MODAL */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal-overlay.active { display: flex; animation: fadeUp .25s ease both; }
    .modal-box { background: var(--white); border-radius: 12px; width: 100%; max-width: 520px; padding: 22px; box-shadow: 0 16px 36px rgba(0,0,0,0.2); max-height: 85vh; overflow-y: auto; }
    .modal-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .modal-head h3 { font-size: 16px; font-weight: 700; color: var(--text); }
    .close-btn { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--muted); }
    .f-group { margin-bottom: 14px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 6px; color: #4a3728; }
    .f-input { width: 100%; padding: 8.5px 12px; border: 1px solid var(--border); border-radius: 7px; font-size: 13px; font-family: inherit; outline: none; }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235,210,130,0.14); }

    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } .stat-row { grid-template-columns: 1fr; } }
    @media (max-width: 600px) { .date-widget { display: none; } }
</style>
@endpush

@section('content')
<div class="wrap">
    @include('partials.admin_sidebar')

    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <div class="tb-accent"></div>
                <div class="tb-title-group">
                    <div class="tb-eyebrow">Manajemen Pelanggan</div>
                    <h2>Riwayat & Kelola Akun Pelanggan</h2>
                </div>
            </div>
            <div class="tb-right">
                <div class="date-widget">
                    <div class="date-cal">{{ \Carbon\Carbon::now()->format('d') }}</div>
                    <div class="date-text">
                        <div class="date-day">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd') }}</div>
                        <div class="date-full">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM YYYY') }}</div>
                    </div>
                </div>
                @include('partials.profile_dropdown')
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="stat-row">
                <div class="stat">
                    <div class="stat-accent yellow"></div>
                    <div class="stat-label">Total Pelanggan Terdata</div>
                    <div class="stat-val">{{ $totalCustomers }} <span class="unit">pelanggan</span></div>
                </div>
                <div class="stat">
                    <div class="stat-accent blue"></div>
                    <div class="stat-label">Akun Login Terdaftar</div>
                    <div class="stat-val">{{ $registeredAccounts }} <span class="unit">akun</span></div>
                </div>
                <div class="stat">
                    <div class="stat-accent green"></div>
                    <div class="stat-label">Akun Aktif</div>
                    <div class="stat-val">{{ $activeAccounts }} <span class="unit">aktif</span></div>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div class="card-title-wrap">
                        <div class="card-bar-icon"></div>
                        <div>
                            <h3>Daftar Akun Pelanggan & Riwayat Pesanan</h3>
                            <p>Kelola akses login pelanggan, perbarui profil atau kata sandi, dan pantau riwayat transaksi tiap akun.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-primary" onclick="openModal('customerModal')">+ Buat Akun Pelanggan</button>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama & Kontak</th>
                                <th>Email Login</th>
                                <th>Riwayat Belanja</th>
                                <th>Status Akun</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $idx => $c)
                            @php
                                $ordersCount = $c->sales->count();
                                $totalSpent = $c->sales->whereNotIn('shipping_status', ['rejected', 'cancelled'])->sum('total');
                                $lastOrder = $c->sales->first();
                                $ordersSummary = $c->sales->map(fn ($s) => [
                                    'invoice_no' => $s->invoice_no,
                                    'date'       => \Carbon\Carbon::parse($s->date)->format('d M Y'),
                                    'total'      => number_format($s->total, 0, ',', '.'),
                                    'payment'    => $s->payment_label,
                                    'shipping'   => $s->shipping_label,
                                ]);
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <strong style="color: var(--text);">{{ $c->name }}</strong>
                                    <div style="font-size: 11.5px; color: var(--muted);">{{ $c->phone ?? 'Tanpa No. HP' }}</div>
                                    @if($c->address)
                                        <div style="font-size: 11px; color: var(--muted); max-width: 210px; white-space: normal;">{{ $c->address }}</div>
                                    @endif
                                </td>
                                <td>{{ $c->user ? $c->user->email : ($c->email ?? '-') }}</td>
                                <td>
                                    <strong>{{ $ordersCount }} pesanan</strong>
                                    <div style="font-size: 11.5px; color: #15803d; font-weight: 600;">Total: Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
                                    @if($lastOrder)
                                        <div style="font-size: 11px; color: var(--muted);">Terakhir: {{ \Carbon\Carbon::parse($lastOrder->date)->format('d M Y') }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($c->user)
                                        @if($c->user->is_active)
                                            <span class="badge-account active">Aktif</span>
                                        @else
                                            <span class="badge-account inactive">Nonaktif</span>
                                        @endif
                                    @else
                                        <span class="badge-account offline">Belum Ada Akun</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <button type="button" class="btn-sm"
                                        onclick='openHistoryModal("{{ addslashes($c->name) }}", @json($ordersSummary))'>
                                        Riwayat ({{ $ordersCount }})
                                    </button>
                                    <button type="button" class="btn-sm primary"
                                        onclick='openEditCustomerModal(@json($c), {{ $c->user ? ($c->user->is_active ? "true" : "false") : "true" }})'>
                                        Edit Akun
                                    </button>
                                    <form method="POST" action="{{ route('customers.destroy', $c->id) }}" style="display:inline;" onsubmit="return confirm('Hapus akun pelanggan {{ $c->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm" style="color:#b91c1c; border-color:#fca5a5;">Hapus</button>
                                    </form>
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
            <button class="close-btn" onclick="closeModal('customerModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            <div class="f-group">
                <label>Nama Lengkap Pelanggan / Usaha</label>
                <input type="text" name="name" class="f-input" placeholder="Masukkan nama Usaha Pelanggan" required>
            </div>
            <div class="f-group">
                <label>Alamat Email (Digunakan untuk Login)</label>
                <input type="email" name="email" class="f-input" placeholder="Masukkan alamat email" required>
            </div>
            <div class="f-group">
                <label>Kata Sandi Awal (Min. 6 Karakter)</label>
                <div class="pwd-wrap">
                    <input type="password" id="custCreatePassword" name="password" class="f-input" placeholder="Password awal akun pelanggan" required>
                    @include('partials.pwd_toggle_btn', ['target' => 'custCreatePassword'])
                </div>
            </div>
            <div class="f-group">
                <label>Nomor Telepon / WhatsApp (Opsional)</label>
                <input type="text" name="phone" class="f-input" placeholder="Masukkan No Telp Pelanggan">
            </div>
            <div class="f-group">
                <label>Alamat Pengiriman (Opsional)</label>
                <textarea name="address" class="f-input" rows="2" placeholder="Masukkan alamat usaha pelanggan"></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeModal('customerModal')">Batal</button>
                <button type="submit" class="btn-sm primary">Buat Akun Pelanggan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT AKUN PELANGGAN --}}
<div class="modal-overlay" id="editCustomerModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit & Kelola Akun Pelanggan</h3>
            <button class="close-btn" onclick="closeModal('editCustomerModal')">&times;</button>
        </div>
        <form id="editCustomerForm" method="POST" action="">
            @csrf
            <div class="f-group">
                <label>Nama Lengkap Pelanggan</label>
                <input type="text" name="name" id="ecName" class="f-input" required>
            </div>
            <div class="f-group">
                <label>Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" id="ecPhone" class="f-input">
            </div>
            <div class="f-group">
                <label>Alamat Pengiriman</label>
                <textarea name="address" id="ecAddress" class="f-input" rows="2"></textarea>
            </div>
            <div class="f-group">
                <label>Reset Kata Sandi Baru (Kosongkan jika tidak ingin mengubah)</label>
                <div class="pwd-wrap">
                    <input type="password" id="custResetPassword" name="new_password" class="f-input" placeholder="Isi kata sandi baru (min. 6 karakter)">
                    @include('partials.pwd_toggle_btn', ['target' => 'custResetPassword'])
                </div>
            </div>
            <div class="f-group">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" id="ecActive" value="1">
                    <span>Akun Aktif (Pelanggan diizinkan login & memesan)</span>
                </label>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeModal('editCustomerModal')">Batal</button>
                <button type="submit" class="btn-sm primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL RIWAYAT PESANAN PELANGGAN --}}
<div class="modal-overlay" id="historyModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="historyTitle">Riwayat Pesanan</h3>
            <button class="close-btn" onclick="closeModal('historyModal')">&times;</button>
        </div>
        <div id="historyBody"></div>
        <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
            <button type="button" class="btn-sm" onclick="closeModal('historyModal')">Tutup</button>
        </div>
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

function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function openEditCustomerModal(c, isActive) {
    document.getElementById('ecName').value = c.name || '';
    document.getElementById('ecPhone').value = c.phone || '';
    document.getElementById('ecAddress').value = c.address || '';
    document.getElementById('ecActive').checked = !!isActive;
    document.getElementById('editCustomerForm').action = '/pelanggan/' + c.id + '/update';
    openModal('editCustomerModal');
}

function openHistoryModal(name, orders) {
    document.getElementById('historyTitle').innerText = 'Riwayat Transaksi: ' + name;
    const body = document.getElementById('historyBody');

    if (!orders || orders.length === 0) {
        body.innerHTML = '<p style="color:#78675a; padding:16px 0; text-align:center;">Pelanggan ini belum memiliki riwayat transaksi.</p>';
    } else {
        let html = '<table class="tbl" style="width:100%; font-size:12px;"><thead><tr><th>Invoice</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>';
        orders.forEach(o => {
            html += `<tr>
                <td><strong>${o.invoice_no}</strong></td>
                <td>${o.date}</td>
                <td><strong>Rp ${o.total}</strong></td>
                <td>${o.payment}<br><span style="color:#78675a;">${o.shipping}</span></td>
            </tr>`;
        });
        html += '</tbody></table>';
        body.innerHTML = html;
    }

    openModal('historyModal');
}
</script>
@endpush
