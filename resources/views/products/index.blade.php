@extends('layouts.app')

@section('title', 'Kelola Stok — TahuFlow')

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

    *,
    *::before,
    *::after {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    html {
        font-size: 14px;
    }

    body {
        background: var(--bg);
        color: var(--text);
        font-family: 'Inter', system-ui, sans-serif;
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
    }

    @keyframes slideInLeft {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideInDown {
        from {
            transform: translateY(-56px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes floatLogo {

        0%,
        100% {
            transform: translateY(0px) rotate(-2deg);
        }

        50% {
            transform: translateY(-7px) rotate(2deg);
        }
    }

    .wrap {
        display: flex;
        min-height: 100vh;
    }

    /* SIDEBAR */
    .sidebar {
        width: var(--sw);
        min-width: var(--sw);
        max-width: var(--sw);
        background: #3b2718;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 50;
        overflow-y: auto;
        overflow-x: hidden;
        animation: slideInLeft 0.45s cubic-bezier(.22, 1, .36, 1) both;
    }

    .sidebar::-webkit-scrollbar {
        width: 0;
    }

    .s-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        flex-shrink: 0;
    }

    .s-logo {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        object-fit: cover;
        border: 2px solid rgba(235, 210, 130, 0.4);
        flex-shrink: 0;
        animation: floatLogo 3.2s ease-in-out infinite;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
    }

    .s-brand h1 {
        font-size: 15.5px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.3px;
        white-space: nowrap;
    }

    .s-brand h1 span {
        color: var(--yellow);
    }

    .s-nav {
        padding: 10px 12px 24px;
        flex: 1;
    }

    .s-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: rgba(255, 255, 255, 0.28);
        padding: 16px 10px 6px;
        white-space: nowrap;
    }

    .s-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8.5px 12px;
        border-radius: 8px;
        color: rgba(255, 255, 255, 0.68);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 2px;
        transition: background .15s, color .15s;
        white-space: nowrap;
        overflow: hidden;
    }

    .s-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }

    .s-link.active {
        background: var(--yellow);
        color: #3b2718;
        font-weight: 700;
    }

    .s-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.65);
        flex-shrink: 0;
    }

    .s-link.active .s-badge {
        background: rgba(0, 0, 0, 0.12);
        color: #3b2718;
    }

    .s-badge.red {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* MAIN */
    .main {
        margin-left: var(--sw);
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .topbar {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 10px 24px;
        min-height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        position: sticky;
        top: 0;
        z-index: 40;
        min-width: 0;
        animation: slideInDown 0.4s cubic-bezier(.22, 1, .36, 1) both;
    }

    .tb-left {
        min-width: 0;
        flex-shrink: 1;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tb-accent {
        width: 4px;
        height: 32px;
        border-radius: 4px;
        background: linear-gradient(180deg, #ebd282 0%, #8d6342 100%);
        flex-shrink: 0;
    }

    .tb-title-group {
        min-width: 0;
    }

    .tb-eyebrow {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #9e7b24;
        margin-bottom: 1px;
    }

    .tb-left h2 {
        font-size: 16.5px;
        font-weight: 800;
        color: #3b2718;
        letter-spacing: -0.3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .tb-right {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
    }

    .date-widget {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-right: 14px;
        border-right: 1px solid var(--border);
        white-space: nowrap;
    }

    .date-cal {
        width: 32px;
        height: 32px;
        border-radius: 7px;
        background: #3b2718;
        color: #ebd282;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: -0.5px;
        flex-shrink: 0;
    }

    .date-text {
        line-height: 1.2;
    }

    .date-day {
        font-size: 11px;
        font-weight: 700;
        color: #9e7b24;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .date-full {
        font-size: 12.5px;
        font-weight: 600;
        color: #3b2718;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--yellow);
        color: #3b2718;
        font-size: 12.5px;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(59, 39, 24, 0.08);
        transition: background .15s, transform .12s, box-shadow .15s;
    }

    .btn-primary:hover {
        background: #d4b65e;
        color: #3b2718;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 39, 24, 0.14);
    }

    /* PROFILE DROPDOWN */
    .profile-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .profile-btn {
        display: flex;
        align-items: center;
        gap: 7px;
        background: none;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 5px 10px 5px 5px;
        cursor: pointer;
    }

    .p-avatar {
        width: 28px;
        height: 28px;
        background: var(--yellow);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: #3b2718;
    }

    .p-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text);
    }

    .p-chevron {
        font-size: 10px;
        color: var(--muted);
    }

    .p-dropdown {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        width: 210px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.09);
        padding: 6px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-5px);
        transition: all .18s ease;
        z-index: 100;
    }

    .profile-wrap.open .p-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .p-info {
        padding: 10px;
        border-bottom: 1px solid #f3ece0;
        margin-bottom: 4px;
    }

    .p-info-name {
        font-size: 13px;
        font-weight: 700;
    }

    .p-info-email {
        font-size: 11.5px;
        color: var(--muted);
        margin-top: 1px;
    }

    .p-role {
        display: inline-block;
        margin-top: 5px;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        background: #fcf3d6;
        color: #6b4f1d;
        text-transform: uppercase;
    }

    .p-item {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 7px 10px;
        font-size: 12.5px;
        font-weight: 500;
        color: #4a3728;
        border-radius: 6px;
        background: none;
        border: none;
        cursor: pointer;
        text-align: left;
        text-decoration: none;
    }

    .p-item:hover {
        background: #f8f4ec;
    }

    .p-item.logout {
        color: #dc2626;
    }

    .p-item.logout:hover {
        background: #fff5f5;
    }

    /* CONTENT */
    .content {
        padding: 20px 24px 32px;
        flex: 1;
        min-width: 0;
    }

    .stat-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .stat-item {
        min-width: 0;
        opacity: 0;
        animation: fadeUp 0.55s cubic-bezier(.22, 1, .36, 1) both;
    }

    .stat-item:nth-child(1) {
        animation-delay: 0.15s;
    }

    .stat-item:nth-child(2) {
        animation-delay: 0.25s;
    }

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
        cursor: default;
    }

    .stat:hover {
        transform: translateY(-6px) scale(1.015);
        box-shadow: 0 16px 32px rgba(59, 39, 24, 0.13);
        border-color: var(--yellow);
    }

    .stat-accent {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        border-radius: 11px 0 0 11px;
    }

    .stat-accent.yellow {
        background: var(--yellow);
    }

    .stat-accent.blue {
        background: #8d6342;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }

    .stat-val {
        font-size: 26px;
        font-weight: 800;
        color: var(--text);
        letter-spacing: -0.6px;
        line-height: 1.1;
    }

    .stat-val .unit {
        font-size: 14px;
        font-weight: 500;
        color: var(--muted);
        margin-left: 3px;
    }

    .stat-sub {
        margin-top: 9px;
        font-size: 12px;
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        overflow: hidden;
        margin-bottom: 18px;
        animation: fadeUp 0.6s ease both;
        box-shadow: 0 2px 8px rgba(59, 39, 24, 0.03);
    }

    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        background: #fdfaf5;
        flex-wrap: wrap;
        gap: 12px;
    }

    .card-title-wrap {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .card-bar-icon {
        width: 4px;
        height: 26px;
        border-radius: 4px;
        background: linear-gradient(180deg, #ebd282 0%, #7c4d2b 100%);
        flex-shrink: 0;
    }

    .card-head h3 {
        font-size: 15px;
        font-weight: 800;
        color: #3b2718;
        letter-spacing: -0.2px;
    }

    .card-head p {
        font-size: 12px;
        color: var(--muted);
        margin-top: 2px;
    }

    .tbl-wrap {
        overflow-x: auto;
    }

    table.tbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .tbl thead th {
        text-align: left;
        padding: 10px 16px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
        background: #f8f4ec;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .tbl tbody tr {
        transition: background .15s;
    }

    .tbl tbody td {
        padding: 13px 16px;
        border-bottom: 1px solid #efe8dc;
        color: #4a3728;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tbl tbody tr:last-child td {
        border-bottom: none;
    }

    .tbl tbody tr:hover td {
        background: #fdf9ec;
    }

    .tbl tbody tr:hover td:first-child {
        box-shadow: inset 3px 0 0 #ebd282;
    }

    .prod-cell {
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    .prod-swatch {
        width: 11px;
        height: 11px;
        border-radius: 3px;
        flex-shrink: 0;
    }

    .prod-swatch.putih {
        background: #f5efe2;
        border: 1.5px solid #c5b49b;
    }

    .prod-swatch.kuning {
        background: #ebd282;
        border: 1.5px solid #b8942e;
    }

    .unit-pill {
        display: inline-block;
        background: #f8f4ec;
        border: 1px solid #e8dfd3;
        color: #5c3d24;
        padding: 3px 9px;
        border-radius: 5px;
        font-weight: 700;
        font-size: 11.5px;
    }

    .inv-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 700;
        color: #3b2718;
        background: #f8f4ec;
        padding: 4px 8px;
        border-radius: 5px;
        border: 1px solid #e8dfd3;
        display: inline-block;
    }

    .act-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .act-pencil-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: #fdfaf5;
        color: #5c3d24;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background .15s, border-color .15s, color .15s, transform .12s;
    }

    .act-pencil-btn:hover,
    .act-pencil-btn.active {
        background: var(--yellow);
        border-color: var(--yellow-dark);
        color: #3b2718;
        transform: translateY(-1px);
    }

    .act-menu-pop {
        position: fixed;
        z-index: 300;
        min-width: 150px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(43, 30, 22, 0.14);
        padding: 5px;
        display: none;
    }

    .act-menu-pop.open {
        display: block;
        animation: fadeUp .16s ease both;
    }

    .act-menu-item {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 8px 11px;
        border: none;
        background: none;
        border-radius: 7px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        color: #3b2718;
        cursor: pointer;
        text-align: left;
        transition: background .12s;
    }

    .act-menu-item:hover {
        background: var(--yellow-bg);
    }

    .act-menu-item.danger {
        color: #dc2626;
    }

    .act-menu-item.danger:hover {
        background: #fef2f2;
    }

    @keyframes statusBlink {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.38;
            transform: scale(0.85);
        }
    }

    @keyframes statusRing {
        0% {
            transform: scale(1);
            opacity: 0.65;
        }

        75%,
        100% {
            transform: scale(2.3);
            opacity: 0;
        }
    }

    .status-txt {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        position: relative;
        animation: statusBlink 1.5s ease-in-out infinite;
    }

    .status-dot::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: inherit;
        animation: statusRing 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    .status-txt.aktif {
        color: #15803d;
    }

    .status-txt.aktif .status-dot {
        background: #16a34a;
    }

    .status-txt.nonaktif {
        color: #dc2626;
    }

    .status-txt.nonaktif .status-dot {
        background: #dc2626;
    }

    .stock-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
    }

    .stock-badge.ready {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .stock-badge.low {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }

    .move-txt {
        display: inline-block;
        font-size: 12.5px;
        font-weight: 700;
    }

    .move-txt.in {
        color: #15803d;
    }

    .move-txt.out {
        color: #dc2626;
    }

    .btn-sm {
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: var(--white);
        cursor: pointer;
        transition: all .15s;
    }

    .btn-sm:hover {
        background: var(--yellow-bg);
        border-color: var(--yellow);
    }

    .btn-sm.primary {
        background: var(--yellow);
        color: #3b2718;
        border: none;
        font-weight: 700;
    }

    .btn-sm.primary:hover {
        background: #d4b65e;
        color: #3b2718;
    }

    .btn-sm.danger {
        color: #b91c1c;
        border-color: #fca5a5;
    }

    .btn-sm.danger:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }

    .btn-sm.danger-solid {
        background: #dc2626;
        color: #fff;
        border: none;
        font-weight: 700;
    }

    .btn-sm.danger-solid:hover {
        background: #b91c1c;
    }

    .del-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    /* MODAL */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 20px;
    }

    .modal-overlay.active {
        display: flex;
        animation: fadeUp .25s ease both;
    }

    .modal-box {
        background: var(--white);
        border-radius: 12px;
        width: 100%;
        max-width: 440px;
        padding: 22px;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.2);
    }

    .modal-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .modal-head h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: var(--muted);
    }

    .f-group {
        margin-bottom: 14px;
    }

    .f-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #4a3728;
    }

    .f-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid var(--border);
        border-radius: 7px;
        font-size: 13px;
        font-family: inherit;
        outline: none;
        background: #fff;
    }

    .f-input:focus {
        border-color: var(--yellow);
        box-shadow: 0 0 0 3px rgba(235, 210, 130, 0.14);
    }

    .f-input.no-spinner::-webkit-outer-spin-button,
    .f-input.no-spinner::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .f-input.no-spinner {
        -moz-appearance: textfield;
    }

    .stock-info-box {
        background: var(--yellow-bg);
        border: 1px solid rgba(235, 210, 130, 0.4);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12.5px;
        color: #4b5563;
    }

    .mob-mut-list {
        display: none;
        padding: 12px;
        flex-direction: column;
        gap: 10px;
    }

    .mob-mut-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 12px 13px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        box-shadow: 0 1px 4px rgba(59, 39, 24, 0.04);
    }

    .mob-mut-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .mob-mut-right {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        font-size: 12.5px;
        font-weight: 700;
    }

    .mob-mut-meta {
        font-size: 11px;
        color: var(--muted);
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .mob-mut-note {
        font-size: 11.5px;
        color: #5c4033;
        line-height: 1.4;
        background: #fcfaf6;
        border: 1px solid #f0e8da;
        border-radius: 7px;
        padding: 6px 9px;
    }

    @media (max-width: 860px) {
        .sidebar {
            display: none;
        }

        .main {
            margin-left: 0;
        }

        .stat-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 720px) {
        .mut-tbl-wrap {
            display: none;
        }

        .mob-mut-list {
            display: flex;
        }
    }

    @media (max-width: 600px) {
        .date-widget {
            display: none;
        }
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
                    <div class="tb-eyebrow">Manajemen Inventori</div>
                    <h2>Kelola Stok & Mutasi Produk Tahu</h2>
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
                        <div class="stat-label">Total Stok Siap Jual (Produk Aktif)</div>
                        <div class="stat-val">{{ number_format($totalStock, 0, ',', '.') }} <span class="unit">unit</span></div>
                        <div class="stat-sub">Stok tersedia untuk pesanan pelanggan</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat">
                        <div class="stat-accent blue"></div>
                        <div class="stat-label">Varian Produk Terdaftar</div>
                        <div class="stat-val">{{ $totalVariants }} <span class="unit">varian</span></div>
                        <div class="stat-sub">Produk tahu aktif &amp; terdaftar di sistem</div>
                    </div>
                </div>
            </div>

            {{-- TABEL PRODUK & STOK --}}
            @php
                $allVariantsComplete = $products->count() >= (count($allowedNames) * count($allowedUnits));
            @endphp
            <div class="card">
                <div class="card-head">
                    <div class="card-title-wrap">
                        <div class="card-bar-icon"></div>
                        <div>
                            <h3>Daftar Produk Tahu & Harga Jual</h3>
                        </div>
                    </div>
                    @if($allVariantsComplete)
                        <button type="button" class="btn-primary" onclick="openRestockModal()">+ Tambah Stok Tahu</button>
                    @else
                        <button type="button" class="btn-primary" onclick="openProductModal()">+ Tambah Produk Tahu</button>
                    @endif
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk Tahu</th>
                                <th>Satuan Jual</th>
                                <th>Harga Satuan</th>
                                <th>Stok Siap Jual</th>
                                <th>Status</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $idx => $product)
                            @php
                            $isKuning = stripos($product->name, 'kuning') !== false;
                            $isReady = $product->is_active && $product->stock > 0;
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="prod-cell">
                                        <span class="prod-swatch {{ $isKuning ? 'kuning' : 'putih' }}"></span>
                                        <strong style="font-size: 13.5px; color: var(--text);">{{ $product->name }}</strong>
                                    </div>
                                </td>
                                <td><span class="unit-pill">{{ $product->unit }}</span></td>
                                <td><strong style="color: var(--text);">Rp {{ number_format($product->price, 0, ',', '.') }}</strong> <span style="color: var(--muted); font-size: 12px;">/ {{ $product->unit }}</span></td>
                                <td>
                                    <span class="stock-badge {{ $product->stock > 0 ? 'ready' : 'low' }}">
                                        {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-txt {{ $isReady ? 'aktif' : 'nonaktif' }}">
                                        <span class="status-dot"></span>
                                        {{ $isReady ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="act-pencil-btn" title="Opsi Aksi"
                                        onclick='toggleRowMenu(event, this, @json($product))'>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 36px; color: var(--muted);">
                                    Belum ada produk tahu. Klik <strong>"+ Tambah Produk Tahu"</strong> untuk membuat data produk Anda.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- RIWAYAT MUTASI STOK --}}
            <div class="card">
                <div class="card-head">
                    <div class="card-title-wrap">
                        <div class="card-bar-icon"></div>
                        <div>
                            <h3>Riwayat Mutasi Stok Produk Jadi</h3>
                            <p>Catatan otomatis setiap penambahan stok, pemesanan pelanggan, maupun pengembalian stok.</p>
                        </div>
                    </div>
                </div>
                <div class="tbl-wrap mut-tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Tanggal &amp; Waktu</th>
                                <th>Produk Tahu</th>
                                <th>Tipe Mutasi</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $mv)
                            @php
                            $mvKuning = $mv->product && stripos($mv->product->name, 'kuning') !== false;
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: var(--text);">{{ \Carbon\Carbon::parse($mv->date)->format('d M Y') }}</div>
                                    @if($mv->created_at)
                                        <div style="font-size: 11.5px; color: var(--muted); margin-top: 2px;">{{ $mv->created_at->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="prod-cell">
                                        @if($mv->product)
                                        <span class="prod-swatch {{ $mvKuning ? 'kuning' : 'putih' }}"></span>
                                        @endif
                                        <strong>{{ $mv->product ? $mv->product->name . ' (' . $mv->product->unit . ')' : 'Produk #' . $mv->item_id }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="move-txt {{ $mv->type }}">
                                        {{ $mv->type === 'in' ? '+ Stok Masuk' : '- Stok Keluar' }}
                                    </span>
                                </td>
                                <td><strong>{{ number_format($mv->qty, 0, ',', '.') }} {{ $mv->product ? $mv->product->unit : '' }}</strong></td>
                                <td style="white-space: normal; max-width: 280px; color: var(--muted);">{{ $mv->notes ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 32px; color: var(--muted);">Belum ada riwayat mutasi stok tercatat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- RIWAYAT MUTASI STOK MOBILE CARDS --}}
                <div class="mob-mut-list">
                    @forelse($movements as $mv)
                    @php
                    $mvKuning = $mv->product && stripos($mv->product->name, 'kuning') !== false;
                    @endphp
                    <div class="mob-mut-card">
                        <div class="mob-mut-top">
                            <div class="prod-cell" style="min-width: 0;">
                                @if($mv->product)
                                <span class="prod-swatch {{ $mvKuning ? 'kuning' : 'putih' }}"></span>
                                @endif
                                <strong style="font-size: 12.5px; color: var(--text);">{{ $mv->product ? $mv->product->name . ' (' . $mv->product->unit . ')' : 'Produk #' . $mv->item_id }}</strong>
                            </div>
                            <div class="mob-mut-right">
                                <span class="move-txt {{ $mv->type }}">
                                    {{ $mv->type === 'in' ? '+' : '-' }}{{ number_format($mv->qty, 0, ',', '.') }} {{ $mv->product ? $mv->product->unit : '' }}
                                </span>
                            </div>
                        </div>
                        <div class="mob-mut-meta">
                            <span class="move-txt {{ $mv->type }}" style="font-size: 11px;">
                                {{ $mv->type === 'in' ? 'Stok Masuk' : 'Stok Keluar' }}
                            </span>
                            <span>•</span>
                            <span>{{ \Carbon\Carbon::parse($mv->date)->format('d M Y') }}</span>
                            @if($mv->created_at)
                                <span>{{ $mv->created_at->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</span>
                            @endif
                        </div>
                        @if(!empty($mv->notes))
                            <div class="mob-mut-note">{{ $mv->notes }}</div>
                        @endif
                    </div>
                    @empty
                    <div style="text-align: center; padding: 24px; color: var(--muted); font-size: 13px;">Belum ada riwayat mutasi stok tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>

{{-- DROPDOWN AKSI BARIS PRODUK --}}
<div class="act-menu-pop" id="rowActionMenu">
    <button type="button" class="act-menu-item" onclick="handleRowEdit()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
        </svg>
        Edit
    </button>
    <button type="button" class="act-menu-item" onclick="handleRowUpdate()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 4 23 10 17 10"></polyline>
            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
        </svg>
        Update
    </button>
    <button type="button" class="act-menu-item danger" onclick="handleRowDelete()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="3 6 5 6 21 6"></polyline>
            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
            <path d="M10 11v6"></path>
            <path d="M14 11v6"></path>
        </svg>
        Hapus
    </button>
</div>
<form id="deleteProductForm" method="POST" action="" style="display: none;">
    @csrf
    @method('DELETE')
</form>

{{-- MODAL KONFIRMASI HAPUS PRODUK --}}
<div class="modal-overlay" id="deleteModal">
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
            <h3>Konfirmasi Hapus Produk</h3>
        </div>
        <p style="font-size: 13px; color: var(--muted); line-height: 1.55;">
            Apakah Anda yakin ingin menghapus produk <strong id="deleteProductLabel" style="color: var(--text);"></strong>? Data yang sudah dihapus tidak dapat dikembalikan.
        </p>
        <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 22px;">
            <button type="button" class="btn-sm" onclick="closeModal('deleteModal')">Batal</button>
            <button type="button" class="btn-sm danger-solid" onclick="confirmRowDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>

{{-- MODAL UPDATE STOK (KHUSUS PENGURANGAN STOK RUSAK / TIDAK BISA DIJUAL) --}}
<div class="modal-overlay" id="stockModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="modalProductName">Update Stok Rusak</h3>
        </div>
        <form id="stockForm" method="POST" action="">
            @csrf
            <input type="hidden" name="adjustment_type" value="reduce">
            <div class="f-group">
                <label id="modalAmountLabel">Jumlah Stok Rusak / Tidak Bisa Dijual</label>
                <input type="number" step="any" min="0" name="amount" id="stockAmount" class="f-input no-spinner" placeholder="Masukkan jumlah stok yang dikurangi" required>
            </div>
            <div class="f-group">
                <label>Keterangan</label>
                <input type="text" name="notes" class="f-input" placeholder="Masukkan keterangan (misal: tahu rusak / tidak layak jual)" required>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeModal('stockModal')">Batal</button>
                <button type="submit" class="btn-sm primary">Simpan Perubahan Stok</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT PRODUK & HARGA --}}
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Edit Produk & Harga</h3>
        </div>
        <form id="editForm" method="POST" action="">
            @csrf
            <div class="f-group">
                <label for="editName">Nama Produk Tahu</label>
                <select name="name" id="editName" class="f-input" required>
                    @foreach($allowedNames as $n)
                    <option value="{{ $n }}">{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="f-group">
                <label for="editUnit">Satuan Jual</label>
                <select name="unit" id="editUnit" class="f-input" required onchange="syncPriceLabel('editUnit', 'editPriceLabel', 'editPriceDisplay', 'editAddStockLabel', 'editAddStock')">
                    @foreach($allowedUnits as $u)
                    <option value="{{ $u }}">{{ ucfirst($u) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="f-group">
                <label for="editPriceDisplay" id="editPriceLabel">Harga Jual per Pack (Rp)</label>
                <input type="text" inputmode="numeric" id="editPriceDisplay" class="f-input" placeholder="Masukkan harga jual" oninput="formatRupiahField(this, 'editPrice')" required>
                <input type="hidden" name="price" id="editPrice">
            </div>
            <div class="f-group">
                <label for="editAddStock" id="editAddStockLabel">Tambah Stok (Pack)</label>
                <input type="number" step="any" min="0" name="add_stock" id="editAddStock" class="f-input no-spinner" placeholder="Masukkan jumlah tambahan stok (opsional)">
            </div>
            <div class="f-group">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" id="editActive" value="1">
                    <span>Tampilkan di Katalog Pelanggan (Aktif)</span>
                </label>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeModal('editModal')">Batal</button>
                <button type="submit" class="btn-sm primary">Simpan Data Produk</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH PRODUK BARU --}}
<div class="modal-overlay" id="productModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Tambah Varian Produk Tahu</h3>
        </div>
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="f-group">
                <label for="addName">Nama Produk Tahu</label>
                <select name="name" id="addName" class="f-input" required>
                    <option value="" disabled {{ old('name') ? '' : 'selected' }} hidden>Pilih Produk Tahu</option>
                    @foreach($allowedNames as $n)
                    <option value="{{ $n }}" {{ old('name') === $n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="f-group">
                <label for="addUnit">Satuan Jual</label>
                <select name="unit" id="addUnit" class="f-input" required onchange="syncPriceLabel('addUnit', 'addPriceLabel', 'addPriceDisplay', 'addStockLabel', 'addStock')">
                    @foreach($allowedUnits as $u)
                    <option value="{{ $u }}" {{ old('unit') === $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="f-group">
                <label for="addPriceDisplay" id="addPriceLabel">Harga Jual per Pack (Rp)</label>
                <input type="text" inputmode="numeric" id="addPriceDisplay" class="f-input" placeholder="Masukkan harga jual" value="{{ old('price') !== null && old('price') !== '' ? number_format((float) old('price'), 0, ',', '.') : '' }}" oninput="formatRupiahField(this, 'addPrice')" required>
                <input type="hidden" name="price" id="addPrice" value="{{ old('price') }}">
            </div>
            <div class="f-group">
                <label for="addStock" id="addStockLabel">Jumlah Stok (Pack)</label>
                <input type="number" step="any" min="0" name="stock" id="addStock" class="f-input no-spinner" placeholder="Masukkan jumlah Pack" value="{{ old('stock') }}" required>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeModal('productModal')">Batal</button>
                <button type="submit" class="btn-sm primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
{{-- MODAL TAMBAH STOK PRODUK YANG SUDAH ADA (OPSI B) --}}
<div class="modal-overlay" id="restockModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3>Tambah Stok Produk Tahu</h3>
        </div>
        <form id="restockForm" method="POST" action="">
            @csrf
            <input type="hidden" name="adjustment_type" value="add">
            <input type="hidden" name="notes" value="Penambahan stok hasil produksi siap jual">
            <div class="f-group">
                <label for="restockProductSelect">Pilih Produk Tahu</label>
                <select id="restockProductSelect" class="f-input" required onchange="syncRestockAction()">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-unit="{{ ucfirst($p->unit) }}">
                            {{ $p->name }} ({{ ucfirst($p->unit) }}) — Stok saat ini: {{ number_format($p->stock, 0, ',', '.') }} {{ $p->unit }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="f-group">
                <label for="restockAmount" id="restockAmountLabel">Jumlah Tambah Stok</label>
                <input type="number" step="any" min="1" name="amount" id="restockAmount" class="f-input no-spinner" placeholder="Masukkan jumlah stok masuk" required>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;">
                <button type="button" class="btn-sm" onclick="closeModal('restockModal')">Batal</button>
                <button type="submit" class="btn-sm primary">Tambah Stok</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function syncRestockAction() {
        const sel = document.getElementById('restockProductSelect');
        if (!sel || !sel.value) return;
        const unit = sel.options[sel.selectedIndex].getAttribute('data-unit') || 'Unit';
        document.getElementById('restockForm').action = '/stok-tahu/' + sel.value + '/update-stok';
        document.getElementById('restockAmountLabel').innerText = 'Jumlah Tambah Stok (' + unit + ')';
        document.getElementById('restockAmount').placeholder = 'Masukkan jumlah ' + unit + ' masuk';
    }

    function openRestockModal() {
        syncRestockAction();
        document.getElementById('restockAmount').value = '';
        document.getElementById('restockModal').classList.add('active');
    }
    let activeRowProduct = null;
    let activePencilBtn = null;

    document.addEventListener("DOMContentLoaded", function() {
        const wrap = document.getElementById('profileWrap');
        const btn = document.getElementById('profileBtn');
        btn.addEventListener('click', e => {
            e.stopPropagation();
            wrap.classList.toggle('open');
        });
        document.addEventListener('click', e => {
            if (!wrap.contains(e.target)) wrap.classList.remove('open');
            const menu = document.getElementById('rowActionMenu');
            if (menu && !menu.contains(e.target) && (!activePencilBtn || !activePencilBtn.contains(e.target))) {
                closeRowMenu();
            }
        });
        window.addEventListener('scroll', closeRowMenu, true);
        syncPriceLabel('addUnit', 'addPriceLabel', 'addPriceDisplay', 'addStockLabel', 'addStock');
    });

    function toggleRowMenu(e, btnEl, product) {
        e.stopPropagation();
        const menu = document.getElementById('rowActionMenu');
        const isSame = activePencilBtn === btnEl && menu.classList.contains('open');
        closeRowMenu();
        if (isSame) return;

        activeRowProduct = product;
        activePencilBtn = btnEl;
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

    function closeRowMenu() {
        const menu = document.getElementById('rowActionMenu');
        if (menu) menu.classList.remove('open');
        if (activePencilBtn) activePencilBtn.classList.remove('active');
        activePencilBtn = null;
    }

    function handleRowEdit() {
        if (!activeRowProduct) return;
        const p = activeRowProduct;
        closeRowMenu();
        openEditModal(p);
    }

    function handleRowUpdate() {
        if (!activeRowProduct) return;
        const p = activeRowProduct;
        closeRowMenu();
        openStockModal(p.id, p.name, p.stock, p.unit);
    }

    function handleRowDelete() {
        if (!activeRowProduct) return;
        const p = activeRowProduct;
        closeRowMenu();
        const unitCap = p.unit.charAt(0).toUpperCase() + p.unit.slice(1);
        document.getElementById('deleteProductLabel').innerText = p.name + ' (' + unitCap + ')';
        document.getElementById('deleteProductForm').action = '/stok-tahu/' + p.id;
        document.getElementById('deleteModal').classList.add('active');
    }

    function confirmRowDelete() {
        document.getElementById('deleteProductForm').submit();
    }

    function syncPriceLabel(unitSelectId, labelId, inputId, stockLabelId, stockInputId) {
        const unitRaw = document.getElementById(unitSelectId).value || 'pack';
        const unitCap = unitRaw.charAt(0).toUpperCase() + unitRaw.slice(1);
        document.getElementById(labelId).innerText = 'Harga Jual per ' + unitCap + ' (Rp)';
        if (inputId) {
            document.getElementById(inputId).placeholder = 'Masukkan harga jual';
        }
        if (stockLabelId && document.getElementById(stockLabelId)) {
            const prefix = stockLabelId === 'editAddStockLabel' ? 'Tambah Stok (' : 'Jumlah Stok (';
            document.getElementById(stockLabelId).innerText = prefix + unitCap + ')';
        }
        if (stockInputId && document.getElementById(stockInputId)) {
            document.getElementById(stockInputId).placeholder = stockInputId === 'editAddStock'
                ? 'Masukkan tambahan ' + unitCap + ' (opsional)'
                : 'Masukkan jumlah ' + unitCap;
        }
    }

    function openStockModal(productId, productName, currentStock, unit) {
        const unitCap = unit.charAt(0).toUpperCase() + unit.slice(1);
        const stockFormatted = Number(currentStock).toLocaleString('id-ID');
        document.getElementById('modalProductName').innerText = 'Kurangi Stok Rusak: ' + productName + ' (' + unitCap + ')';
        document.getElementById('modalAmountLabel').innerText = 'Jumlah Stok Rusak (' + unitCap + ') — Tersedia: ' + stockFormatted + ' ' + unit;
        document.getElementById('stockAmount').value = '';
        document.getElementById('stockForm').action = '/stok-tahu/' + productId + '/update-stok';
        document.getElementById('stockModal').classList.add('active');
    }

    function formatRupiahDigits(raw) {
        let digits = String(raw || '').replace(/\D/g, '');
        if (digits.length > 1) {
            digits = digits.replace(/^0+(?=\d)/, '');
        }
        return {
            raw: digits,
            formatted: digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : ''
        };
    }

    function formatRupiahField(displayEl, hiddenId) {
        const res = formatRupiahDigits(displayEl.value);
        displayEl.value = res.formatted;
        const hiddenEl = document.getElementById(hiddenId);
        if (hiddenEl) {
            hiddenEl.value = res.raw;
        }
    }

    function openEditModal(product) {
        const rawPrice = String(Math.round(Number(product.price || 0)));
        const formattedPrice = formatRupiahDigits(rawPrice);
        document.getElementById('editName').value = product.name;
        document.getElementById('editUnit').value = product.unit;
        document.getElementById('editPrice').value = formattedPrice.raw;
        document.getElementById('editPriceDisplay').value = formattedPrice.formatted;
        document.getElementById('editAddStock').value = '';
        document.getElementById('editActive').checked = !!product.is_active;
        document.getElementById('editForm').action = '/stok-tahu/' + product.id + '/update';
        syncPriceLabel('editUnit', 'editPriceLabel', 'editPriceDisplay', 'editAddStockLabel', 'editAddStock');
        document.getElementById('editModal').classList.add('active');
    }

    function openProductModal() {
        syncPriceLabel('addUnit', 'addPriceLabel', 'addPriceDisplay', 'addStockLabel', 'addStock');
        document.getElementById('productModal').classList.add('active');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }
</script>
@endpush