@extends('layouts.app')

@section('title', 'Ubah Kata Sandi — TahuFlow')

@push('styles')
<style>
    :root {
        --yellow: #c9a84c;
        --yellow-dark: #a8862e;
        --bg: #f4f6f9;
        --white: #ffffff;
        --border: #dde2ea;
        --text: #111827;
        --muted: #6b7280;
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
        border-bottom: 1px solid #f1f5f9;
    }

    .pwd-logo {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid rgba(201, 168, 76, 0.45);
    }

    .pwd-head h2 { font-size: 17px; font-weight: 800; color: var(--text); }
    .pwd-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .f-group { margin-bottom: 14px; }
    .f-group label { display: block; font-size: 12.5px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .f-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        outline: none;
    }
    .f-input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.14); }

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
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-back:hover { background: #f9fafb; }

    .btn-save {
        flex: 1;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        background: var(--yellow);
        color: #2a1c00;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-save:hover { background: var(--yellow-dark); color: #fff; }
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
            <input type="password" id="current_password" name="current_password" class="f-input" required>
        </div>
        <div class="f-group">
            <label for="password">Kata Sandi Baru (Min. 6 karakter)</label>
            <input type="password" id="password" name="password" class="f-input" required>
        </div>
        <div class="f-group">
            <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="f-input" required>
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
