@extends('layouts.app')

@section('title', 'Masuk — TahuFlow')

@push('styles')
<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        display: flex;
        overflow: hidden;
    }

    /* ─────────────── KEYFRAMES ─────────────── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(22px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes floatLogo {
        0%, 100% { transform: translateY(0px) rotate(-2deg); }
        50%       { transform: translateY(-10px) rotate(2deg); }
    }
    @keyframes pulseGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(235,210,130,0); }
        50%       { box-shadow: 0 0 32px 8px rgba(235,210,130,0.18); }
    }
    @keyframes shimmer {
        0%   { background-position: -200% center; }
        100% { background-position: 200% center; }
    }
    @keyframes slideRight {
        from { opacity: 0; transform: translateX(-18px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.93); }
        to   { opacity: 1; transform: scale(1); }
    }

    /* ─────────────── PAGE ─────────────── */
    .page {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }

    /* ─────────────── LEFT PANEL ─────────────── */
    .left {
        width: 44%;
        background: #3b2718;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 48px 44px;
        position: relative;
        overflow: hidden;
        animation: fadeIn 0.6s ease forwards;
    }

    /* ambient warm orb */
    .left::before {
        content: '';
        position: absolute;
        width: 380px; height: 380px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(235,210,130,0.14) 0%, transparent 70%);
        bottom: -80px; right: -80px;
        pointer-events: none;
        animation: pulseGlow 5s ease-in-out infinite;
    }
    .left::after {
        content: '';
        position: absolute;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(235,210,130,0.07) 0%, transparent 70%);
        top: 60px; left: -60px;
        pointer-events: none;
    }

    /* Brand row */
    .l-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        position: relative; z-index: 2;
        animation: slideRight 0.7s cubic-bezier(.22,1,.36,1) 0.1s both;
    }

    .l-logo-img {
        width: 40px; height: 40px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid rgba(235,210,130,0.4);
        animation: floatLogo 4s ease-in-out 1s infinite;
    }

    .l-brand-name {
        font-size: 19px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.3px;
    }
    .l-brand-name span { color: #ebd282; }

    /* Body text */
    .l-body {
        position: relative; z-index: 2;
    }

    .l-tagline {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #ebd282;
        margin-bottom: 16px;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) 0.3s both;
    }

    .l-title {
        font-size: 30px;
        font-weight: 800;
        line-height: 1.28;
        letter-spacing: -0.6px;
        margin-bottom: 16px;
        /* shimmer text effect */
        background: linear-gradient(
            90deg,
            #ffffff 0%,
            #ebd282 40%,
            #ffffff 60%,
            #e8d8a0 80%,
            #ffffff 100%
        );
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation:
            fadeUp 0.7s cubic-bezier(.22,1,.36,1) 0.45s both,
            shimmer 4s linear 1.5s infinite;
    }

    .l-desc {
        font-size: 13px;
        color: rgba(255,255,255,0.45);
        line-height: 1.7;
        animation: fadeUp 0.7s cubic-bezier(.22,1,.36,1) 0.6s both;
    }

    .l-footer {
        font-size: 11.5px;
        color: rgba(255,255,255,0.22);
        position: relative; z-index: 2;
        animation: fadeIn 1s ease 0.9s both;
    }

    /* ─────────────── RIGHT PANEL ─────────────── */
    .right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 40px;
        background: #faf7f2;
        animation: fadeIn 0.5s ease 0.2s both;
    }

    .form-box {
        width: 100%;
        max-width: 370px;
        animation: scaleIn 0.55s cubic-bezier(.22,1,.36,1) 0.35s both;
    }

    .form-heading {
        margin-bottom: 28px;
    }

    .form-heading h2 {
        font-size: 23px;
        font-weight: 800;
        color: #2b1e16;
        letter-spacing: -0.5px;
        margin-bottom: 5px;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) 0.5s both;
    }

    .form-heading p {
        font-size: 13px;
        color: #9ca3af;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) 0.6s both;
    }

    /* Error */
    .err-box {
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 10px 14px;
        margin-bottom: 18px;
        font-size: 13px;
        color: #dc2626;
        font-weight: 500;
        animation: fadeUp 0.4s ease both;
    }

    /* Fields */
    .field {
        margin-bottom: 15px;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both;
    }
    .field:nth-child(1) { animation-delay: 0.65s; }
    .field:nth-child(2) { animation-delay: 0.75s; }

    .field label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #4a3728;
        margin-bottom: 6px;
    }

    .field input {
        width: 100%;
        padding: 10.5px 14px;
        font-size: 13.5px;
        font-family: inherit;
        color: #2b1e16;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .field input::placeholder { color: #c4c9d4; }

    .field input:focus {
        border-color: #ebd282;
        box-shadow: 0 0 0 3px rgba(235,210,130,0.13);
        background: #ffffff;
    }

    .field input:-webkit-autofill,
    .field input:-webkit-autofill:hover,
    .field input:-webkit-autofill:focus,
    .field input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
        -webkit-text-fill-color: #2b1e16 !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    /* Remember */
    .row-opts {
        display: flex;
        align-items: center;
        margin-bottom: 22px;
        margin-top: 2px;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) 0.82s both;
    }

    .check-label {
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        user-select: none;
        font-size: 13px;
        color: #78675a;
    }

    .check-label input[type="checkbox"] {
        width: 15px; height: 15px;
        accent-color: #ebd282;
        cursor: pointer;
    }

    /* Button */
    .btn-submit {
        width: 100%;
        padding: 11.5px;
        background: #ebd282;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: inherit;
        color: #3b2718;
        cursor: pointer;
        letter-spacing: 0.01em;
        position: relative;
        overflow: hidden;
        transition: background 0.18s, transform 0.12s, box-shadow 0.18s;
        animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) 0.9s both;
    }

    /* shimmer on button */
    .btn-submit::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(105deg, transparent 40%, rgba(255,255,255,0.22) 50%, transparent 60%);
        background-size: 200% 100%;
        background-position: -200% 0;
        transition: background-position 0s;
    }
    .btn-submit:hover::after {
        background-position: 200% 0;
        transition: background-position 0.5s ease;
    }
    .btn-submit:hover {
        background: #d4b65e;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(235,210,130,0.28);
    }
    .btn-submit:active { transform: translateY(0); box-shadow: none; }

    .form-foot {
        text-align: center;
        margin-top: 20px;
        font-size: 11.5px;
        color: #d1d5db;
        animation: fadeIn 1s ease 1.1s both;
    }

    /* ─────────────── RESPONSIVE ─────────────── */
    .mob-brand { display: none; }

    @media (max-width: 720px) {
        body { overflow-y: auto; }
        .page { flex-direction: column; min-height: 100vh; }
        .left { display: none; }
        .right {
            flex: 1;
            padding: 20px 16px 28px;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(180deg, #3b2718 0%, #3b2718 190px, #faf7f2 190px, #faf7f2 100%);
        }
        .mob-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 18px;
            width: 100%;
            max-width: 380px;
            animation: fadeUp 0.45s cubic-bezier(.22,1,.36,1) both;
        }
        .mob-brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid rgba(235,210,130,0.45);
            box-shadow: 0 4px 12px rgba(0,0,0,0.22);
        }
        .mob-brand-name {
            font-size: 18px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.3px;
        }
        .mob-brand-name span { color: #ebd282; }
        .mob-brand-sub {
            font-size: 11.5px;
            color: rgba(255,255,255,0.65);
            margin-top: 1px;
        }
        .form-box {
            max-width: 380px;
            background: #ffffff;
            border: 1px solid #e8dfd3;
            border-radius: 16px;
            padding: 24px 20px 20px;
            box-shadow: 0 14px 34px rgba(59, 39, 24, 0.10);
        }
        .form-heading h2 { font-size: 20px; }
        .form-foot { margin-top: 16px; color: #9ca3af; }
    }
</style>
@endpush

@section('content')
<div class="page">

    {{-- LEFT --}}
    <div class="left">
        <div class="l-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow Logo" class="l-logo-img">
            <div class="l-brand-name">Tahu<span>Flow</span></div>
        </div>

        <div class="l-body">
            <div class="l-tagline">Platform Manajemen Pabrik</div>
            <div class="l-title">Operasional Pabrik<br>Lebih Teratur</div>
            <div class="l-desc">
                Kelola produksi harian, stok bahan baku, transaksi
                penjualan, dan laporan keuangan — semuanya dalam
                satu dasbor terintegrasi.
            </div>
        </div>

        <div class="l-footer">
            &copy; {{ date('Y') }} TahuFlow — Solusi digital pabrik tahu.
        </div>
    </div>

    {{-- RIGHT --}}
    <div class="right">
        <div class="mob-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow Logo" class="mob-brand-logo">
            <div>
                <div class="mob-brand-name">Tahu<span>Flow</span></div>
                <div class="mob-brand-sub">Pabrik Tahu ADR</div>
            </div>
        </div>
        <div class="form-box">
            <div class="form-heading">
                <h2>Selamat Datang</h2>
                <p>Masukkan akun Anda untuk mengakses dasbor.</p>
            </div>

            @if ($errors->any())
                <div class="err-box">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required autofocus
                    >
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="pwd-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                        >
                        @include('partials.pwd_toggle_btn', ['target' => 'password'])
                    </div>
                </div>

                <div class="row-opts">
                    <label class="check-label">
                        <input type="checkbox" name="remember" checked>
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>

                @php
                    $waNumber = preg_replace('/\D+/', '', (string) config('tahuflow.factory_whatsapp', '6281916415213'));
                    $waText = rawurlencode('Halo Pabrik Tahu ADR, saya lupa kata sandi akun TahuFlow saya. Mohon bantuan untuk reset kata sandi.');
                @endphp
                <div style="text-align: center; margin-top: 14px; font-size: 12.5px; color: #78675a;">
                    Lupa kata sandi?
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener"
                       style="color: #7c4d2b; font-weight: 700; text-decoration: none; border-bottom: 1px solid #ebd282; padding-bottom: 1px;">
                        Klik di sini
                    </a>
                </div>
            </form>

            <div class="form-foot">&copy; {{ date('Y') }} TahuFlow. All rights reserved.</div>
        </div>
    </div>

</div>
@endsection
