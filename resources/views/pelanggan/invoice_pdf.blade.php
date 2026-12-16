<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice {{ $sale->invoice_no }} — Pabrik Tahu ADR</title>
    <style>
        @page { margin: 1cm; size: A4 portrait; }
        * { box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10.5px; color: #2b1e16; line-height: 1.5; margin: 0; padding: 0; }
        p { margin: 0 0 2px 0; }

        .header { display: table; width: 100%; border-bottom: 2px solid #ebd282; padding-bottom: 14px; margin-bottom: 18px; }
        .h-left { display: table-cell; vertical-align: middle; }
        .h-right { display: table-cell; text-align: right; vertical-align: middle; }
        .brand { font-size: 22px; font-weight: bold; color: #3b2718; }
        .brand span { color: #9e7b24; }
        .sub { font-size: 9px; color: #78675a; }
        .inv-title { font-size: 16px; font-weight: bold; color: #2b1e16; }
        .inv-no { font-size: 11px; font-weight: bold; color: #9e7b24; margin-top: 2px; }

        .meta { display: table; width: 100%; margin-bottom: 18px; }
        .m-left { display: table-cell; width: 55%; vertical-align: top; padding-right: 12px; }
        .m-right { display: table-cell; width: 45%; text-align: right; vertical-align: top; }
        .m-label { font-size: 8.5px; font-weight: bold; text-transform: uppercase; color: #78675a; margin-bottom: 4px; }

        table.tbl { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .tbl thead th { background: #3b2718; color: #ffffff; padding: 8px 10px; font-size: 9px; text-transform: uppercase; text-align: left; }
        .tbl thead th.r { text-align: right; }
        .tbl thead th.c { text-align: center; }
        .tbl tbody td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        .tbl tbody td.r { text-align: right; }
        .tbl tbody td.c { text-align: center; }

        .total-row td { background: #fdf9ec; font-weight: bold; font-size: 11.5px; padding: 10px; border-top: 2px solid #ebd282; }
        .foot { margin-top: 28px; padding-top: 10px; border-top: 1px dashed #d1d5db; text-align: center; font-size: 9px; color: #78675a; }
    </style>
</head>
<body>
    <div class="header">
        <div class="h-left">
            <div class="brand">Tahu<span>Flow</span></div>
            <div class="sub">Pabrik Tahu ADR — Sistem Penjualan Daring &amp; Pengelolaan Stok</div>
        </div>
        <div class="h-right">
            <div class="inv-title">INVOICE RESMI</div>
            <div class="inv-no">{{ $sale->invoice_no }}</div>
            <div class="sub">Tanggal: {{ \Carbon\Carbon::parse($sale->date)->translatedFormat('d F Y') }}</div>
        </div>
    </div>

    <div class="meta">
        <div class="m-left">
            <div class="m-label">Ditujukan Kepada</div>
            <p><strong>{{ $sale->customer ? $sale->customer->name : ($sale->user ? $sale->user->name : 'Pelanggan') }}</strong></p>
            @if($sale->customer && $sale->customer->phone)
                <p>Telepon: {{ $sale->customer->phone }}</p>
            @elseif($sale->user && $sale->user->phone)
                <p>Telepon: {{ $sale->user->phone }}</p>
            @endif
            <p>Pengambilan: <strong>{{ $sale->pickup_label }}</strong></p>
            @if($sale->needed_date)
                <p>Tanggal Kebutuhan: <strong>{{ $sale->needed_date->translatedFormat('d F Y') }}</strong></p>
            @endif
            @if($sale->delivery_address)
                <p>{{ $sale->is_pickup ? 'Lokasi Pengambilan' : 'Alamat Kirim' }}: {{ $sale->delivery_address }}</p>
            @endif
        </div>
        <div class="m-right">
            <div class="m-label">Pembayaran &amp; Pengiriman</div>
            <p>Metode: <strong>Transfer Bank {{ $sale->bank_code ? "({$sale->bank_code} VA)" : '(Virtual Account)' }}</strong></p>
            <p>Status Bayar: <strong>{{ $sale->payment_label }}</strong></p>
            <p>Status Pesanan: <strong>{{ $sale->customer_shipping_label }}</strong></p>
            @if($sale->refund_label)
                <p>Pengembalian Dana: <strong>{{ $sale->refund_label }}</strong></p>
            @endif
            @if($sale->payment_gateway_ref)
                <p>Ref Gateway: {{ $sale->payment_gateway_ref }}</p>
            @endif
        </div>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th class="c" style="width: 32px;">No</th>
                <th>Produk Tahu</th>
                <th class="r" style="width: 90px;">Jumlah</th>
                <th class="r" style="width: 110px;">Harga Satuan</th>
                <th class="r" style="width: 120px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $idx => $item)
            <tr>
                <td class="c">{{ $idx + 1 }}</td>
                <td><strong>{{ $item->product ? $item->product->name : 'Produk Tahu' }}</strong></td>
                <td class="r">{{ number_format($item->qty, 0, ',', '.') }} {{ $item->product ? $item->product->unit : '' }}</td>
                <td class="r">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="r"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="r">TOTAL PEMBAYARAN</td>
                <td class="r" style="color: #9e7b24;">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="foot">
        Terima kasih telah memesan produk segar dari Pabrik Tahu ADR melalui TahuFlow.<br>
        Dokumen invoice ini diterbitkan secara resmi dan otomatis oleh sistem.
    </div>
</body>
</html>
