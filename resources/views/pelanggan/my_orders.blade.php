@extends('layouts.pelanggan')

@section('title', 'Riwayat Pesanan — TahuFlow')
@section('page-eyebrow', 'Daftar Transaksi')
@section('page-title', 'Riwayat Pesanan Saya')

@section('topbar-actions')
    <a href="{{ route('pelanggan.orderForm') }}" class="btn-primary-pelanggan">+ Buat Pesanan Baru</a>
@endsection

@push('pelanggan-styles')
<style>
    .card { background: var(--white); border: 1px solid var(--border); border-radius: 11px; overflow: hidden; }
    .card-head { padding: 16px 20px; border-bottom: 1px solid var(--border); background: #fdfaf5; }
    .card-head h3 { font-size: 14.5px; font-weight: 800; color: #3b2718; }
    .card-head p { font-size: 12px; color: var(--muted); margin-top: 2px; }

    .tbl-wrap { overflow-x: auto; }
    table.tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
    .tbl thead th { text-align: left; padding: 10px 14px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--muted); background: #f8f4ec; border-bottom: 1px solid var(--border); white-space: nowrap; }
    .tbl tbody td { padding: 13px 14px; border-bottom: 1px solid #efe8dc; color: #4a3728; vertical-align: middle; white-space: nowrap; }
    .tbl tbody tr:hover td { background: #fdf9ec; }

    .btn-action-sm {
        padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px;
        border: 1px solid var(--border); background: var(--white); text-decoration: none;
        color: var(--text); display: inline-flex; align-items: center; gap: 4px; cursor: pointer;
    }
    .btn-action-sm:hover { background: #f8f4ec; }
    .btn-action-sm.detail { background: var(--yellow); border-color: var(--yellow); color: #3b2718; font-weight: 700; }
    .btn-action-sm.detail:hover { background: var(--yellow-dark); }
    .btn-action-sm.pay { background: #3b2718; border-color: #3b2718; color: var(--yellow); font-weight: 700; }
    .btn-action-sm.cancel { color: #b91c1c; border-color: #fca5a5; }
    .btn-action-sm.cancel:hover { background: #fef2f2; }

    .pagination-wrap { padding: 14px 18px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; }
</style>
@endpush

@section('pelanggan-content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-head">
            <h3>Daftar Pesanan, Pembayaran &amp; Status Pengiriman</h3>
            <p>Klik tombol <strong>Detail</strong> untuk melihat rincian produk, pembayaran Virtual Account, pembatalan, invoice PDF, dan pelacakan status pengiriman.</p>
        </div>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Pengambilan</th>
                        <th>Total Pembayaran</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->invoice_no }}</strong></td>
                        <td>
                            <div>{{ \Carbon\Carbon::parse($order->date)->format('d M Y') }}</div>
                            @if($order->needed_date)
                                <div style="font-size: 11px; color: var(--muted);">Kebutuhan: {{ $order->needed_date->format('d M Y') }}</div>
                            @endif
                        </td>
                        <td>{{ $order->pickup_label }}</td>
                        <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                        <td>
                            <span class="badge-status {{ $order->payment_status ?: 'unpaid' }}">
                                {{ $order->payment_label }}
                            </span>
                            @if($order->refund_label)
                                <div style="font-size: 11px; color: #b45309; white-space: normal; max-width: 190px; margin-top: 3px;">
                                    {{ $order->refund_label }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge-status {{ $order->customer_shipping_badge_class }}">
                                {{ $order->customer_shipping_label }}
                            </span>
                            @if($order->rejection_reason && $order->shipping_status === 'rejected')
                                <div style="font-size: 11px; color: #b91c1c; white-space: normal; max-width: 180px; margin-top: 3px;">
                                    {{ $order->rejection_reason }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('pelanggan.orderDetail', $order->id) }}" class="btn-action-sm detail">Detail</a>
                            <a href="{{ route('pelanggan.track', $order->id) }}" class="btn-action-sm">Lacak</a>

                            @if($order->payment_status !== 'paid' && !in_array($order->shipping_status, ['waiting', 'cancelled', 'rejected'], true) && $order->payment_gateway_ref)
                                <a href="{{ route('pelanggan.payment', $order->id) }}" class="btn-action-sm pay">Bayar VA</a>
                            @endif

                            @if(!in_array($order->shipping_status, ['shipping', 'delivered', 'cancelled', 'rejected'], true))
                                <form method="POST" action="{{ route('pelanggan.cancelOrder', $order->id) }}" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan {{ $order->invoice_no }}?');">
                                    @csrf
                                    <button type="submit" class="btn-action-sm cancel">Batalkan</button>
                                </form>
                            @endif

                            <a href="{{ route('pelanggan.invoicePdf', $order->id) }}" class="btn-action-sm">PDF</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--muted);">
                            Belum ada pesanan. Klik "+ Buat Pesanan Baru" untuk memesan tahu segar Pabrik Tahu ADR.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $orders->links() }}</div>
    </div>
@endsection
