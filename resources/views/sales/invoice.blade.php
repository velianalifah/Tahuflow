<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->invoice_no }} — TahuFlow</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/tahu-logo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #faf7f2; color: #2b1e16;
            padding: 30px 16px; min-height: 100vh;
            display: flex; flex-direction: column; align-items: center;
        }

        .no-print {
            display: flex; gap: 10px; margin-bottom: 20px;
        }
        .btn-print {
            padding: 9px 18px; background: #ebd282; color: #3b2718; font-weight: 800;
            border: none; border-radius: 8px; cursor: pointer; font-size: 13.5px;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-print:hover { background: #d4b65e; color: #3b2718; }
        .btn-back {
            padding: 9px 16px; background: #fff; color: #4a3728; font-weight: 600;
            border: 1px solid #d1d5db; border-radius: 8px; text-decoration: none; font-size: 13px;
        }

        .invoice-card {
            background: #ffffff; width: 100%; max-width: 680px; border-radius: 14px;
            border: 1px solid #e8dfd3; box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            padding: 36px 36px 28px;
        }

        .inv-head {
            display: flex; justify-content: space-between; align-items: flex-start;
            border-bottom: 2px solid #ebd282; padding-bottom: 20px; margin-bottom: 22px;
        }
        .brand-box { display: flex; align-items: center; gap: 10px; }
        .brand-logo { width: 44px; height: 44px; border-radius: 10px; border: 2px solid #ebd282; }
        .brand-title { font-size: 20px; font-weight: 800; color: #3b2718; }
        .brand-title span { color: #ebd282; }
        .brand-sub { font-size: 11px; color: #78675a; }

        .inv-badge {
            text-align: right;
        }
        .inv-badge h1 { font-size: 18px; font-weight: 800; color: #2b1e16; letter-spacing: -0.3px; }
        .inv-badge p { font-size: 12px; color: #78675a; margin-top: 2px; }

        .meta-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
            margin-bottom: 24px; font-size: 12.5px;
        }
        .meta-col h4 { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #9ca3af; margin-bottom: 5px; }

        table.tbl {
            width: 100%; border-collapse: collapse; margin-bottom: 20px;
        }
        .tbl thead th {
            background: #3b2718; color: #ffffff; font-size: 11px; text-transform: uppercase;
            padding: 9px 12px; font-weight: 700; text-align: left;
        }
        .tbl thead th.r { text-align: right; }
        .tbl tbody td {
            padding: 10px 12px; border-bottom: 1px solid #efe8dc; font-size: 13px;
        }
        .tbl tbody td.r { text-align: right; }

        .total-box {
            display: flex; justify-content: flex-end; margin-top: 10px;
        }
        .total-table { width: 280px; font-size: 13px; }
        .total-table td { padding: 6px 0; }
        .total-table tr.grand td {
            font-size: 17px; font-weight: 800; border-top: 2px solid #3b2718;
            padding-top: 10px; color: #3b2718;
        }
        .grand-price { color: #9e7b24; text-align: right; }

        .inv-foot {
            margin-top: 32px; padding-top: 14px; border-top: 1px dashed #e5e7eb;
            text-align: center; font-size: 11.5px; color: #9ca3af;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .invoice-card { border: none; box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="{{ route('sales.invoicePdf', $sale->id) }}" class="btn-print" style="text-decoration:none;">⬇ Unduh Invoice PDF</a>
        <button type="button" class="btn-print" onclick="window.print()">🖨️ Cetak Browser</button>
        <a href="{{ route('sales.index') }}" class="btn-back">← Kembali</a>
    </div>

    <div class="invoice-card">
        <div class="inv-head">
            <div class="brand-box">
                <img src="{{ asset('images/tahu-logo.jpg') }}" alt="TahuFlow" class="brand-logo">
                <div>
                    <div class="brand-title">Tahu<span>Flow</span></div>
                    <div class="brand-sub">Sistem Manajemen Operasional Pabrik Tahu</div>
                </div>
            </div>
            <div class="inv-badge">
                <h1>INVOICE RESMI</h1>
                <p><strong>{{ $sale->invoice_no }}</strong></p>
                <p>{{ \Carbon\Carbon::parse($sale->date)->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-col">
                <h4>Ditujukan Kepada:</h4>
                <p><strong>{{ $sale->customer ? $sale->customer->name : 'Pembeli Umum (Walk-in)' }}</strong></p>
                @if($sale->customer && $sale->customer->phone)
                    <p>Telp / WA: {{ $sale->customer->phone }}</p>
                @endif
                @if($sale->delivery_address)
                    <p style="margin-top: 3px; color: #4b5563;">Alamat Pengiriman:<br>{{ $sale->delivery_address }}</p>
                @endif
            </div>
            <div class="meta-col" style="text-align: right;">
                <h4>Pembayaran & Pengiriman:</h4>
                <p>Metode: <strong>Transfer Bank {{ $sale->bank_code ? "({$sale->bank_code} VA)" : '' }}</strong></p>
                <p>Status Bayar: <strong style="color: {{ $sale->payment_status === 'paid' ? '#15803d' : '#92400e' }};">{{ $sale->payment_label }}</strong></p>
                <p>Pengiriman: <strong>{{ $sale->shipping_label }}</strong></p>
                @if($sale->payment_gateway_ref)
                    <p style="font-size: 11px; color: #78675a;">Ref Gateway: {{ $sale->payment_gateway_ref }}</p>
                @endif
                @if($sale->notes)
                    <p style="font-size: 11.5px; color: #78675a; margin-top: 4px;">Catatan: {{ $sale->notes }}</p>
                @endif
            </div>
        </div>

        <table class="tbl">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Nama Produk Tahu</th>
                    <th class="r" style="width: 80px;">Jumlah</th>
                    <th class="r" style="width: 120px;">Harga Satuan</th>
                    <th class="r" style="width: 130px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><strong>{{ $item->product ? $item->product->name : 'Produk Tahu' }}</strong></td>
                    <td class="r">{{ number_format($item->qty, 0) }} {{ $item->product ? $item->product->unit : '' }}</td>
                    <td class="r">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="r"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            <table class="total-table">
                <tr class="grand">
                    <td>Total Pembayaran:</td>
                    <td class="grand-price">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div class="inv-foot">
            Terima kasih telah mempercayakan kebutuhan tahu Anda kepada <strong>TahuFlow</strong>.<br>
            Dokumen ini merupakan bukti transaksi resmi yang sah.
        </div>
    </div>

</body>
</html>

