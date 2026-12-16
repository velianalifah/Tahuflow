<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Riwayat Pesanan {{ $customer->name }} — TahuFlow</title>
    <style>
        @page { margin: 1cm; size: A4 portrait; }
        * { box-sizing: border-box; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #2b1e16; line-height: 1.45; margin: 0; padding: 0; }
        p { margin: 0 0 2px 0; }

        .header { display: table; width: 100%; border-bottom: 2px solid #ebd282; padding-bottom: 12px; margin-bottom: 16px; }
        .h-left { display: table-cell; vertical-align: middle; }
        .h-right { display: table-cell; text-align: right; vertical-align: middle; }
        .brand { font-size: 20px; font-weight: bold; color: #3b2718; }
        .brand span { color: #ebd282; }
        .sub { font-size: 8.5px; color: #78675a; }
        .doc-title { font-size: 14px; font-weight: bold; color: #2b1e16; }
        .doc-sub { font-size: 9px; color: #78675a; margin-top: 2px; }

        .meta { display: table; width: 100%; margin-bottom: 16px; background: #fdfaf5; border: 1px solid #e8dfd3; padding: 10px 12px; border-radius: 6px; }
        .m-left { display: table-cell; width: 60%; vertical-align: top; }
        .m-right { display: table-cell; width: 40%; text-align: right; vertical-align: top; }
        .m-label { font-size: 8px; font-weight: bold; text-transform: uppercase; color: #9e7b24; margin-bottom: 4px; }

        table.tbl { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .tbl thead th { background: #3b2718; color: #ffffff; padding: 7px 8px; font-size: 8.5px; text-transform: uppercase; text-align: left; }
        .tbl thead th.r { text-align: right; }
        .tbl thead th.c { text-align: center; }
        .tbl tbody td { padding: 7px 8px; border-bottom: 1px solid #e5e7eb; font-size: 9.5px; vertical-align: top; }
        .tbl tbody td.r { text-align: right; }
        .tbl tbody td.c { text-align: center; }

        .total-row td { background: #fdf9ec; font-weight: bold; font-size: 10.5px; padding: 9px 8px; border-top: 2px solid #ebd282; }
        .foot { margin-top: 20px; padding-top: 8px; border-top: 1px dashed #d1d5db; text-align: center; font-size: 8.5px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <div class="h-left">
            <div class="brand">Tahu<span>Flow</span></div>
            <div class="sub">Pabrik Tahu ADR — Rekap Riwayat Pesanan Pelanggan</div>
        </div>
        <div class="h-right">
            <div class="doc-title">RIWAYAT PESANAN PELANGGAN</div>
            <div class="doc-sub">Dicetak: {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
        </div>
    </div>

    @php
        $validTotal = $customer->sales->whereNotIn('shipping_status', ['rejected', 'cancelled'])->sum('total');
    @endphp
    <div class="meta">
        <div class="m-left">
            <div class="m-label">Profil Pelanggan</div>
            <p><strong>{{ $customer->name }}</strong></p>
            <p>Email: {{ $customer->user ? $customer->user->email : ($customer->email ?? '-') }}</p>
            @if($customer->phone)
                <p>Telepon / WA: {{ $customer->phone }}</p>
            @endif
            @if($customer->address)
                <p>Alamat: {{ $customer->address }}</p>
            @endif
        </div>
        <div class="m-right">
            <div class="m-label">Ringkasan Transaksi</div>
            <p>Total Pesanan: <strong>{{ $customer->sales->count() }} pesanan</strong></p>
            <p>Total Belanja Sah: <strong>Rp {{ number_format($validTotal, 0, ',', '.') }}</strong></p>
            <p>Status Akun: <strong>{{ $customer->user ? ($customer->user->is_active ? 'Aktif' : 'Nonaktif') : 'Belum Ada Akun' }}</strong></p>
        </div>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th class="c" style="width: 26px;">No</th>
                <th style="width: 115px;">No. Invoice</th>
                <th style="width: 70px;">Tanggal</th>
                <th>Detail Produk</th>
                <th style="width: 95px;">Pembayaran</th>
                <th style="width: 90px;">Status</th>
                <th class="r" style="width: 85px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customer->sales as $idx => $sale)
            <tr>
                <td class="c">{{ $idx + 1 }}</td>
                <td><strong>{{ $sale->invoice_no }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($sale->date)->format('d M Y') }}</td>
                <td>
                    @foreach($sale->items as $it)
                        <div>• {{ $it->product ? $it->product->name : 'Tahu' }} ({{ number_format($it->qty, 0, ',', '.') }}{{ $it->product ? ' ' . $it->product->unit : '' }})</div>
                    @endforeach
                </td>
                <td>{{ $sale->payment_label }}</td>
                <td>{{ $sale->shipping_label }}</td>
                <td class="r"><strong>Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="c" style="padding: 18px; color: #78675a;">Belum ada riwayat pesanan untuk pelanggan ini.</td>
            </tr>
            @endforelse
            @if($customer->sales->count() > 0)
            <tr class="total-row">
                <td colspan="6" class="r">TOTAL BELANJA SAH</td>
                <td class="r">Rp {{ number_format($validTotal, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="foot">
        Dokumen rekap riwayat pesanan pelanggan diterbitkan otomatis oleh sistem TahuFlow — Pabrik Tahu ADR.
    </div>
</body>
</html>
