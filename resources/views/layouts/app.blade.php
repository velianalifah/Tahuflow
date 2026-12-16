<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TahuFlow')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/tahu-logo.jpg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/tahu-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --yellow-main: #f59e0b;
            --yellow-light: #fef3c7;
            --yellow-dark: #d97706;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-subtle: #e2e8f0;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #16a34a;
        }

        .pwd-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .pwd-wrap input {
            padding-right: 42px !important;
        }

        .pwd-wrap input::-ms-reveal,
        .pwd-wrap input::-ms-clear {
            display: none;
        }

        .pwd-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #78675a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.15s, background 0.15s;
        }

        .pwd-toggle:hover {
            color: #3b2718;
            background: #fdf9ec;
        }
    </style>
    @stack('styles')
    <style>
        .mob-menu-btn {
            display: none;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid #e8dfd3;
            background: #fdfaf5;
            color: #3b2718;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background .15s, border-color .15s;
        }
        .mob-menu-btn:hover, .mob-menu-btn:active {
            background: #ebd282;
            border-color: #d4b65e;
        }
        .mob-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(43, 30, 22, 0.48);
            backdrop-filter: blur(2px);
            z-index: 800;
            opacity: 0;
            transition: opacity .24s ease;
        }
        .mob-backdrop.open {
            display: block;
            opacity: 1;
        }
        .mob-drawer-close {
            display: none;
            margin-left: auto;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.08);
            color: #ebd282;
            font-size: 18px;
            line-height: 1;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        @media (max-width: 860px) {
            .mob-menu-btn {
                display: inline-flex;
            }
            .mob-drawer-close {
                display: inline-flex;
            }
            .sidebar {
                display: flex !important;
                position: fixed !important;
                top: 0;
                bottom: 0;
                left: 0;
                width: 260px !important;
                min-width: 260px !important;
                max-width: 260px !important;
                z-index: 900 !important;
                transform: translateX(-105%);
                animation: none !important;
                transition: transform 0.28s cubic-bezier(.22, 1, .36, 1) !important;
                box-shadow: 10px 0 32px rgba(0,0,0,0.28);
            }
            .sidebar.mob-open {
                transform: translateX(0);
            }
            .topbar .profile-wrap {
                display: none !important;
            }
            .mob-sidebar-profile {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-top: auto;
                padding: 14px 14px 16px;
                border-top: 1px solid rgba(255,255,255,0.08);
                background: rgba(0,0,0,0.14);
                flex-shrink: 0;
            }
            .msp-left {
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
                flex: 1;
            }
            .msp-avatar {
                width: 34px;
                height: 34px;
                border-radius: 9px;
                background: #ebd282;
                color: #3b2718;
                font-size: 13px;
                font-weight: 800;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .msp-info {
                min-width: 0;
            }
            .msp-name {
                font-size: 12.5px;
                font-weight: 700;
                color: #ffffff;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .msp-role {
                font-size: 11px;
                color: rgba(235, 210, 130, 0.82);
                margin-top: 1px;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            .msp-actions {
                display: flex;
                align-items: center;
                gap: 6px;
                flex-shrink: 0;
            }
            .msp-btn {
                width: 32px;
                height: 32px;
                border-radius: 8px;
                border: 1px solid rgba(255,255,255,0.14);
                background: rgba(255,255,255,0.07);
                color: rgba(255,255,255,0.85);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                text-decoration: none;
                transition: background .15s, color .15s;
            }
            .msp-btn:hover {
                background: #ebd282;
                color: #3b2718;
                border-color: #ebd282;
            }
            .msp-btn.logout:hover {
                background: #dc2626;
                color: #ffffff;
                border-color: #dc2626;
            }
            .main {
                margin-left: 0 !important;
                width: 100%;
            }
            .topbar {
                padding: 8px 14px !important;
                min-height: 56px !important;
                height: auto !important;
                gap: 8px !important;
            }
            .tb-left {
                gap: 9px !important;
            }
            .tb-accent {
                height: 24px !important;
            }
            .tb-eyebrow {
                font-size: 9px !important;
            }
            .tb-left h2 {
                font-size: 14px !important;
            }
            .date-widget {
                display: none !important;
            }
            .content {
                padding: 14px 12px 24px !important;
            }
            .kpi-row, .stat-row {
                grid-template-columns: 1fr !important;
                gap: 10px !important;
            }
            .card-head, .chart-header {
                padding: 14px 14px !important;
            }
            .card-body {
                padding: 14px !important;
            }
            .modal-box {
                padding: 18px 16px !important;
                max-width: calc(100vw - 24px) !important;
            }
            .tbl-wrap {
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 520px) {
            .p-name {
                display: none !important;
            }
            .profile-btn {
                padding: 4px 8px 4px 4px !important;
            }
            .chart-metrics {
                width: 100%;
                justify-content: space-between;
                gap: 12px !important;
            }
            .cm-item {
                text-align: left !important;
            }
            .filter-form {
                width: 100%;
            }
            .filter-form .f-group {
                flex: 1 1 130px;
            }
            .filter-form .f-input {
                width: 100%;
            }
            .btn-filter {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    @yield('content')
    @auth
        <form id="mobLogoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
            @csrf
        </form>
    @endauth
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');
            if (eyeOpen && eyeClosed) {
                eyeOpen.style.display = show ? 'none' : 'block';
                eyeClosed.style.display = show ? 'block' : 'none';
            }
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.querySelector('.sidebar');
            const tbLeft = document.querySelector('.topbar .tb-left');
            if (!sidebar || !tbLeft) return;

            const backdrop = document.createElement('div');
            backdrop.className = 'mob-backdrop';
            document.body.appendChild(backdrop);

            const menuBtn = document.createElement('button');
            menuBtn.type = 'button';
            menuBtn.className = 'mob-menu-btn';
            menuBtn.setAttribute('aria-label', 'Buka Menu');
            menuBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>';
            tbLeft.insertBefore(menuBtn, tbLeft.firstChild);

            const sBrand = sidebar.querySelector('.s-brand');
            if (sBrand && !sBrand.querySelector('.mob-drawer-close')) {
                const closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.className = 'mob-drawer-close';
                closeBtn.setAttribute('aria-label', 'Tutup Menu');
                closeBtn.innerHTML = '&times;';
                sBrand.appendChild(closeBtn);
                closeBtn.addEventListener('click', closeDrawer);
            }

            function openDrawer() {
                sidebar.classList.add('mob-open');
                backdrop.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                sidebar.classList.remove('mob-open');
                backdrop.classList.remove('open');
                document.body.style.overflow = '';
            }

            menuBtn.addEventListener('click', openDrawer);
            backdrop.addEventListener('click', closeDrawer);
            sidebar.querySelectorAll('.s-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 860) closeDrawer();
                });
            });

            @auth
            if (!sidebar.querySelector('.mob-sidebar-profile')) {
                const userName = @json(Auth::user()->name);
                const userRole = @json(Auth::user()->role === 'admin' ? 'Admin' : 'Pelanggan');
                const initials = userName.trim().split(/\s+/).slice(0, 2).map(w => w[0] || '').join('').toUpperCase() || 'U';

                const profEl = document.createElement('div');
                profEl.className = 'mob-sidebar-profile';
                profEl.style.display = 'none';
                profEl.innerHTML = `
                    <div class="msp-left">
                        <div class="msp-avatar">${initials}</div>
                        <div class="msp-info">
                            <div class="msp-name"></div>
                            <div class="msp-role">★ ${userRole}</div>
                        </div>
                    </div>
                    <div class="msp-actions">
                        <a href="{{ route('profile.edit') }}" class="msp-btn" title="Edit Profil & Kata Sandi" aria-label="Edit Profil & Kata Sandi">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                            </svg>
                        </a>
                        <button type="button" class="msp-btn logout" title="Keluar" aria-label="Keluar" onclick="document.getElementById('mobLogoutForm').submit()">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                        </button>
                    </div>
                `;
                profEl.querySelector('.msp-name').innerText = userName;
                sidebar.appendChild(profEl);
            }
            @endauth
        });
    </script>
    @stack('scripts')
</body>
</html>