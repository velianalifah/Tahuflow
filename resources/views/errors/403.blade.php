@extends('layouts.app')

@section('title', 'Akses Ditolak (403) — TahuFlow')

@push('styles')
<style>
    body {
        background: #faf7f2;
        color: #2b1e16;
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .err-card {
        max-width: 460px;
        width: 100%;
        background: #ffffff;
        border: 1px solid #e8dfd3;
        border-radius: 14px;
        padding: 32px 28px;
        text-align: center;
        box-shadow: 0 12px 30px rgba(59, 39, 24, 0.08);
    }
    .err-code {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        background: #fdf9ec;
        border: 1px solid #ebd282;
        color: #6b4f1d;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 14px;
    }
    .err-card h1 { font-size: 20px; font-weight: 800; color: #3b2718; margin-bottom: 8px; }
    .err-card p { font-size: 13.5px; color: #78675a; line-height: 1.6; margin-bottom: 22px; }
    .btn-row { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    .btn-home {
        padding: 9px 16px;
        background: #ebd282;
        color: #3b2718;
        font-size: 13px;
        font-weight: 700;
        border-radius: 8px;
        text-decoration: none;
    }
    .btn-home:hover { background: #d4b65e; }
    .btn-logout {
        padding: 9px 16px;
        background: #ffffff;
        color: #b91c1c;
        border: 1px solid #fca5a5;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
    }
    .btn-logout:hover { background: #fef2f2; }
</style>
@endpush

@section('content')
<div class="err-card">
    <div class="err-code">403 — Akses Terbatas</div>
    <h1>Anda Tidak Memiliki Akses ke Halaman Ini</h1>
    <p>
        @auth
            Anda sedang login sebagai <strong>{{ Auth::user()->name }}</strong>
            ({{ in_array(Auth::user()->role, ['pelanggan', 'user']) ? 'Pelanggan' : 'Admin' }}).
            Halaman yang Anda buka hanya diperuntukkan bagi peran pengguna lain.
        @else
            Silakan login terlebih dahulu menggunakan akun yang sesuai.
        @endauth
    </p>
    <div class="btn-row">
        @auth
            <a href="{{ in_array(Auth::user()->role, ['pelanggan', 'user']) ? route('pelanggan.dashboard') : route('dashboard') }}" class="btn-home">
                Kembali ke Beranda Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Keluar & Ganti Akun</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-home">Login</a>
        @endauth
    </div>
</div>
@endsection
