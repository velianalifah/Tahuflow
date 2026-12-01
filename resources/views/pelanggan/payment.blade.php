@extends('layouts.app')

@section('title', 'Pembayaran Transfer Bank — TahuFlow')

@push('styles')
<style>
    :root {
        --sw: 240px;
        --yellow: #c9a84c;
        --yellow-bg: #fdf8ed;
        --yellow-dark: #a8862e;
        --bg: #f4f6f9;
        --white: #ffffff;
        --border: #dde2ea;
        --text: #111827;
        --muted: #6b7280;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--bg); color: var(--text); font-family: 'Inter', system-ui, sans-serif; min-height: 100vh; }

    .wrap { display: flex; min-height: 100vh; }
    .sidebar { width: var(--sw); min-width: var(--sw); background: #1a2232; display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; z-index: 50; }
    .s-brand { display: flex; align-items: center; gap: 11px; padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .s-logo { width: 36px; height: 36px; border-radius: 9px; object-fit: cover; border: 2px solid rgba(201,168,76,0.4); }
    .s-brand h1 { font-size: 15.5px; font-weight: 800; color: #fff; }
    .s-brand h1 span { color: var(--yellow); }
    .s-nav { padding: 10px 12px 24px; flex: 1; }
    .s-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.09em; color: rgba(255,255,255,0.28); padding: 16px 10px 6px; }
    .s-link { display: flex; align-items: center; padding: 9px 12px; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 13px; font-weight: 500; margin-bottom: 3px; }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #2a1c00; font-weight: 700; }

    .main { margin-left: var(--sw); flex: 1; display: flex; flex-direction: column; }
    .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; }
    .tb-left h2 { font-size: 15px; font-weight: 700; }
    .btn-back { padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: 7px; border: 1px solid var(--border); background: var(--white); text-decoration: none; color: var(--text); }

    .content { padding: 24px; max-width: 780px; width: 100%; margin: 0 auto; }
    .pg-card { background: var(--white); border: 1px solid var(--border); border-radius: 14px; padding: 26px; box-shadow: 0 8px 24px rgba(0,0,0,0.04); }
    .va-box { background: #1a2232; color: #fff; border-radius: 12px; padding: 20px 22px; margin: 18px 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; }
    .va-num { font-family: monospace; font-size: 22px; font-weight: 800; letter-spacing: 1px; color: var(--yellow); margin-top: 4px; }
    .btn-pay { padding: 11px 18px; border-radius: 8px; border: none; font-size: 13.5px; font-weight: 700; cursor: pointer; }
    .btn-pay.success { background: #16a34a; color: #fff; }
    .btn-pay.success:hover { background: #15803d; }
    .btn-pay.fail { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
    .btn-pay.fail:hover { background: #fecaca; }

    @media (max-width: 860px) { .sidebar { display: none; } .main { margin-left: 0; } }
</style>
@endpush

@section('content')
<div class="wrap">
    <aside class="sidebar">
        <div class="s-brand">
            <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="s-logo">
            <h1>Tahu<span>Flow</span></h1>
        </div>
        <nav class="s-nav">
            <div class="s-label">Menu Pelanggan</div>
            <a href="{{ route('pelanggan.dashboard') }}" class="s-link">Katalog & Beranda</a>
            <a href="{{ route('pelanggan.orderForm') }}" class="s-link">Pesan Tahu Daring</a>
            <a href="{{ route('pelanggan.orders') }}" class="s-link active">Pesanan & Pengiriman</a>
            <div class="s-label">Akun</div>
            <a href="{{ route('password.change') }}" class="s-link">Ubah Kata Sandi</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <h2>Payment Gateway — Transfer Bank (Sandbox)</h2>
            </div>
            <div>
                <a href="{{ route('pelanggan.orders') }}" class="btn-back">Lihat Daftar Pesanan</a>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="pg-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                    <div>
                        <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted);">Invoice Pesanan</span>
                        <h3 style="font-size: 20px; font-weight: 800; margin-top: 2px;">{{ $sale->invoice_no }}</h3>
                        <p style="font-size: 12.5px; color: var(--muted); margin-top: 2px;">
                            Ref Gateway: <span style="font-family: monospace;">{{ $sale->payment_gateway_ref ?? '-' }}</span>
                        </p>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted);">Total Tagihan</span>
                        <div style="font-size: 24px; font-weight: 800; color: #a8862e;">Rp {{ number_format($sale->total, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="va-box">
                    <div>
                        <div style="font-size: 11.5px; color: rgba(255,255,255,0.65);">
                            Metode: {{ $banks[$sale->bank_code] ?? ($sale->bank_code . ' Virtual Account') }}
                        </div>
                        <div class="va-num">{{ $sale->va_number }}</div>
                        <div style="font-size: 11px; color: rgba(255,255,255,0.55); margin-top: 4px;">
                            Mode Sandbox Payment Gateway — callback divalidasi dengan HMAC-SHA256 signature.
                        </div>
                    </div>
                    <div>
                        @if($sale->payment_status === 'paid')
                            <span style="background: #dcfce7; color: #15803d; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 12.5px;">
                                ✓ LUNAS
                            </span>
                        @else
                            <span style="background: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 12.5px;">
                                ⏳ MENUNGGU TRANSFER
                            </span>
                        @endif
                    </div>
                </div>

                <h4 style="font-size: 13px; font-weight: 700; margin-bottom: 10px;">Rincian Produk Dipesan</h4>
                <div style="border: 1px solid var(--border); border-radius: 8px; padding: 12px 14px; margin-bottom: 18px; font-size: 13px;">
                    @foreach($sale->items as $it)
                        <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                            <span>{{ $it->product ? $it->product->name : 'Tahu' }} × {{ number_format($it->qty, 0) }}</span>
                            <strong>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>

                @if($sale->payment_status !== 'paid')
                    <div style="background: var(--yellow-bg); border: 1px solid rgba(201,168,76,0.4); border-radius: 10px; padding: 16px;">
                        <strong style="font-size: 13px; display: block; margin-bottom: 6px;">Simulasi Pembayaran Transfer Bank (Mode Sandbox)</strong>
                        <p style="font-size: 12px; color: #4b5563; margin-bottom: 14px;">
                            Klik tombol di bawah untuk mensimulasikan callback webhook Payment Gateway Transfer Bank tanpa dana sungguhan.
                        </p>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <form method="POST" action="{{ route('pelanggan.simulatePayment', $sale->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="settlement">
                                <button type="submit" class="btn-pay success">✓ Simulasikan Transfer Berhasil (Lunas)</button>
                            </form>
                            <form method="POST" action="{{ route('pelanggan.simulatePayment', $sale->id) }}">
                                @csrf
                                <input type="hidden" name="action" value="failed">
                                <button type="submit" class="btn-pay fail">Simulasikan Gagal</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="{{ route('pelanggan.invoicePdf', $sale->id) }}" class="btn-pay success" style="text-decoration: none;">⬇ Unduh Invoice PDF</a>
                        <a href="{{ route('pelanggan.orders') }}" class="btn-back" style="padding: 11px 16px;">Pantau Status Pengiriman →</a>
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
