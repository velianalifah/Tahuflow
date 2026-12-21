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
    .stat-item { min-width: 0; opacity: 0; animation: fadeUp 0.55s cubic-bezier(.22,1,.36,1) both; }
    .stat-item:nth-child(1) { animation-delay: 0.12s; }
    .stat-item:nth-child(2) { animation-delay: 0.22s; }
    .stat-item:nth-child(3) { animation-delay: 0.32s; }
    .stat {
        height: 100%; background: var(--white); border: 1px solid var(--border); border-radius: 11px;
        padding: 18px 20px; position: relative; overflow: hidden; min-width: 0;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        transition: transform 0.24s cubic-bezier(.22, 1, .36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        cursor: default;
    }
    .stat:hover {
        transform: translateY(-6px) scale(1.015);
        box-shadow: 0 16px 32px rgba(59, 39, 24, 0.13);
        border-color: var(--yellow);
    }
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
    .tbl tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 #ebd282; }

    @keyframes statusBlink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%      { opacity: 0.38; transform: scale(0.85); }
    }
    @keyframes statusRing {
        0%        { transform: scale(1); opacity: 0.65; }
        75%, 100% { transform: scale(2.3); opacity: 0; }
    }
    .status-txt { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; white-space: nowrap; }
    .status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; flex-shrink: 0; position: relative; animation: statusBlink 1.5s ease-in-out infinite; }
    .status-dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: inherit; animation: statusRing 1.5s cubic-bezier(0, 0, 0.2, 1) infinite; }
    .status-txt.aktif { color: #15803d; }
    .status-txt.aktif .status-dot { background: #16a34a; }
    .status-txt.nonaktif { color: #dc2626; }
    .status-txt.nonaktif .status-dot { background: #dc2626; }
    .status-txt.offline { color: #78675a; }
    .status-txt.offline .status-dot { background: #9ca3af; }

    .btn-edit-menu {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 12px; font-size: 12px; font-weight: 700;
        border-radius: 7px; border: 1px solid var(--border); background: #fdfaf5;
        color: #3b2718; cursor: pointer; transition: background .15s, border-color .15s, transform .12s;
    }
    .btn-edit-menu:hover, .btn-edit-menu.active { background: var(--yellow); border-color: var(--yellow-dark); transform: translateY(-1px); }

    .act-menu-pop {
        position: fixed; z-index: 300; min-width: 175px;
        background: var(--white); border: 1px solid var(--border); border-radius: 10px;
        box-shadow: 0 12px 28px rgba(43, 30, 22, 0.14); padding: 5px; display: none;
    }
    .act-menu-pop.open { display: block; animation: fadeUp .16s ease both; }
    .act-menu-item {
        display: flex; align-items: center; gap: 8px; width: 100%;
        padding: 8px 11px; border: none; background: none; border-radius: 7px;
        font-family: inherit; font-size: 12.5px; font-weight: 600; color: #3b2718;
        cursor: pointer; text-align: left; transition: background .12s;
    }
    .act-menu-item:hover { background: var(--yellow-bg); }
    .act-menu-item.danger { color: #dc2626; }
    .act-menu-item.danger:hover { background: #fef2f2; }

    .btn-sm { padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid var(--border); background: var(--white); cursor: pointer; text-decoration: none; color: var(--text); display: inline-flex; align-items: center; gap: 5px; }
    .btn-sm:hover { background: var(--yellow-bg); border-color: var(--yellow); }
    .btn-sm.primary { background: var(--yellow); color: #3b2718; border: none; font-weight: 700; }
    .btn-sm.primary:hover { background: #d4b65e; color: #3b2718; }
    .btn-sm.danger-solid { background: #dc2626; color: #fff; border: none; font-weight: 700; }
    .btn-sm.danger-solid:hover { background: #b91c1c; }
    .del-icon-wrap {
        width: 44px; height: 44px; border-radius: 10px;
        background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;
        display: flex; align-items: center; justify-content: center; margin-bottom: 14px;
    }

    /* ANIMATED TOGGLE SWITCH */
    .f-group label.switch-row {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        padding: 13px 16px; border-radius: 10px; border: 1px solid var(--border);
        background: #fdfaf5; cursor: pointer; margin-bottom: 0;
        transition: border-color .2s, background .2s;
    }
    .f-group label.switch-row:hover { border-color: var(--yellow); background: var(--yellow-bg); }
    .switch-text { flex: 1; font-size: 13px; font-weight: 700; color: #3b2718; line-height: 1.4; }
    .switch-sub { display: block; font-size: 11.5px; font-weight: 500; color: var(--muted); margin-top: 3px; }
    .toggle-switch { position: relative; display: inline-block; width: 46px; height: 26px; flex-shrink: 0; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
    .toggle-slider {
        position: absolute; inset: 0; border-radius: 999px;
        background: #d1d5db; transition: background .25s ease, box-shadow .25s ease;
    }
    .toggle-slider::before {
        content: ''; position: absolute; left: 3px; top: 3px;
        width: 20px; height: 20px; border-radius: 50%; background: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        transition: transform .3s cubic-bezier(.34, 1.56, .64, 1);
    }
    .toggle-switch input:checked + .toggle-slider {
        background: #16a34a;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.16);
    }
    .toggle-switch input:checked + .toggle-slider::before {
        transform: translateX(20px);
    }
    @keyframes modalPop {
        from { opacity: 0; transform: scale(0.92) translateY(8px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-overlay.pop.active .modal-box { animation: modalPop .22s cubic-bezier(.22,1,.36,1) both; }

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

    .mob-cust-list { display: none; padding: 12px; flex-direction: column; gap: 10px; }
    .mob-cust-card {
        background: #ffffff; border: 1px solid var(--border); border-radius: 10px;
        padding: 13px 14px; display: flex; flex-direction: column; gap: 7px;
        box-shadow: 0 1px 4px rgba(59, 39, 24, 0.04);
    }
    .mob-cust-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .mob-cust-name { font-size: 13.5px; font-weight: 800; color: var(--text); }
    .mob-cust-meta { font-size: 11.5px; color: var(--muted); margin-top: 2px; word-break: break-word; }
    .mob-cust-addr {
        font-size: 11.5px; color: var(--muted); line-height: 1.35;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        padding-top: 6px; border-top: 1px dashed #efe8dc;
    }

    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } }
    @media (max-width: 600px) {
        .date-widget { display: none; }
        .tb-eyebrow { display: none; }
        .stat-row {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }
        .stat { padding: 10px 10px 9px; border-radius: 9px; }
        .stat-label { font-size: 9px; line-height: 1.25; margin-bottom: 3px; }
        .stat-val { font-size: 18px; }
        .stat-val .unit { font-size: 10px; }
        .card-head {
            display: flex; align-items: center; justify-content: space-between;
            gap: 8px; padding: 12px 14px;
        }
        .card-head h3 { font-size: 13.5px; line-height: 1.25; }
        .card-head p { display: none; }
        .card-head .btn-primary {
            width: auto; padding: 7px 11px; font-size: 11.5px; flex-shrink: 0;
        }
        .mob-cust-list { padding: 10px; gap: 8px; }
        .mob-cust-card { padding: 10px 12px; gap: 5px; }
        .mob-cust-name { font-size: 13px; }
        .mob-cust-meta { font-size: 11px; }
        .mob-cust-addr { font-size: 11px; padding-top: 4px; -webkit-line-clamp: 1; }
        .tbl-wrap { display: none; }
        .mob-cust-list { display: flex; }
    }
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
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent yellow"></div>
                        <div class="stat-label">Total Pelanggan Terdata</div>
                        <div class="stat-val">{{ $totalCustomers }} <span class="unit">pelanggan</span></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent blue"></div>
                        <div class="stat-label">Akun Login Terdaftar</div>
                        <div class="stat-val">{{ $registeredAccounts }} <span class="unit">akun</span></div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent green"></div>
                        <div class="stat-label">Akun Aktif</div>
                        <div class="stat-val">{{ $activeAccounts }} <span class="unit">aktif</span></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <div class="card-title-wrap">
                        <div class="card-bar-icon"></div>
                        <div>
                            <h3>Daftar Akun Pelanggan</h3>
                            <p>Kelola akses login pelanggan, perbarui profil atau kata sandi, dan pantau riwayat transaksi tiap akun.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-primary" onclick="openModal('customerModal')">+ Buat Akun</button>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama & Kontak</th>
                                <th>Email Login</th>
                                <th>Status Akun</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $idx => $c)
                            @php
                                $ordersSummary = $c->sales->map(fn ($s) => [
                                    'invoice_no' => $s->invoice_no,
                                    'date'       => \Carbon\Carbon::parse($s->date)->format('d M Y'),
                                    'total'      => number_format($s->total, 0, ',', '.'),
                                    'payment'    => $s->payment_label,
                                    'shipping'   => $s->shipping_label,
                                ]);
                                $isActive = $c->user ? (bool) $c->user->is_active : false;
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <strong style="color: var(--text);">{{ $c->name }}</strong>
                                    <div style="font-size: 11.5px; color: var(--muted);">{{ $c->phone ?? 'Tanpa No. HP' }}</div>
                                    @if($c->address)
                                        <div style="font-size: 11px; color: var(--muted); max-width: 240px; white-space: normal;">{{ $c->address }}</div>
                                    @endif
                                </td>
                                <td>{{ $c->user ? $c->user->email : ($c->email ?? '-') }}</td>
                                <td>
                                    @if($c->user)
                                        <span class="status-txt {{ $isActive ? 'aktif' : 'nonaktif' }}">
                                            <span class="status-dot"></span>
                                            {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    @else
                                        <span class="status-txt offline">
                                            <span class="status-dot"></span>
                                            Belum Ada Akun
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-edit-menu"
                                        onclick='toggleCustMenu(event, this, @json($c), {{ $c->user ? ($c->user->is_active ? "true" : "false") : "true" }}, @json($ordersSummary))'>
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 36px; color: var(--muted);">Belum ada pelanggan terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mob-cust-list">
                    @forelse($customers as $c)
                    @php
                        $ordersSummary = $c->sales->map(fn ($s) => [
                            'invoice_no' => $s->invoice_no,
                            'date'       => \Carbon\Carbon::parse($s->date)->format('d M Y'),
                            'total'      => number_format($s->total, 0, ',', '.'),
                            'payment'    => $s->payment_label,
                            'shipping'   => $s->shipping_label,
                        ]);
                        $isActive = $c->user ? (bool) $c->user->is_active : false;
                    @endphp
                    <div class="mob-cust-card">
                        <div class="mob-cust-top">
                            <div style="min-width: 0;">
                                <div class="mob-cust-name">{{ $c->name }}</div>
                                <div class="mob-cust-meta">{{ $c->user ? $c->user->email : ($c->email ?? '-') }}</div>
                                <div class="mob-cust-meta">{{ $c->phone ?? 'Tanpa No. HP' }}</div>
                            </div>
                            <button type="button" class="btn-edit-menu"
                                onclick='toggleCustMenu(event, this, @json($c), {{ $c->user ? ($c->user->is_active ? "true" : "false") : "true" }}, @json($ordersSummary))'>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                </svg>
                                Edit
                            </button>
                        </div>

                        @if($c->address)
                            <div class="mob-cust-addr">{{ $c->address }}</div>
                        @endif

                        <div>
                            @if($c->user)
                                <span class="status-txt {{ $isActive ? 'aktif' : 'nonaktif' }}">
                                    <span class="status-dot"></span>
                                    {{ $isActive ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            @else
                                <span class="status-txt offline">
                                    <span class="status-dot"></span>
                                    Belum Ada Akun
                                </span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 28px; color: var(--muted); font-size: 13px;">Belum ada pelanggan terdaftar.</div>
                    @endforelse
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
                <label>Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" class="f-input" placeholder="Masukkan No Telp Pelanggan" required>
            </div>
            <div class="f-group">
                <label>Alamat Pengiriman</label>
                <textarea name="address" class="f-input" rows="2" placeholder="Masukkan alamat usaha pelanggan" required></textarea>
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
                <input type="text" name="phone" id="ecPhone" class="f-input" required>
            </div>
            <div class="f-group">
                <label>Alamat Pengiriman</label>
                <textarea name="address" id="ecAddress" class="f-input" rows="2" required></textarea>
            </div>
            <div class="f-group">
                <label>Reset Kata Sandi Baru (Kosongkan jika tidak ingin mengubah)</label>
                <div class="pwd-wrap">
                    <input type="password" id="custResetPassword" name="new_password" class="f-input" placeholder="Isi kata sandi baru (min. 6 karakter)">
                    @include('partials.pwd_toggle_btn', ['target' => 'custResetPassword'])
                </div>
            </div>
            <div class="f-group">
                <label class="switch-row" for="ecActive">
                    <span class="switch-text">
                        <span id="ecActiveTitle">Akun Aktif</span>
                        <span class="switch-sub" id="ecActiveSub">Pelanggan diizinkan login &amp; memesan</span>
                    </span>
                    <span class="toggle-switch">
                        <input type="checkbox" name="is_active" id="ecActive" value="1" onclick="return handleActiveSwitchClick(event)">
                        <span class="toggle-slider"></span>
                    </span>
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
    <div class="modal-box" style="max-width: 600px;">
        <div class="modal-head">
            <h3 id="historyTitle">Riwayat Pesanan</h3>
        </div>
        <div id="historyBody"></div>
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-top: 18px;">
            <a id="historyPdfBtn" href="#" class="btn-sm primary">⬇ Unduh PDF</a>
            <button type="button" class="btn-sm" onclick="closeModal('historyModal')">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI NONAKTIFKAN AKUN --}}
<div class="modal-overlay pop" id="deactivateConfirmModal" style="z-index: 1100;">
    <div class="modal-box" style="max-width: 390px;">
        <div class="del-icon-wrap" style="background: #fffbeb; border-color: #fde68a; color: #d97706;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <div class="modal-head" style="margin-bottom: 8px;">
            <h3>Nonaktifkan Akun Pelanggan?</h3>
        </div>
        <p style="font-size: 13px; color: var(--muted); line-height: 1.55;">
            Apakah Anda yakin ingin menonaktifkan akun pelanggan <strong id="deactivateCustomerLabel" style="color: var(--text);"></strong>? Pelanggan ini tidak akan bisa login maupun memesan tahu.
        </p>
        <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 22px;">
            <button type="button" class="btn-sm" onclick="cancelDeactivateSwitch()">Batal</button>
            <button type="button" class="btn-sm danger-solid" onclick="confirmDeactivateSwitch()">Ya, Nonaktifkan</button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS AKUN PELANGGAN --}}
<div class="modal-overlay" id="deleteCustomerModal">
    <div class="modal-box" style="max-width: 400px;">
        <div class="del-icon-wrap">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                <path d="M10 11v6"></path>
                <path d="M14 11v6"></path>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
            </svg>
        </div>
        <div class="modal-head" style="margin-bottom: 8px;">
            <h3>Konfirmasi Hapus Akun</h3>
        </div>
        <p style="font-size: 13px; color: var(--muted); line-height: 1.55;">
            Apakah Anda yakin ingin menghapus akun pelanggan <strong id="deleteCustomerLabel" style="color: var(--text);"></strong>? Data akun login pelanggan ini akan dihapus.
        </p>
        <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 22px;">
            <button type="button" class="btn-sm" onclick="closeModal('deleteCustomerModal')">Batal</button>
            <button type="button" class="btn-sm danger-solid" onclick="confirmCustDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>

{{-- DROPDOWN AKSI PELANGGAN --}}
<div class="act-menu-pop" id="custActionMenu">
    <button type="button" class="act-menu-item" onclick="handleCustHistory()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
        Riwayat Pesanan
    </button>
    <button type="button" class="act-menu-item" onclick="handleCustEdit()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
        Edit Akun
    </button>
    <button type="button" class="act-menu-item danger" onclick="handleCustDelete()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>
        Hapus
    </button>
</div>
<form id="deleteCustomerForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
let activeCustData = null;
let activeCustIsActive = true;
let activeCustOrders = [];
let activeCustBtn = null;

document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    btn.addEventListener('click', e => { e.stopPropagation(); wrap.classList.toggle('open'); });
    document.addEventListener('click', e => {
        if (!wrap.contains(e.target)) wrap.classList.remove('open');
        const menu = document.getElementById('custActionMenu');
        if (menu && !menu.contains(e.target) && (!activeCustBtn || !activeCustBtn.contains(e.target))) {
            closeCustMenu();
        }
    });
    window.addEventListener('scroll', closeCustMenu, true);
});

function toggleCustMenu(e, btnEl, cust, isActive, orders) {
    e.stopPropagation();
    const menu = document.getElementById('custActionMenu');
    const isSame = activeCustBtn === btnEl && menu.classList.contains('open');
    closeCustMenu();
    if (isSame) return;

    activeCustData = cust;
    activeCustIsActive = isActive;
    activeCustOrders = orders;
    activeCustBtn = btnEl;
    btnEl.classList.add('active');

    menu.classList.add('open');
    const rect = btnEl.getBoundingClientRect();
    const menuRect = menu.getBoundingClientRect();
    let top = rect.bottom + 6;
    if (top + menuRect.height > window.innerHeight - 12) {
        top = rect.top - menuRect.height - 6;
    }
    let left = rect.right - menuRect.width;
    if (left < 12) left = 12;

    menu.style.top = top + 'px';
    menu.style.left = left + 'px';
}

function closeCustMenu() {
    const menu = document.getElementById('custActionMenu');
    if (menu) menu.classList.remove('open');
    if (activeCustBtn) activeCustBtn.classList.remove('active');
    activeCustBtn = null;
}

function handleCustHistory() {
    if (!activeCustData) return;
    const c = activeCustData;
    const orders = activeCustOrders;
    closeCustMenu();
    openHistoryModal(c.id, c.name, orders);
}

function handleCustEdit() {
    if (!activeCustData) return;
    const c = activeCustData;
    const isAct = activeCustIsActive;
    closeCustMenu();
    openEditCustomerModal(c, isAct);
}

function handleCustDelete() {
    if (!activeCustData) return;
    const c = activeCustData;
    closeCustMenu();
    document.getElementById('deleteCustomerLabel').innerText = c.name;
    document.getElementById('deleteCustomerForm').action = '/pelanggan/' + c.id;
    openModal('deleteCustomerModal');
}

function confirmCustDelete() {
    document.getElementById('deleteCustomerForm').submit();
}

function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function syncActiveSwitchLabel() {
    const isChecked = document.getElementById('ecActive').checked;
    document.getElementById('ecActiveTitle').innerText = isChecked ? 'Akun Aktif' : 'Akun Nonaktif';
    document.getElementById('ecActiveSub').innerText = isChecked
        ? 'Pelanggan diizinkan login & memesan'
        : 'Pelanggan tidak dapat login & memesan';
}

function handleActiveSwitchClick(e) {
    const cb = document.getElementById('ecActive');
    // Saat user menggeser dari Aktif (ON) ke Nonaktif (OFF), tahan dulu & tampilkan popup konfirmasi
    if (!cb.checked) {
        e.preventDefault();
        cb.checked = true;
        document.getElementById('deactivateCustomerLabel').innerText = document.getElementById('ecName').value || 'ini';
        openModal('deactivateConfirmModal');
        return false;
    }
    syncActiveSwitchLabel();
    return true;
}

function confirmDeactivateSwitch() {
    document.getElementById('ecActive').checked = false;
    syncActiveSwitchLabel();
    closeModal('deactivateConfirmModal');
}

function cancelDeactivateSwitch() {
    document.getElementById('ecActive').checked = true;
    syncActiveSwitchLabel();
    closeModal('deactivateConfirmModal');
}

function openEditCustomerModal(c, isActive) {
    document.getElementById('ecName').value = c.name || '';
    document.getElementById('ecPhone').value = c.phone || '';
    document.getElementById('ecAddress').value = c.address || '';
    document.getElementById('ecActive').checked = !!isActive;
    syncActiveSwitchLabel();
    document.getElementById('editCustomerForm').action = '/pelanggan/' + c.id + '/update';
    openModal('editCustomerModal');
}

function openHistoryModal(customerId, name, orders) {
    document.getElementById('historyTitle').innerText = 'Riwayat Pesanan: ' + name;
    document.getElementById('historyPdfBtn').href = '/pelanggan/' + customerId + '/riwayat-pdf';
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
