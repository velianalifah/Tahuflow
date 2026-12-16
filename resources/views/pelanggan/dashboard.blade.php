@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan — TahuFlow')
@section('page-eyebrow', 'Ringkasan Pelanggan')
@section('page-title', 'Dashboard Pelanggan')

@push('pelanggan-styles')
<style>
    .welcome-hero {
        background: linear-gradient(135deg, #3b2718 0%, #5c3d24 100%);
        border-radius: 14px;
        padding: 24px 28px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        animation: fadeUp 0.5s ease both;
        box-shadow: 0 8px 24px rgba(59, 39, 24, 0.12);
    }
    .welcome-hero h1 { font-size: 21px; font-weight: 800; margin-bottom: 6px; letter-spacing: -0.3px; }
    .welcome-hero h1 span { color: var(--yellow); }
    .welcome-hero p { font-size: 13px; color: rgba(255,255,255,0.78); max-width: 560px; line-height: 1.55; }
    .hero-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .btn-hero-gold {
        display: inline-flex; align-items: center; gap: 6px;
        background: var(--yellow); color: #3b2718; font-size: 13px; font-weight: 800;
        padding: 10px 16px; border-radius: 8px; text-decoration: none;
        transition: background .15s, transform .12s;
    }
    .btn-hero-gold:hover { background: var(--yellow-dark); color: #3b2718; transform: translateY(-1px); }
    .btn-hero-outline {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,0.1); color: #ffffff; font-size: 13px; font-weight: 600;
        padding: 10px 16px; border-radius: 8px; text-decoration: none;
        border: 1px solid rgba(235, 210, 130, 0.35);
        transition: background .15s, border-color .15s;
    }
    .btn-hero-outline:hover { background: rgba(255,255,255,0.18); border-color: var(--yellow); color: #ffffff; }

    .stat-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .stat-item { min-width: 0; opacity: 0; animation: fadeUp 0.55s cubic-bezier(.22,1,.36,1) both; }
    .stat-item:nth-child(1) { animation-delay: 0.08s; }
    .stat-item:nth-child(2) { animation-delay: 0.16s; }
    .stat-item:nth-child(3) { animation-delay: 0.24s; }
    .stat-item:nth-child(4) { animation-delay: 0.32s; }
    .stat {
        height: 100%;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        min-width: 0;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
        transition: transform 0.24s cubic-bezier(.22, 1, .36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
    }
    .stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(59, 39, 24, 0.11);
        border-color: var(--yellow);
    }
    .stat-accent { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
    .stat-accent.brown  { background: #8d6342; }
    .stat-accent.yellow { background: var(--yellow); }
    .stat-accent.amber  { background: #d97706; }
    .stat-accent.blue   { background: #2563eb; }
    .stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px; }
    .stat-val { font-size: 26px; font-weight: 800; color: var(--text); line-height: 1.15; }
    .stat-val .unit { font-size: 13px; font-weight: 500; color: var(--muted); }
    .stat-sub { font-size: 11.5px; color: var(--muted); margin-top: 8px; }

    /* CUSTOMER INFO GRID */
    .info-grid {
        display: grid;
        grid-template-columns: 1.15fr 1fr;
        gap: 18px;
        align-items: stretch;
    }
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        animation: fadeUp 0.6s ease both;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
    }
    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        background: #fdfaf5;
    }
    .card-head h3 { font-size: 14.5px; font-weight: 800; color: #3b2718; }
    .section-link { font-size: 12.5px; color: #9e7b24; font-weight: 700; text-decoration: none; }
    .section-link:hover { text-decoration: underline; }
    .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 16px; }

    .profile-summary-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1e9dc;
    }
    .cust-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #3b2718;
        color: var(--yellow);
        font-size: 18px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 2px solid var(--yellow);
    }
    .cust-name { font-size: 16px; font-weight: 800; color: #3b2718; }
    .cust-role-row { display: flex; align-items: center; gap: 8px; margin-top: 4px; flex-wrap: wrap; }
    .badge-active {
        display: inline-block; padding: 2px 8px; border-radius: 999px;
        font-size: 11px; font-weight: 700;
        background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;
    }

    .info-rows { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .info-field .lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 3px; }
    .info-field .val { font-size: 13px; font-weight: 600; color: var(--text); line-height: 1.45; word-break: break-word; }
    .info-field.full { grid-column: 1 / -1; }

    .summary-metrics {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .metric-box {
        background: #faf7f2;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 13px 15px;
    }
    .metric-box.wide { grid-column: 1 / -1; background: var(--yellow-bg); border-color: #ebd282; }
    .metric-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 4px; }
    .metric-val { font-size: 18px; font-weight: 800; color: #3b2718; }

    .latest-box {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 14px 16px;
        background: #ffffff;
    }
    .latest-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 8px; }
    .latest-inv { font-size: 14px; font-weight: 800; color: #3b2718; }
    .latest-meta { font-size: 12.5px; color: var(--muted); line-height: 1.5; margin-bottom: 10px; }

    .card-actions { display: flex; gap: 10px; flex-wrap: wrap; padding-top: 4px; }
    .btn-card-gold {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 8px 14px; border-radius: 8px; background: var(--yellow); color: #3b2718;
        font-size: 12.5px; font-weight: 700; text-decoration: none;
    }
    .btn-card-gold:hover { background: var(--yellow-dark); color: #3b2718; }

    @media (max-width: 1100px) {
        .stat-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .info-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .welcome-hero { padding: 20px 18px; }
        .stat-row, .info-rows, .summary-metrics { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('pelanggan-content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="welcome-hero">
        <div>
            <h1>Halo, <span>{{ $user->name }}</span>!</h1>
            <p>Selamat datang di portal pelanggan Pabrik Tahu ADR. Berikut ringkasan akun serta status pesanan Anda.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('pelanggan.orderForm') }}" class="btn-hero-gold">+ Buat Pesanan Baru</a>
            <a href="{{ route('pelanggan.catalog') }}" class="btn-hero-outline">Katalog Produk</a>
            <a href="{{ route('pelanggan.orders') }}" class="btn-hero-outline">Riwayat Pesanan</a>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat-item">
            <div class="stat">
                <div class="stat-accent brown"></div>
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-val">{{ $totalOrdersCount }} <span class="unit">pesanan</span></div>
                <div class="stat-sub">{{ $completedOrdersCount }} pesanan selesai</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat">
                <div class="stat-accent yellow"></div>
                <div class="stat-label">Menunggu Konfirmasi</div>
                <div class="stat-val">{{ $waitingConfirmationCount }} <span class="unit">pesanan</span></div>
                <div class="stat-sub">Menunggu konfirmasi Admin</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat">
                <div class="stat-accent amber"></div>
                <div class="stat-label">Menunggu Pembayaran</div>
                <div class="stat-val">{{ $waitingPaymentCount }} <span class="unit">pesanan</span></div>
                <div class="stat-sub">Tagihan belum lunas</div>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat">
                <div class="stat-accent blue"></div>
                <div class="stat-label">Diproses / Dikirim</div>
                <div class="stat-val">{{ $processingOrShippingCount }} <span class="unit">pesanan</span></div>
                <div class="stat-sub">Sedang dikemas atau dikirim</div>
            </div>
        </div>
    </div>

    <div class="info-grid">
        {{-- INFORMASI AKUN PELANGGAN --}}
        <div class="card">
            <div class="card-head">
                <h3>Informasi Akun Pelanggan</h3>
                <a href="{{ route('profile.edit') }}" class="section-link">Edit Profil →</a>
            </div>
            <div class="card-body">
                <div>
                    <div class="profile-summary-head">
                        <div class="cust-avatar">
                            {{ strtoupper(substr(trim($user->name), 0, 1) ?: 'P') }}
                        </div>
                        <div>
                            <div class="cust-name">{{ $user->name }}</div>
                            <div class="cust-role-row">
                                <span class="badge-active">{{ $user->is_active ? 'Akun Aktif' : 'Nonaktif' }}</span>
                                <span style="font-size: 12px; color: var(--muted);">Pelanggan Pabrik Tahu ADR</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-rows" style="margin-top: 16px;">
                        <div class="info-field">
                            <div class="lbl">Email Terdaftar</div>
                            <div class="val">{{ $user->email }}</div>
                        </div>
                        <div class="info-field">
                            <div class="lbl">Nomor Telepon / WhatsApp</div>
                            <div class="val">{{ $user->phone ?: 'Belum diisi' }}</div>
                        </div>
                        <div class="info-field full">
                            <div class="lbl">Alamat Utama</div>
                            <div class="val">{{ $user->address ?: 'Belum diisi — silakan lengkapi di halaman Profil.' }}</div>
                        </div>
                        <div class="info-field">
                            <div class="lbl">Terdaftar Sejak</div>
                            <div class="val">{{ $user->created_at ? $user->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y') : '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="card-actions">
                    <a href="{{ route('profile.edit') }}" class="btn-card-gold">Kelola Profil &amp; Kata Sandi</a>
                </div>
            </div>
        </div>

        {{-- RINGKASAN AKTIVITAS BELANJA PELANGGAN --}}
        <div class="card">
            <div class="card-head">
                <h3>Ringkasan Aktivitas Pesanan</h3>
                <a href="{{ route('pelanggan.orders') }}" class="section-link">Lihat Riwayat →</a>
            </div>
            <div class="card-body">
                <div class="summary-metrics">
                    <div class="metric-box wide">
                        <div class="metric-lbl">Total Transaksi Lunas</div>
                        <div class="metric-val" style="color: #9e7b24;">Rp {{ number_format($totalSpent, 0, ',', '.') }}</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-lbl">Pesanan Selesai</div>
                        <div class="metric-val">{{ $completedOrdersCount }}</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-lbl">Dibatalkan / Ditolak</div>
                        <div class="metric-val">{{ $cancelledOrRejectedCount }}</div>
                    </div>
                </div>

                @if($latestOrder)
                    <div class="latest-box">
                        <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 6px;">
                            Status Pesanan Terakhir Anda
                        </div>
                        <div class="latest-top">
                            <span class="latest-inv">{{ $latestOrder->invoice_no }}</span>
                            <span class="badge-status {{ $latestOrder->customer_shipping_badge_class }}">
                                {{ $latestOrder->customer_shipping_label }}
                            </span>
                        </div>
                        <div class="latest-meta">
                            {{ \Carbon\Carbon::parse($latestOrder->date)->translatedFormat('d F Y') }} •
                            {{ $latestOrder->pickup_label }} •
                            <strong>Rp {{ number_format($latestOrder->total, 0, ',', '.') }}</strong>
                            ({{ $latestOrder->payment_label }})
                        </div>
                        <a href="{{ route('pelanggan.orderDetail', $latestOrder->id) }}" class="btn-card-gold">
                            Lihat Detail Pesanan
                        </a>
                    </div>
                @else
                    <div class="latest-box" style="color: var(--muted); font-size: 13px;">
                        Anda belum pernah melakukan pemesanan. Silakan pilih produk tahu segar melalui menu <strong>Katalog Produk</strong> atau tombol di bawah.
                    </div>
                @endif

                <div class="card-actions">
                    <a href="{{ route('pelanggan.catalog') }}" class="btn-back">Buka Katalog Produk</a>
                    <a href="{{ route('pelanggan.orders') }}" class="btn-back">Buka Riwayat Pesanan</a>
                </div>
            </div>
        </div>
    </div>
@endsection
