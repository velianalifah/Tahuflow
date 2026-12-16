@extends('layouts.app')

@section('title', 'Edit Profil — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 256px;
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
    html { font-size: 14px; }
    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        overflow-x: hidden;
    }

    .wrap { display: flex; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar {
        width: var(--sw); min-width: var(--sw); max-width: var(--sw);
        background: #3b2718; display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0; z-index: 50;
        overflow-y: auto;
    }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(235,210,130,0.4); }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; }
    .s-link { display: flex; align-items: center; justify-content: space-between; padding: 8.5px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 2px; transition: background .15s, color .15s; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }
    .s-badge { font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 20px; background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.65); }
    .s-badge.red { background: #fee2e2; color: #b91c1c; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border);
        padding: 10px 24px; min-height: 64px;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        position: sticky; top: 0; z-index: 40;
    }
    .tb-title-wrap { display: flex; align-items: center; gap: 12px; }
    .tb-accent { width: 4px; height: 32px; background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%); border-radius: 4px; }
    .tb-eyebrow { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #9e7b24; margin-bottom: 1px; }
    .tb-left h2 { font-size: 16.5px; font-weight: 800; color: #3b2718; }

    /* Full-width content */
    .content { padding: 22px 24px 34px; width: 100%; flex: 1; min-width: 0; }

    .profile-hero {
        background: var(--white); border: 1px solid var(--border); border-radius: 12px;
        padding: 20px 24px; display: flex; align-items: center; gap: 16px; margin-bottom: 18px;
    }
    .hero-avatar {
        width: 58px; height: 58px; border-radius: 50%; background: #e8dfd3; color: #5c4838;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        border: 2px solid var(--yellow);
    }
    .hero-name { font-size: 18px; font-weight: 800; color: #3b2718; }
    .hero-meta { font-size: 13px; color: var(--muted); margin-top: 3px; }

    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: stretch; }
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 22px 24px; display: flex; flex-direction: column; }
    .card h3 { font-size: 15px; font-weight: 800; color: #3b2718; margin-bottom: 4px; }
    .card .sub { font-size: 12px; color: var(--muted); margin-bottom: 18px; }

    .f-group { margin-bottom: 14px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #4a3728; margin-bottom: 6px; }
    .f-input { width: 100%; padding: 9.5px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; outline: none; background: #fff; }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235, 210, 130, 0.25); }

    .btn-save {
        padding: 9.5px 18px; background: var(--yellow); color: #3b2718;
        font-size: 13px; font-weight: 700; border: none; border-radius: 8px; cursor: pointer;
        transition: background .15s;
    }
    .btn-save:hover { background: var(--yellow-dark); }

    .bottom-actions {
        margin-top: 20px;
        display: none;
        justify-content: flex-start;
    }
    .btn-back-brown {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        background: #3b2718;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        border-radius: 8px;
        text-decoration: none;
        transition: background .15s, transform .12s;
    }
    .btn-back-brown:hover {
        background: #5c3d24;
        transform: translateY(-1px);
    }

    @media (max-width: 860px) {
        .sidebar { display: none; }
        .main { margin-left: 0; }
        .grid-2 { grid-template-columns: 1fr; }
        .bottom-actions { display: flex; margin-top: 14px; }
        .btn-back-brown { padding: 7px 13px; font-size: 12px; border-radius: 7px; }
    }
</style>
@endpush

@section('content')
<div class="wrap">
    @if(in_array($user->role, ['pelanggan', 'user']))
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
                <a href="{{ route('pelanggan.dashboard') }}" class="s-link">Katalog & Beranda</a>
                <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu Daring</a>
                <a href="{{ route('pelanggan.orders') }}" class="s-link">Pesanan & Pengiriman</a>
                <div class="s-label">Akun</div>
                <a href="{{ route('profile.edit') }}" class="s-link active">Edit Profil</a>
            </nav>
        </aside>
    @else
        @include('partials.admin_sidebar')
    @endif

    <main class="main">
        <header class="topbar">
            <div class="tb-title-wrap">
                <div class="tb-accent"></div>
                <div class="tb-left">
                    <div class="tb-eyebrow">Akun Pengguna</div>
                    <h2>Pengaturan Profil Akun</h2>
                </div>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="profile-hero">
                <div class="hero-avatar" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="34" height="34" fill="currentColor">
                        <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v2h20v-2c0-3.33-6.67-5-10-5z"/>
                    </svg>
                </div>
                <div>
                    <div class="hero-name">{{ $user->name }}</div>
                    <div class="hero-meta">{{ $user->email }}{{ $user->phone ? ' • ' . $user->phone : '' }}</div>
                </div>
            </div>

            <div class="grid-2">
                {{-- EDIT DATA PROFIL --}}
                <div class="card">
                    <h3>Informasi Profil</h3>
                    <p class="sub">Ubah nama tampilan, email, nomor telepon, atau alamat.</p>

                    <form method="POST" action="{{ route('profile.update') }}" style="flex: 1; display: flex; flex-direction: column;">
                        @csrf
                        <div class="f-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="f-input" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="f-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" class="f-input" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="f-group">
                            <label for="phone">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="phone" name="phone" class="f-input" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="f-group">
                            <label for="address">Alamat</label>
                            <textarea id="address" name="address" class="f-input" rows="2" placeholder="Masukkan alamat lengkap">{{ old('address', $user->address) }}</textarea>
                        </div>
                        <div style="margin-top: auto; padding-top: 6px;">
                            <button type="submit" class="btn-save">Simpan Perubahan Profil</button>
                        </div>
                    </form>
                </div>

                {{-- UBAH KATA SANDI --}}
                <div class="card">
                    <h3>Keamanan & Kata Sandi</h3>
                    <p class="sub">Ganti kata sandi akun Anda secara berkala agar tetap aman.</p>

                    <form method="POST" action="{{ route('password.update') }}" style="flex: 1; display: flex; flex-direction: column;">
                        @csrf
                        <div class="f-group">
                            <label for="current_password">Kata Sandi Saat Ini</label>
                            <div class="pwd-wrap">
                                <input type="password" id="current_password" name="current_password" class="f-input" required>
                                @include('partials.pwd_toggle_btn', ['target' => 'current_password'])
                            </div>
                        </div>
                        <div class="f-group">
                            <label for="password">Kata Sandi Baru (Min. 6 Karakter)</label>
                            <div class="pwd-wrap">
                                <input type="password" id="password" name="password" class="f-input" required>
                                @include('partials.pwd_toggle_btn', ['target' => 'password'])
                            </div>
                        </div>
                        <div class="f-group">
                            <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <div class="pwd-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="f-input" required>
                                @include('partials.pwd_toggle_btn', ['target' => 'password_confirmation'])
                            </div>
                        </div>
                        <div style="margin-top: auto; padding-top: 6px;">
                            <button type="submit" class="btn-save">Perbarui Kata Sandi</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bottom-actions">
                <a href="{{ in_array($user->role, ['pelanggan', 'user']) ? route('pelanggan.dashboard') : route('dashboard') }}" class="btn-back-brown">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </main>
</div>
@endsection
