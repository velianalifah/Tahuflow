@extends('layouts.pelanggan')

@section('title', 'Detail Pesanan ' . $sale->invoice_no . ' — TahuFlow')
@section('page-eyebrow', 'Detail & Pelacakan Pesanan')
@section('page-title', 'Pesanan ' . $sale->invoice_no)

@section('topbar-actions')
    <a href="{{ route('pelanggan.orders') }}" class="btn-back">← Riwayat Pesanan</a>
@endsection

@push('pelanggan-styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 18px;
        align-items: start;
    }
    .card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 18px;
    }
    .card-head {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border);
        background: #fdfaf5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .card-head h3 { font-size: 14.5px; font-weight: 800; color: #3b2718; }
    .card-body { padding: 18px 20px; }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .info-item-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--muted);
        margin-bottom: 4px;
    }
    .info-item-val {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text);
        line-height: 1.45;
    }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th {
        text-align: left;
        padding: 10px 14px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--muted);
        background: #f8f4ec;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .tbl thead th.r, .tbl tbody td.r { text-align: right; }
    .tbl tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #efe8dc;
        color: #4a3728;
        vertical-align: middle;
    }
    .tbl tfoot td {
        padding: 14px;
        background: #fdf9ec;
        font-weight: 800;
        color: #3b2718;
        border-top: 2px solid var(--yellow);
    }

    .timeline {
        position: relative;
        padding-left: 22px;
        margin-top: 6px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 6px;
        top: 6px;
        bottom: 6px;
        width: 2px;
        background: #e8dfd3;
    }
    .tl-item {
        position: relative;
        padding-bottom: 16px;
    }
    .tl-item:last-child { padding-bottom: 0; }
    .tl-dot {
        position: absolute;
        left: -22px;
        top: 3px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--yellow);
        border: 2px solid #3b2718;
    }
    .tl-dot.done { background: #16a34a; border-color: #166534; }
    .tl-dot.bad { background: #dc2626; border-color: #991b1b; }
    .tl-title { font-size: 13.5px; font-weight: 700; color: #3b2718; }
    .tl-desc { font-size: 12.5px; color: #4a3728; margin-top: 2px; line-height: 1.45; }
    .tl-time { font-size: 11px; color: var(--muted); margin-top: 3px; }

    .notice-box {
        padding: 12px 14px;
        border-radius: 9px;
        font-size: 12.5px;
        line-height: 1.5;
        margin-bottom: 14px;
    }
    .notice-box.warn { background: #fefce8; border: 1px solid #fde047; color: #854d0e; }
    .notice-box.info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }
    .notice-box.ok   { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
    .notice-box.bad  { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

    .f-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        background: #fff;
        margin-bottom: 12px;
    }
    .btn-block {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-gold { background: var(--yellow); color: #3b2718; }
    .btn-gold:hover { background: var(--yellow-dark); color: #3b2718; }
    .btn-dark { background: #3b2718; color: var(--yellow); }
    .btn-dark:hover { background: #2b1e16; color: var(--yellow); }
    .btn-outline-block {
        background: #fff;
        color: var(--text);
        border: 1px solid var(--border);
    }
    .btn-outline-block:hover { background: #f8f4ec; }
    .btn-danger-outline {
        background: #fff;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }
    .btn-danger-outline:hover { background: #fef2f2; }

    @media (max-width: 960px) {
        .detail-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .info-grid { grid-template-columns: 1fr; }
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

    <div class="detail-grid">
        <div>
            <div class="card">
                <div class="card-head">
                    <h3>Informasi Pesanan</h3>
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                        <span class="badge-status {{ $sale->payment_status ?: 'unpaid' }}">
                            {{ $sale->payment_label }}
                        </span>
                        <span class="badge-status {{ $sale->customer_shipping_badge_class }}">
                            {{ $sale->customer_shipping_label }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    @if($sale->shipping_status === 'rejected' && $sale->rejection_reason)
                        <div class="notice-box bad">
                            <strong>Alasan Penolakan Admin:</strong> {{ $sale->rejection_reason }}
                        </div>
                    @endif

                    @if($sale->refund_label)
                        <div class="notice-box warn">
                            <strong>Status Pengembalian Dana:</strong> {{ $sale->refund_label }}
                        </div>
                    @endif

                    <div class="info-grid">
                        <div>
                            <div class="info-item-label">No. Invoice</div>
                            <div class="info-item-val">{{ $sale->invoice_no }}</div>
                        </div>
                        <div>
                            <div class="info-item-label">Tanggal Pesanan</div>
                            <div class="info-item-val">{{ \Carbon\Carbon::parse($sale->date)->translatedFormat('d F Y') }}</div>
                        </div>
                        <div>
                            <div class="info-item-label">Tanggal Kebutuhan</div>
                            <div class="info-item-val">{{ $sale->needed_date ? $sale->needed_date->translatedFormat('d F Y') : '-' }}</div>
                        </div>
                        <div>
                            <div class="info-item-label">Metode Pengambilan</div>
                            <div class="info-item-val">{{ $sale->pickup_label }}</div>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <div class="info-item-label">{{ $sale->is_pickup ? 'Lokasi Pengambilan' : 'Alamat Pengiriman' }}</div>
                            <div class="info-item-val">{{ $sale->delivery_address ?: '-' }}</div>
                        </div>
                        @if(!$sale->is_pickup)
                            <div>
                                <div class="info-item-label">Jarak Pengiriman</div>
                                <div class="info-item-val">{{ $sale->distance_km !== null ? number_format($sale->distance_km, 2, ',', '.') . ' km' : '-' }}</div>
                            </div>
                            <div>
                                <div class="info-item-label">Estimasi Tiba</div>
                                <div class="info-item-val">{{ $sale->delivery_estimated_at ? $sale->delivery_estimated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}</div>
                            </div>
                        @endif
                        @if($sale->notes)
                            <div style="grid-column: 1 / -1;">
                                <div class="info-item-label">Catatan Pesanan</div>
                                <div class="info-item-val">{{ $sale->notes }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <h3>Rincian Produk Dipesan</h3>
                </div>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="r">Jumlah</th>
                                <th class="r">Harga Satuan</th>
                                <th class="r">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $item)
                                <tr>
                                    <td><strong>{{ $item->product ? $item->product->name : 'Produk Tahu' }}</strong></td>
                                    <td class="r">{{ number_format($item->qty, 0, ',', '.') }} {{ $item->product ? $item->product->unit : '' }}</td>
                                    <td class="r">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="r"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="r">Total Pembayaran</td>
                                <td class="r" style="font-size: 15px; color: #9e7b24;">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-head">
                    <h3>Pelacakan Status Pesanan</h3>
                    <a href="{{ route('pelanggan.track', $sale->id) }}" style="font-size: 12px; font-weight: 700; color: #9e7b24; text-decoration: none;">
                        Buka Lacak Pengiriman →
                    </a>
                </div>
                <div class="card-body">
                    @if($sale->shipping_status === 'waiting')
                        <div class="notice-box warn">
                            Pesanan belum diproses untuk pengiriman. Menunggu konfirmasi dari Admin Pabrik Tahu ADR.
                        </div>
                    @elseif(in_array($sale->shipping_status, ['confirmed', 'packing'], true) && $sale->payment_status !== 'paid')
                        <div class="notice-box warn">
                            Pesanan telah dikonfirmasi Admin dan sedang menunggu pembayaran Anda. Pengemasan/penyiapan akan diproses setelah pembayaran lunas.
                        </div>
                    @endif

                    @if(!$sale->is_pickup && ($sale->courier_name || $sale->courier_phone || $sale->shipping_notes))
                        <div class="notice-box info">
                            <div style="font-weight: 800; margin-bottom: 4px;">Informasi Kurir</div>
                            @if($sale->courier_name)
                                <div>Kurir: <strong>{{ $sale->courier_name }}</strong></div>
                            @endif
                            @if($sale->courier_phone)
                                <div>No. Telepon Kurir: <strong>{{ $sale->courier_phone }}</strong></div>
                            @endif
                            @if($sale->shipping_notes)
                                <div style="margin-top: 4px;">Catatan Pengiriman: {{ $sale->shipping_notes }}</div>
                            @endif
                        </div>
                    @endif

                    <div class="timeline">
                        @foreach($statusHistory as $step)
                            @php
                                $dotClass = '';
                                if ($step['status'] === 'delivered') {
                                    $dotClass = 'done';
                                } elseif (in_array($step['status'], ['cancelled', 'rejected'], true)) {
                                    $dotClass = 'bad';
                                }
                            @endphp
                            <div class="tl-item">
                                <div class="tl-dot {{ $dotClass }}"></div>
                                <div class="tl-title">{{ $step['title'] }}</div>
                                <div class="tl-desc">{{ $step['description'] }}</div>
                                @if(!empty($step['time']))
                                    <div class="tl-time">{{ $step['time']->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-head">
                    <h3>Pembayaran &amp; Aksi</h3>
                </div>
                <div class="card-body">
                    @if($sale->payment_status === 'paid')
                        <div class="notice-box ok">
                            <strong>Pembayaran Lunas</strong>
                            @if($sale->bank_code)
                                — Transfer Bank {{ $sale->bank_code }} VA
                            @endif
                            @if($sale->paid_at)
                                <div style="font-size: 11.5px; margin-top: 2px;">Dibayar pada {{ $sale->paid_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</div>
                            @endif
                        </div>
                    @elseif($sale->shipping_status === 'waiting')
                        <div class="notice-box warn">
                            Pembayaran Virtual Account dapat dibuat setelah pesanan dikonfirmasi oleh Admin.
                        </div>
                    @elseif(!in_array($sale->shipping_status, ['cancelled', 'rejected'], true))
                        <form method="POST" action="{{ route('pelanggan.pay', $sale->id) }}">
                            @csrf
                            @if(!empty($sale->bank_code))
                                <input type="hidden" name="bank_code" value="{{ $sale->bank_code }}">
                                <div class="notice-box info" style="margin-bottom: 10px;">
                                    Bank Pembayaran: <strong>{{ $banks[$sale->bank_code] ?? ($sale->bank_code . ' Virtual Account') }}</strong>
                                </div>
                            @else
                                <label for="bank_code" style="display:block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; color: #4a3728;">
                                    Pilih Bank Virtual Account
                                </label>
                                <select name="bank_code" id="bank_code" class="f-input" required>
                                    @foreach($banks as $code => $label)
                                        <option value="{{ $code }}" {{ $code === 'BCA' ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            <button type="submit" class="btn-block btn-gold" style="margin-bottom: 10px;">
                                {{ $sale->payment_gateway_ref ? 'Lihat / Perbarui Virtual Account' : 'Bayar via Virtual Account' }}
                            </button>
                        </form>

                        @if($sale->payment_gateway_ref)
                            <a href="{{ route('pelanggan.payment', $sale->id) }}" class="btn-block btn-dark" style="margin-bottom: 10px;">
                                Buka Halaman Pembayaran VA
                            </a>
                        @endif
                    @endif

                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 4px;">
                        <a href="{{ route('pelanggan.track', $sale->id) }}" class="btn-block btn-dark">
                            Lacak Pengiriman
                        </a>
                        <a href="{{ route('pelanggan.invoicePdf', $sale->id) }}" class="btn-block btn-outline-block">
                            ⬇ Unduh Invoice PDF
                        </a>

                        @if(!in_array($sale->shipping_status, ['shipping', 'delivered', 'cancelled', 'rejected'], true))
                            <form method="POST" action="{{ route('pelanggan.cancelOrder', $sale->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan {{ $sale->invoice_no }}?');">
                                @csrf
                                <button type="submit" class="btn-block btn-danger-outline">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
