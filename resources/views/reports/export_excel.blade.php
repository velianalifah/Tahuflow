<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #2b1e16;
        }
        .main-title {
            font-size: 16pt;
            font-weight: bold;
            color: #3b2718;
            text-align: center;
        }
        .subtitle {
            font-size: 11pt;
            color: #78675a;
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        .header-row th {
            background-color: #3b2718;
            color: #ffffff;
            font-weight: bold;
            border: 1px solid #2b1e16;
            padding: 10px 8px;
            font-size: 11pt;
            text-align: center;
        }
        .data-row td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            font-size: 10.5pt;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .total-row td {
            background-color: #fdf9ec;
            font-weight: bold;
            border: 2px solid #ebd282;
            padding: 10px 8px;
            font-size: 11pt;
            color: #3b2718;
        }
        .num {
            mso-number-format: "\#\,\#\#0";
        }
        .str {
            mso-number-format: "\@";
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="6" class="main-title">LAPORAN PENJUALAN TAHUFLOW</td>
        </tr>
        <tr>
            <td colspan="6" class="subtitle">
                Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
            </td>
        </tr>
        <tr><td colspan="6"></td></tr>
    </table>

    <table border="1">
        <thead>
            <tr class="header-row">
                <th style="width: 50px;">No</th>
                <th style="width: 160px;">No. Invoice</th>
                <th style="width: 120px;">Tanggal</th>
                <th style="width: 240px;">Nama Pelanggan</th>
                <th style="width: 180px;">Total Penjualan (Rp)</th>
                <th style="width: 120px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $idx => $sale)
                <tr class="data-row">
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center str"><strong>{{ $sale->invoice_no }}</strong></td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y') }}</td>
                    <td class="text-left">{{ $sale->customer ? $sale->customer->name : 'Umum' }}</td>
                    <td class="text-right num"><strong>{{ $sale->total }}</strong></td>
                    <td class="text-center">Selesai</td>
                </tr>
            @empty
                <tr class="data-row">
                    <td colspan="6" class="text-center" style="padding: 16px; color: #78675a;">
                        Tidak ada transaksi penjualan dalam periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL KESELURUHAN:</td>
                <td class="text-right num">{{ $totalOmzet }}</td>
                <td class="text-center">{{ $sales->count() }} Transaksi</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
