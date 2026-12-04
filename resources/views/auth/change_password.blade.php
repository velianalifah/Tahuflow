@extends('layouts.app')

@section('title', 'Ubah Kata Sandi — TahuFlow')

@push('styles')
<style>
    :root {
        --yellow: #ebd282;
        --yellow-dark: #d4b65e;
        --bg: #faf7f2;
        --white: #ffffff;
        --border: #e8dfd3;
        --text: #2b1e16;
        --muted: #78675a;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .pwd-card {
        width: 100%;
        max-width: 440px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.05);
    }

    .pwd-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f3ece0;
    }

    .pwd-logo {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid rgba(235, 210, 130, 0.45);
    }

    .pwd-head h2 { font-size: 17px; font-weight: 800; color: var(--text); }
    .pwd-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .f-group { margin-bottom: 14px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #4a3728; margin-bottom: 6px; }
    .f-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        outline: none;
    }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(235, 210, 130, 0.14); }

    .btn-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-back {
        padding: 9px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--white);
        color: #4a3728;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-back:hover { background: #f8f4ec; }

    .btn-save {
        flex: 1;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        background: var(--yellow);
        color: #3b2718;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-save:hover { background: #d4b65e; color: #3b2718; }
</style>
@endpush

@section('content')
<div class="pwd-card">
    <div class="pwd-head">
        <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="pwd-logo">
        <div>
            <h2>Ubah Kata Sandi</h2>
            <p>{{ Auth::user()->name }} ({{ Auth::user()->email }})</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <div class="f-group">
            <label for="current_password">Kata Sandi Saat Ini</label>
            <div class="pwd-wrap">
                <input type="password" id="current_password" name="current_password" class="f-input" required>
                @include('partials.pwd_toggle_btn', ['target' => 'current_password'])
            </div>
        </div>
        <div class="f-group">
            <label for="password">Kata Sandi Baru (Min. 6 karakter)</label>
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

        <div class="btn-row">
            <a href="{{ in_array(Auth::user()->role, ['pelanggan', 'user']) ? route('pelanggan.dashboard') : route('dashboard') }}" class="btn-back">
                ← Kembali
            </a>
            <button type="submit" class="btn-save">Simpan Kata Sandi</button>
        </div>
    </form>
</div>
@endsection
