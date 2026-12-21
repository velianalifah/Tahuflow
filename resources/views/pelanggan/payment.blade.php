@extends('layouts.pelanggan')

@section('title', 'Pembayaran Transfer Bank — TahuFlow')
@section('page-eyebrow', 'Pembayaran Pesanan')
@section('page-title', 'Transfer Bank Virtual Account')

@section('topbar-actions')
    <a href="{{ route('pelanggan.orderDetail', $sale->id) }}" class="btn-back">← Detail Pesanan</a>
@endsection

@push('pelanggan-styles')
<style>
    .pg-wrap { max-width: 780px; width: 100%; margin: 0 auto; }
    .pg-card { background: var(--white); border: 1px solid var(--border); border-radius: 14px; padding: 26px; box-shadow: 0 8px 24px rgba(0,0,0,0.04); }
    .va-box { background: #3b2718; color: #fff; border-radius: 12px; padding: 20px 22px; margin: 18px 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; }
    .va-num-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 6px; }
    .va-num { font-family: monospace; font-size: 22px; font-weight: 800; letter-spacing: 1px; color: var(--yellow); word-break: break-all; }
    .btn-copy-va {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 11px; border-radius: 7px;
        background: rgba(235, 210, 130, 0.16); border: 1px solid rgba(235, 210, 130, 0.55);
        color: #ebd282; font-size: 12px; font-weight: 700; font-family: inherit;
        cursor: pointer; transition: background .15s, color .15s, border-color .15s;
    }
    .btn-copy-va:hover { background: #ebd282; color: #3b2718; border-color: #ebd282; }
    .btn-copy-va.copied { background: #16a34a; color: #ffffff; border-color: #16a34a; }
    .btn-pay { padding: 10px 16px; border-radius: 8px; border: none; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-pay.success { background: #16a34a; color: #fff; }
    .btn-pay.success:hover { background: #15803d; }
    .btn-pay.fail { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
    .btn-pay.fail:hover { background: #fecaca; }
    .btn-pay.warn { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
</style>
@endpush

@section('pelanggan-content')
    <div class="pg-wrap">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="pg-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                <div>
                    <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted);">Invoice Pesanan</span>
                    <h3 style="font-size: 20px; font-weight: 800; margin-top: 2px;">{{ $sale->invoice_no }}</h3>
                    <p style="font-size: 12.5px; color: var(--muted); margin-top: 2px;">
                        Ref Gateway: <span style="font-family: monospace;">{{ $sale->payment_gateway_ref ?? '-' }}</span>
                    </p>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted);">Total Tagihan</span>
                    <div style="font-size: 24px; font-weight: 800; color: #9e7b24;">Rp {{ number_format($sale->total, 0, ',', '.') }}</div>
                </div>
            </div>

            @if($sale->payment_gateway_ref)
                <div class="va-box">
                    <div>
                        <div style="font-size: 11.5px; color: rgba(255,255,255,0.65);">
                            Kanal Pembayaran: {{ $banks[$sale->bank_code] ?? ($sale->bank_code . ' Virtual Account') }}
                        </div>
                        <div class="va-num-row">
                            <div class="va-num" id="vaNumberText">{{ $sale->va_number }}</div>
                            @if($sale->va_number)
                                <button type="button" class="btn-copy-va" id="copyVaBtn" onclick="copyVaNumber()" aria-label="Salin Nomor Virtual Account">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                    </svg>
                                    <span id="copyVaLabel">Salin</span>
                                </button>
                            @endif
                        </div>
                        @if($sale->bank_code === 'MANDIRI')
                            <div style="font-size: 11px; color: rgba(235,210,130,0.9); margin-top: 3px;">
                                Format Mandiri Bill: Biller Code - Bill Key
                            </div>
                        @endif
                    </div>
                    <div>
                        <span class="badge-status {{ $sale->payment_status ?: 'unpaid' }}" style="font-size: 12.5px; padding: 6px 12px;">
                            {{ $sale->payment_label }}
                        </span>
                    </div>
                </div>
            @else
                <div style="margin: 18px 0; padding: 16px; border-radius: 10px; background: var(--yellow-bg); border: 1px solid #ebd282; font-size: 13px; color: #4a3728;">
                    Transaksi Virtual Account belum dibuat untuk pesanan ini. Silakan pilih bank melalui halaman Detail Pesanan setelah pesanan dikonfirmasi Admin.
                </div>
            @endif

            <h4 style="font-size: 13px; font-weight: 700; margin-bottom: 10px;">Rincian Produk Dipesan</h4>
            <div style="border: 1px solid var(--border); border-radius: 8px; padding: 12px 14px; margin-bottom: 18px; font-size: 13px;">
                @foreach($sale->items as $it)
                    <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                        <span>{{ $it->product ? $it->product->name : 'Produk Tahu' }} × {{ number_format($it->qty, 0, ',', '.') }} {{ $it->product ? $it->product->unit : '' }}</span>
                        <strong>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>

            @if($sale->payment_status === 'paid')
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('pelanggan.invoicePdf', $sale->id) }}" class="btn-pay success">⬇ Unduh Invoice PDF</a>
                    <a href="{{ route('pelanggan.orderDetail', $sale->id) }}" class="btn-back" style="padding: 10px 16px;">Kembali ke Detail Pesanan →</a>
                </div>
            @elseif($isMidtransConfigured && $sale->payment_gateway_ref && !in_array($sale->shipping_status, ['cancelled', 'rejected'], true))
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                    <span style="font-size: 12px; color: var(--muted);" id="paymentAutoSyncHint">
                        Status pembayaran diperiksa otomatis...
                    </span>
                    <form method="POST" action="{{ route('pelanggan.checkPaymentStatus', $sale->id) }}">
                        @csrf
                        <button type="submit" class="btn-pay success">Cek Status Pembayaran</button>
                    </form>
                </div>
            @elseif(!$isMidtransConfigured && $gatewayMode === 'sandbox' && $sale->payment_gateway_ref && !in_array($sale->shipping_status, ['cancelled', 'rejected'], true))
                <div style="background: var(--yellow-bg); border: 1px solid rgba(235,210,130,0.65); border-radius: 10px; padding: 16px;">
                    <strong style="font-size: 13px; display: block; margin-bottom: 5px; color: #3b2718;">
                        Pengujian Callback Gateway (Mode Sandbox — Bukan Pembayaran Nyata)
                    </strong>
                    <p style="font-size: 12px; color: #4b5563; margin-bottom: 12px; line-height: 1.5;">
                        Kredensial gateway produksi belum dikonfigurasi. Panel di bawah mengirim webhook HMAC-SHA256 sandbox untuk menguji pembaruan status pembayaran (`settlement`, `failed`, `expired`) tanpa transaksi dana sungguhan.
                    </p>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <form method="POST" action="{{ route('pelanggan.simulatePayment', $sale->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="settlement">
                            <button type="submit" class="btn-pay success">Uji Webhook: Lunas (Settlement)</button>
                        </form>
                        <form method="POST" action="{{ route('pelanggan.simulatePayment', $sale->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="failed">
                            <button type="submit" class="btn-pay fail">Uji Webhook: Gagal</button>
                        </form>
                        <form method="POST" action="{{ route('pelanggan.simulatePayment', $sale->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="expired">
                            <button type="submit" class="btn-pay warn">Uji Webhook: Kedaluwarsa</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('pelanggan-scripts')
<script>
@if($isMidtransConfigured && $sale->payment_gateway_ref && $sale->payment_status !== 'paid' && !in_array($sale->shipping_status, ['cancelled', 'rejected'], true))
(function () {
    const statusUrl = @json(route('pelanggan.checkPaymentStatusJson', $sale->id));
    let checking = false;

    async function pollPaymentStatus() {
        if (checking) return;
        checking = true;
        try {
            const res = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.payment_status && data.payment_status !== @json($sale->payment_status ?: 'unpaid')) {
                window.location.reload();
            }
        } catch (e) {
            // Ignore transient network errors during background polling
        } finally {
            checking = false;
        }
    }

    setInterval(pollPaymentStatus, 5000);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) pollPaymentStatus();
    });
    window.addEventListener('focus', pollPaymentStatus);
})();
@endif

function copyVaNumber() {
    const vaEl = document.getElementById('vaNumberText');
    const btn = document.getElementById('copyVaBtn');
    const lbl = document.getElementById('copyVaLabel');
    if (!vaEl || !btn || !lbl) return;

    const text = vaEl.innerText.trim();
    if (!text) return;

    function markCopied() {
        btn.classList.add('copied');
        lbl.innerText = 'Tersalin ✓';
        setTimeout(() => {
            btn.classList.remove('copied');
            lbl.innerText = 'Salin';
        }, 2000);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(markCopied).catch(() => fallbackCopy(text));
    } else {
        fallbackCopy(text);
    }

    function fallbackCopy(val) {
        const tmp = document.createElement('textarea');
        tmp.value = val;
        tmp.style.position = 'fixed';
        tmp.style.opacity = '0';
        document.body.appendChild(tmp);
        tmp.select();
        try {
            document.execCommand('copy');
            markCopied();
        } finally {
            document.body.removeChild(tmp);
        }
    }
}
</script>
@endpush
