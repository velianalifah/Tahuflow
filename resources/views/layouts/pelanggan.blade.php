@extends('layouts.app')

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
        background: var(--bg);
        color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideInDown { from { transform: translateY(-56px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floatLogo { 0%, 100% { transform: translateY(0px) rotate(-2deg); } 50% { transform: translateY(-7px) rotate(2deg); } }

    .wrap { display: flex; min-height: 100vh; }

    /* SIDEBAR PELANGGAN */
    .sidebar {
        width: var(--sw); min-width: var(--sw); max-width: var(--sw);
        background: #3b2718;
        display: flex; flex-direction: column;
        position: fixed; top: 0; bottom: 0; left: 0;
        z-index: 50; overflow-y: auto; overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22,1,.36,1) both;
    }
    .sidebar::-webkit-scrollbar { width: 0; }
    .s-brand {
        display: flex; align-items: center; gap: 11px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
        flex-shrink: 0;
    }
    .s-logo {
        width: 36px; height: 36px; border-radius: 9px; object-fit: cover;
        border: 2px solid rgba(235,210,130,0.4); flex-shrink: 0;
        animation: floatLogo 3.2s ease-in-out infinite;
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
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
        text-decoration: none; font-size: 13px; font-weight: 500;
        margin-bottom: 2px; transition: background .15s, color .15s;
        white-space: nowrap; overflow: hidden;
    }
    .s-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .s-link.active { background: var(--yellow); color: #3b2718; font-weight: 700; }
    .s-link-logout { color: rgba(254, 202, 202, 0.85); }
    .s-link-logout:hover { background: rgba(220, 38, 38, 0.22); color: #ffffff; }
    .s-badge {
        font-size: 11px; font-weight: 700; padding: 1px 7px; border-radius: 20px;
        background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.65); flex-shrink: 0;
    }
    .s-link.active .s-badge { background: rgba(0,0,0,0.12); color: #3b2718; }

    /* MAIN */
    .main { margin-left: var(--sw); flex: 1; min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }

    .topbar {
        background: var(--white); border-bottom: 1px solid var(--border);
        padding: 10px 24px; min-height: 64px;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        position: sticky; top: 0; z-index: 40; min-width: 0;
        animation: slideInDown 0.4s cubic-bezier(.22,1,.36,1) both;
    }
    .tb-left { min-width: 0; flex-shrink: 1; display: flex; align-items: center; gap: 12px; }
    .tb-accent { width: 4px; height: 32px; border-radius: 4px; background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%); flex-shrink: 0; }
    .tb-title-group { min-width: 0; }
    .tb-eyebrow { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #9e7b24; margin-bottom: 1px; }
    .tb-left h2 { font-size: 16.5px; font-weight: 800; color: #3b2718; letter-spacing: -0.3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .tb-right { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }

    .date-widget { display: flex; align-items: center; gap: 9px; padding-right: 14px; border-right: 1px solid var(--border); white-space: nowrap; }
    .date-cal { width: 32px; height: 32px; border-radius: 7px; background: #3b2718; color: #ebd282; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; letter-spacing: -0.5px; flex-shrink: 0; }
    .date-text { line-height: 1.2; }
    .date-day { font-size: 11px; font-weight: 700; color: #9e7b24; text-transform: uppercase; letter-spacing: 0.04em; }
    .date-full { font-size: 12.5px; font-weight: 600; color: #3b2718; }

    .btn-primary-pelanggan {
        display: inline-flex; align-items: center; gap: 5px;
        background: var(--yellow); color: #3b2718; font-size: 12.5px; font-weight: 700;
        padding: 7px 14px; border-radius: 7px; border: none; cursor: pointer;
        text-decoration: none; white-space: nowrap; transition: background .15s, transform .1s;
    }
    .btn-primary-pelanggan:hover { background: var(--yellow-dark); color: #3b2718; transform: translateY(-1px); }

    .btn-back {
        padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: 7px;
        border: 1px solid var(--border); background: var(--white); text-decoration: none;
        color: var(--text); cursor: pointer; white-space: nowrap; display: inline-flex; align-items: center; gap: 4px;
    }
    .btn-back:hover { background: #f8f4ec; }

    /* PROFILE DROPDOWN */
    .profile-wrap { position: relative; flex-shrink: 0; }
    .profile-btn {
        display: flex; align-items: center; gap: 7px; background: none;
        border: 1px solid var(--border); border-radius: 8px; padding: 5px 10px 5px 5px;
        cursor: pointer; transition: border-color .15s, background .15s; white-space: nowrap;
    }
    .profile-btn:hover { border-color: var(--yellow); background: var(--yellow-bg); }
    .p-avatar {
        width: 28px; height: 28px; background: var(--yellow); border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #3b2718; flex-shrink: 0;
    }
    .p-name { font-size: 12.5px; font-weight: 600; color: var(--text); }
    .p-chevron { font-size: 10px; color: var(--muted); }
    .p-dropdown {
        position: absolute; top: calc(100% + 6px); right: 0; width: 210px;
        background: var(--white); border: 1px solid var(--border); border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.09); padding: 6px; opacity: 0; visibility: hidden;
        transform: translateY(-5px); transition: all .18s ease; z-index: 100;
    }
    .profile-wrap.open .p-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .p-info { padding: 10px; border-bottom: 1px solid #f3ece0; margin-bottom: 4px; }
    .p-info-name { font-size: 13px; font-weight: 700; }
    .p-info-email { font-size: 11.5px; color: var(--muted); margin-top: 1px; word-break: break-word; }
    .p-role {
        display: inline-block; margin-top: 5px; font-size: 10px; font-weight: 700;
        padding: 2px 6px; border-radius: 4px; background: #fcf3d6; color: #6b4f1d; text-transform: uppercase;
    }
    .p-item {
        display: flex; align-items: center; width: 100%; padding: 7px 10px;
        font-size: 12.5px; font-weight: 500; color: #4a3728; border-radius: 6px;
        background: none; border: none; cursor: pointer; text-align: left; text-decoration: none;
        transition: background .12s;
    }
    .p-item:hover { background: #f8f4ec; }
    .p-item.logout { color: #dc2626; }
    .p-item.logout:hover { background: #fff5f5; }

    .badge-status { display: inline-block; padding: 3px 9px; border-radius: 5px; font-size: 11.5px; font-weight: 700; }
    .badge-status.waiting, .badge-status.unpaid { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .badge-status.confirmed, .badge-status.packing, .badge-status.shipping { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-status.delivered, .badge-status.paid { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-status.rejected, .badge-status.cancelled, .badge-status.failed, .badge-status.expired { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

    .content { padding: 20px 24px 32px; flex: 1; min-width: 0; }
</style>
@stack('pelanggan-styles')
@endpush

@section('content')
<div class="wrap">
    @include('partials.pelanggan_sidebar')

    <main class="main">
        <header class="topbar">
            <div class="tb-left">
                <div class="tb-accent"></div>
                <div class="tb-title-group">
                    <div class="tb-eyebrow">@yield('page-eyebrow', 'Portal Pelanggan')</div>
                    <h2>@yield('page-title', 'Dashboard Pelanggan')</h2>
                </div>
            </div>
            <div class="tb-right">
                @yield('topbar-actions')
                @php
                    $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
                @endphp
                <div class="date-widget">
                    <div class="date-cal" id="pelangganClockDay">{{ $nowWib->format('d') }}</div>
                    <div class="date-text">
                        <div class="date-day" id="pelangganClockWeekday">{{ $nowWib->locale('id')->isoFormat('dddd') }}</div>
                        <div class="date-full">
                            <span id="pelangganClockDate">{{ $nowWib->locale('id')->isoFormat('MMMM YYYY') }}</span>
                            • <span id="pelangganLiveTime">{{ $nowWib->format('H:i:s') }}</span> WIB
                        </div>
                    </div>
                </div>
                @include('partials.profile_dropdown')
            </div>
        </header>

        <div class="content">
            @yield('pelanggan-content')
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrap = document.getElementById('profileWrap');
    const btn  = document.getElementById('profileBtn');
    if (wrap && btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            wrap.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) wrap.classList.remove('open');
        });
    }
});
</script>
@stack('pelanggan-scripts')
@endpush
