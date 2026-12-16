<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Penjualan TahuFlow</title>
    <style>
        @page {
            margin: 1cm;
            size: A4 portrait;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9.5px;
            color: #2b1e16;
            line-height: 1.5;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }
        p { margin: 0 0 2px 0; }

        /* ══════ HEADER ══════ */
        .header {
            display: table;
            width: 100%;
            padding-bottom: 14px;
            border-bottom: 2px solid #ebd282;
            margin-bottom: 18px;
        }

        .header-left  { display: table-cell; vertical-align: middle; }
        .header-right { display: table-cell; text-align: right; vertical-align: middle; }

        .brand {
            font-size: 24px;
            font-weight: bold;
            color: #3b2718;
            letter-spacing: -0.5px;
        }

        .brand span { color: #ebd282; }

        .brand-sub {
            font-size: 8.5px;
            color: #9ca3af;
            margin-top: 2px;
            letter-spacing: 0.03em;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            color: #2b1e16;
            letter-spacing: -0.2px;
        }

        .report-period {
            font-size: 9px;
            color: #78675a;
            margin-top: 3px;
        }

        /* ══════ SUMMARY ROW ══════ */
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 18px;
            border-radius: 6px;
            overflow: hidden;
        }

        .sum-box {
            display: table-cell;
            width: 50%;
            padding: 12px 16px;
            background: #f8f4ec;
            border: 1px solid #e5e7eb;
        }

        .sum-box:first-child {
            border-right: none;
            border-radius: 7px 0 0 7px;
        }

        .sum-box:last-child {
            border-radius: 0 7px 7px 0;
        }

        .sum-label {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            margin-bottom: 4px;
        }

        .sum-val {
            font-size: 18px;
            font-weight: bold;
            color: #2b1e16;
            letter-spacing: -0.4px;
        }

        .sum-val.gold  { color: #9e7b24; }
        .sum-val.blue  { color: #7c4d2b; }

        /* ══════ TABLE ══════ */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .data-table thead tr {
            background: #3b2718;
        }

        .data-table thead th {
            padding: 9px 11px;
            text-align: left;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #ffffff;
            border: none;
        }

        .data-table thead th.r { text-align: right; }
        .data-table thead th.c { text-align: center; }

        .data-table tbody td {
            padding: 7px 11px;
            border-bottom: 1px solid #efe8dc;
            font-size: 9.5px;
            color: #4a3728;
        }

        .data-table tbody td.r { text-align: right; }
        .data-table tbody td.c { text-align: center; }

        .data-table tbody tr:nth-child(even) td {
            background: #f8f4ec;
        }

        .data-table tbody tr:nth-child(odd) td {
            background: #ffffff;
        }

        .text-bold { font-weight: bold; color: #2b1e16; }

        /* ══════ STATUS BADGES ══════ */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 0.03em;
        }

        .badge-paid    { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-partial { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-unpaid  { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }

        /* ══════ TOTAL ROW ══════ */
        .total-row td {
            background: #3b2718 !important;
            color: #ffffff !important;
            font-weight: bold;
            font-size: 9.5px;
            padding: 9px 11px;
            border: none;
        }

        .total-row td.gold { color: #ebd282 !important; }

        /* ══════ FOOTER ══════ */
        .page-footer {
            margin-top: 16px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            display: table;
            width: 100%;
        }

        .foot-left  { display: table-cell; font-size: 8px; color: #9ca3af; }
        .foot-right { display: table-cell; text-align: right; font-size: 8px; color: #9ca3af; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <div class="brand">Tahu<span>Flow</span></div>
            <div class="brand-sub">Sistem Manajemen Operasional Pabrik Tahu</div>
        </div>
        <div class="header-right">
            <div class="report-title">Laporan Penjualan</div>
            <div class="report-period">
                Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}
                &mdash; {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="summary">
        <div class="sum-box">
            <div class="sum-label">Total Omzet Penjualan</div>
            <div class="sum-val gold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
        <div class="sum-box">
            <div class="sum-label">Jumlah Transaksi</div>
            <div class="sum-val blue">{{ $sales->count() }} transaksi</div>
        </div>
    </div>

    <!-- TABLE -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:28px;" class="c">No</th>
                <th style="width:120px;">No. Invoice</th>
                <th style="width:80px;">Tanggal</th>
                <th>Nama Pelanggan</th>
                <th style="width:120px;" class="r">Total Penjualan</th>
                <th style="width:95px;" class="c">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $index => $sale)
            <tr>
                <td class="c">{{ $index + 1 }}</td>
                <td class="text-bold">{{ $sale->invoice_no }}</td>
                <td>{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td>
                <td>{{ $sale->customer ? $sale->customer->name : 'Umum (Walk-in)' }}</td>
                <td class="r text-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                <td class="c">
                    @php
                        $shipColor = $sale->shipping_status === 'delivered'
                            ? '#15803d'
                            : ($sale->shipping_status === 'shipping' ? '#1d4ed8' : '#b45309');
                    @endphp
                    <span style="font-weight: bold; color: {{ $shipColor }};">
                        {{ $sale->shipping_label }}
                    </span>
                </td>
            </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL KESELURUHAN</td>
                <td class="r gold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
                <td class="c">{{ $sales->count() }} transaksi</td>
            </tr>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="page-footer">
        <div class="foot-left">
            Dicetak pada: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y — H:i') }} WIB
        </div>
        <div class="foot-right">
            TahuFlow &copy; {{ date('Y') }} &mdash; Laporan digenerate otomatis oleh sistem.
        </div>
    </div>

</body>
</html>
