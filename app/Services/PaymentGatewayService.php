<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Sale;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    public const SUPPORTED_BANKS = [
        'BCA'     => 'BCA Virtual Account',
        'BNI'     => 'BNI Virtual Account',
        'BRI'     => 'BRI Virtual Account',
        'MANDIRI' => 'Mandiri Bill (Virtual Account)',
    ];

    public function isMidtransConfigured(): bool
    {
        $secret = (string) config('tahuflow.payment_gateway_secret', '');
        $endpoint = (string) config('tahuflow.payment_gateway_endpoint', '');

        return str_contains(strtolower($endpoint), 'midtrans')
            || str_starts_with($secret, 'SB-Mid-server-')
            || str_starts_with($secret, 'Mid-server-');
    }

    /**
     * Generate deterministic HMAC-SHA256 signature for internal sandbox callbacks.
     */
    public function generateSignature(string $gatewayRef, string $invoiceNo, float $amount, string $status): string
    {
        $secret = config('tahuflow.payment_gateway_secret')
            ?: config('app.key')
            ?: 'tahuflow-sandbox-secret';
        $data = sprintf('%s|%s|%.2f|%s', $gatewayRef, $invoiceNo, $amount, $status);

        return hash_hmac('sha256', $data, $secret);
    }

    /**
     * Generate official Midtrans SHA512 notification signature key.
     */
    public function generateMidtransSignature(string $orderId, string $statusCode, string $grossAmount): string
    {
        $serverKey = (string) config('tahuflow.payment_gateway_secret', '');
        return hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
    }

    /**
     * Create a Bank Transfer / Virtual Account transaction via Midtrans Core API (if configured)
     * or internal Sandbox fallback when gateway credentials are not set.
     */
    public function createBankTransfer(Sale $sale, string $bankCode): Payment
    {
        $bankCode = strtoupper($bankCode);
        if (!array_key_exists($bankCode, self::SUPPORTED_BANKS)) {
            $bankCode = 'BCA';
        }

        if ($this->isMidtransConfigured()) {
            return $this->chargeMidtransVa($sale, $bankCode);
        }

        $prefixMap = [
            'BCA'     => '8801',
            'BNI'     => '8802',
            'BRI'     => '8803',
            'MANDIRI' => '8804',
        ];

        $gatewayRef = 'PG-ADR-' . strtoupper(Str::random(8));
        $vaNumber = $prefixMap[$bankCode] . str_pad((string) $sale->id, 6, '0', STR_PAD_LEFT) . rand(100, 999);

        $sale->update([
            'payment_gateway_ref' => $gatewayRef,
            'bank_code'           => $bankCode,
            'va_number'           => $vaNumber,
        ]);

        return Payment::create([
            'sale_id'           => $sale->id,
            'date'              => Carbon::today()->toDateString(),
            'amount'            => $sale->total,
            'method'            => 'transfer',
            'gateway_reference' => $gatewayRef,
            'bank_name'         => self::SUPPORTED_BANKS[$bankCode],
            'va_number'         => $vaNumber,
            'status'            => 'pending',
            'signature'         => $this->generateSignature($gatewayRef, $sale->invoice_no, (float) $sale->total, 'settlement'),
            'notes'             => 'Transaksi Sandbox Transfer Bank (' . $bankCode . ')',
        ]);
    }

    protected function midtransHttpClient(string $serverKey): PendingRequest
    {
        $client = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15);

        $caInfo = (string) ini_get('curl.cainfo');
        if ($caInfo !== '' && !file_exists($caInfo)) {
            $candidates = [
                'C:/laragon/etc/ssl/cacert.pem',
                'C:/laragon/bin/git/mingw64/etc/pki/ca-trust/extracted/pem/tls-ca-bundle.pem',
                'C:/laragon/bin/git/etc/pki/ca-trust/extracted/pem/tls-ca-bundle.pem',
            ];
            $foundBundle = null;
            foreach ($candidates as $candidate) {
                if (file_exists($candidate)) {
                    $foundBundle = $candidate;
                    break;
                }
            }
            if ($foundBundle !== null) {
                $client = $client->withOptions(['verify' => $foundBundle]);
            }
        }

        return $client;
    }

    /**
     * Charge Virtual Account transaction via Midtrans Core API (/v2/charge).
     */
    protected function chargeMidtransVa(Sale $sale, string $bankCode): Payment
    {
        $serverKey = (string) config('tahuflow.payment_gateway_secret', '');
        $endpoint = (string) (config('tahuflow.payment_gateway_endpoint') ?: 'https://api.sandbox.midtrans.com/v2/charge');
        $expiryHours = max(1, (int) config('tahuflow.payment_va_expiry_hours', 24));

        $sale->loadMissing(['customer', 'user', 'items.product']);

        // Use invoice_no on first charge; append short suffix when regenerating VA so Midtrans does not reject duplicate order_id
        $hasExistingOrder = Payment::where('sale_id', $sale->id)->exists();
        $midtransOrderId = $hasExistingOrder
            ? $sale->invoice_no . '-' . strtoupper(Str::random(4))
            : $sale->invoice_no;

        $grossAmount = (int) round((float) $sale->total);
        $customerName = $sale->customer?->name ?? $sale->user?->name ?? 'Pelanggan TahuFlow';
        $customerEmail = $sale->customer?->email ?? $sale->user?->email ?? 'pelanggan@tahuflow.local';
        $customerPhone = $sale->customer?->phone ?? $sale->user?->phone ?? '081234567890';

        $payload = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $customerName,
                'email'      => $customerEmail,
                'phone'      => $customerPhone,
            ],
            'custom_expiry' => [
                'expiry_duration' => $expiryHours,
                'unit'            => 'hour',
            ],
        ];

        if ($bankCode === 'MANDIRI') {
            $payload['payment_type'] = 'echannel';
            $payload['echannel'] = [
                'bill_info1' => 'Pembayaran TahuFlow',
                'bill_info2' => $sale->invoice_no,
            ];
        } else {
            $payload['payment_type'] = 'bank_transfer';
            $payload['bank_transfer'] = [
                'bank' => strtolower($bankCode),
            ];
        }

        $response = $this->midtransHttpClient($serverKey)
            ->asJson()
            ->post($endpoint, $payload);

        $body = $response->json() ?: [];
        $statusCode = (string) ($body['status_code'] ?? $response->status());

        if (!$response->successful() || !in_array($statusCode, ['200', '201'], true)) {
            $msg = $body['status_message'] ?? $response->body() ?: 'Gagal menghubungi Midtrans.';
            throw new \RuntimeException("Midtrans error ({$statusCode}): {$msg}");
        }

        if ($bankCode === 'MANDIRI') {
            $billerCode = (string) ($body['biller_code'] ?? '');
            $billKey = (string) ($body['bill_key'] ?? '');
            $vaNumber = trim($billerCode . ' - ' . $billKey, ' -');
        } else {
            $vaNumber = (string) ($body['va_numbers'][0]['va_number'] ?? $body['permata_va_number'] ?? '');
        }

        if ($vaNumber === '') {
            throw new \RuntimeException('Midtrans tidak mengembalikan nomor Virtual Account.');
        }

        $gatewayRef = (string) ($body['order_id'] ?? $midtransOrderId);

        $sale->update([
            'payment_gateway_ref' => $gatewayRef,
            'bank_code'           => $bankCode,
            'va_number'           => $vaNumber,
        ]);

        return Payment::create([
            'sale_id'           => $sale->id,
            'date'              => Carbon::today()->toDateString(),
            'amount'            => $sale->total,
            'method'            => 'transfer',
            'gateway_reference' => $gatewayRef,
            'bank_name'         => self::SUPPORTED_BANKS[$bankCode],
            'va_number'         => $vaNumber,
            'status'            => 'pending',
            'signature'         => (string) ($body['transaction_id'] ?? ''),
            'payload'           => json_encode($body),
            'notes'             => 'Midtrans VA (' . $bankCode . ') • Tx ID: ' . ($body['transaction_id'] ?? '-'),
        ]);
    }

    /**
     * Fetch live transaction status from Midtrans API (/v2/{order_id}/status) and sync locally.
     *
     * @return array{ok: bool, message: string, sale?: Sale}
     */
    public function syncMidtransStatus(Sale $sale): array
    {
        if (!$this->isMidtransConfigured()) {
            return ['ok' => false, 'message' => 'Midtrans belum dikonfigurasi pada environment.'];
        }

        $orderId = $sale->payment_gateway_ref ?: $sale->invoice_no;
        $serverKey = (string) config('tahuflow.payment_gateway_secret', '');
        $chargeUrl = (string) (config('tahuflow.payment_gateway_endpoint') ?: 'https://api.sandbox.midtrans.com/v2/charge');
        $baseUrl = preg_replace('#/v2/charge/?$#', '', $chargeUrl) ?: 'https://api.sandbox.midtrans.com';
        $statusUrl = rtrim($baseUrl, '/') . '/v2/' . urlencode($orderId) . '/status';

        $response = $this->midtransHttpClient($serverKey)
            ->get($statusUrl);

        $body = $response->json() ?: [];
        if (!$response->successful() || empty($body['transaction_status'])) {
            $msg = $body['status_message'] ?? 'Status transaksi belum tersedia di Midtrans.';
            return ['ok' => false, 'message' => $msg];
        }

        return $this->applyMidtransStatusUpdate($sale, $body);
    }

    /**
     * Validate and process Payment Gateway Webhook callback (supports Midtrans & internal sandbox format).
     *
     * @return array{ok: bool, already_processed?: bool, message: string, sale?: Sale}
     */
    public function handleWebhook(array $payload): array
    {
        // 1. Official Midtrans Webhook Payload
        if (isset($payload['order_id'], $payload['signature_key'], $payload['transaction_status'])) {
            return $this->handleMidtransWebhook($payload);
        }

        // 2. Internal Sandbox Webhook Payload
        $gatewayRef = (string) ($payload['gateway_reference'] ?? '');
        $invoiceNo  = (string) ($payload['invoice_no'] ?? '');
        $status     = (string) ($payload['status'] ?? '');
        $signature  = (string) ($payload['signature'] ?? '');

        if ($gatewayRef === '' || $invoiceNo === '' || $status === '' || $signature === '') {
            return ['ok' => false, 'message' => 'Payload callback tidak lengkap.'];
        }

        $sale = Sale::where('invoice_no', $invoiceNo)
            ->where('payment_gateway_ref', $gatewayRef)
            ->first();

        if (!$sale) {
            return ['ok' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        if (isset($payload['amount']) && round((float) $payload['amount'], 2) !== round((float) $sale->total, 2)) {
            return ['ok' => false, 'message' => 'Nominal pembayaran callback tidak sesuai dengan total tagihan.'];
        }

        $expectedSig = $this->generateSignature($gatewayRef, $sale->invoice_no, (float) $sale->total, $status);
        if (!hash_equals($expectedSig, $signature)) {
            return ['ok' => false, 'message' => 'Signature callback tidak valid.'];
        }

        return $this->persistPaymentOutcome($sale, $gatewayRef, $status, $payload);
    }

    /**
     * Validate official Midtrans webhook signature (SHA512) and apply payment status.
     *
     * @return array{ok: bool, already_processed?: bool, message: string, sale?: Sale}
     */
    protected function handleMidtransWebhook(array $payload): array
    {
        $orderId           = (string) ($payload['order_id'] ?? '');
        $statusCode        = (string) ($payload['status_code'] ?? '');
        $grossAmount       = (string) ($payload['gross_amount'] ?? '');
        $signatureKey      = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '' || $transactionStatus === '') {
            return ['ok' => false, 'message' => 'Payload notifikasi Midtrans tidak lengkap.'];
        }

        $expectedSig = $this->generateMidtransSignature($orderId, $statusCode, $grossAmount);
        if (!hash_equals($expectedSig, $signatureKey)) {
            return ['ok' => false, 'message' => 'Signature Midtrans tidak valid.'];
        }

        $sale = Sale::where('payment_gateway_ref', $orderId)
            ->orWhere('invoice_no', $orderId)
            ->first();

        if (!$sale) {
            return ['ok' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        if (round((float) $grossAmount, 2) !== round((float) $sale->total, 2)) {
            return ['ok' => false, 'message' => 'Nominal pembayaran Midtrans tidak sesuai dengan total tagihan.'];
        }

        return $this->applyMidtransStatusUpdate($sale, $payload);
    }

    /**
     * Map Midtrans transaction_status to internal payment outcome and persist idempotently.
     *
     * @return array{ok: bool, already_processed?: bool, message: string, sale?: Sale}
     */
    protected function applyMidtransStatusUpdate(Sale $sale, array $payload): array
    {
        $txStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $gatewayRef = (string) ($payload['order_id'] ?? $sale->payment_gateway_ref ?? $sale->invoice_no);

        if ($txStatus === 'pending') {
            return [
                'ok'                => true,
                'already_processed' => false,
                'message'           => 'Pembayaran masih menunggu transfer dari pelanggan.',
                'sale'              => $sale->fresh(),
            ];
        }

        $mappedStatus = match ($txStatus) {
            'settlement' => 'settlement',
            'capture'    => $fraudStatus === 'accept' ? 'settlement' : 'failed',
            'expire'     => 'expired',
            'cancel', 'deny', 'failure' => 'failed',
            default      => '',
        };

        if ($mappedStatus === '') {
            return ['ok' => false, 'message' => "Status transaksi Midtrans ({$txStatus}) tidak dikenali."];
        }

        return $this->persistPaymentOutcome($sale, $gatewayRef, $mappedStatus, $payload);
    }

    /**
     * Persist payment outcome inside a DB transaction with strict idempotency.
     *
     * @return array{ok: bool, already_processed?: bool, message: string, sale?: Sale}
     */
    protected function persistPaymentOutcome(Sale $sale, string $gatewayRef, string $status, array $payload): array
    {
        return DB::transaction(function () use ($sale, $gatewayRef, $status, $payload) {
            $lockedSale = Sale::lockForUpdate()->findOrFail($sale->id);

            $payment = Payment::where('sale_id', $lockedSale->id)
                ->where('gateway_reference', $gatewayRef)
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if (!$payment) {
                $payment = Payment::where('sale_id', $lockedSale->id)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();
            }

            if ($lockedSale->payment_status === 'paid') {
                return [
                    'ok'                => true,
                    'already_processed' => true,
                    'message'           => 'Pembayaran sudah terverifikasi lunas sebelumnya.',
                    'sale'              => $lockedSale->fresh(),
                ];
            }

            if ($payment && $payment->status === $status && $status !== 'pending') {
                return [
                    'ok'                => true,
                    'already_processed' => true,
                    'message'           => "Callback status {$status} sudah diproses sebelumnya.",
                    'sale'              => $lockedSale->fresh(),
                ];
            }

            $now = Carbon::now();

            if ($status === 'settlement') {
                if ($payment) {
                    $payment->update([
                        'status'  => 'settlement',
                        'paid_at' => $now,
                        'payload' => json_encode($payload),
                    ]);
                }

                $lockedSale->update([
                    'payment_status' => 'paid',
                    'paid_amount'    => $lockedSale->total,
                    'paid_at'        => $now,
                    'status'         => $lockedSale->shipping_status === 'delivered' ? 'completed' : 'paid',
                ]);

                return [
                    'ok'                => true,
                    'already_processed' => false,
                    'message'           => 'Pembayaran Transfer Bank berhasil diverifikasi.',
                    'sale'              => $lockedSale->fresh(),
                ];
            }

            if (in_array($status, ['failed', 'expired'], true)) {
                if ($payment) {
                    $payment->update([
                        'status'  => $status,
                        'payload' => json_encode($payload),
                    ]);
                }

                $lockedSale->update([
                    'payment_status' => $status,
                ]);

                return [
                    'ok'                => true,
                    'already_processed' => false,
                    'message'           => "Status pembayaran diperbarui menjadi {$status}.",
                    'sale'              => $lockedSale->fresh(),
                ];
            }

            return ['ok' => false, 'message' => 'Status webhook tidak dikenali.'];
        });
    }
}
