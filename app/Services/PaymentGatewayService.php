<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Sale;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    public const SUPPORTED_BANKS = [
        'BCA'     => 'BCA Virtual Account',
        'BNI'     => 'BNI Virtual Account',
        'BRI'     => 'BRI Virtual Account',
        'MANDIRI' => 'Mandiri Virtual Account',
    ];

    /**
     * Generate a deterministic HMAC-SHA256 signature for gateway callbacks.
     */
    public function generateSignature(string $gatewayRef, string $invoiceNo, float $amount, string $status): string
    {
        $secret = config('app.key') ?: 'tahuflow-sandbox-secret';
        $data = sprintf('%s|%s|%.2f|%s', $gatewayRef, $invoiceNo, $amount, $status);

        return hash_hmac('sha256', $data, $secret);
    }

    /**
     * Create or refresh a Sandbox Bank Transfer transaction for a sale.
     */
    public function createBankTransfer(Sale $sale, string $bankCode): Payment
    {
        $bankCode = strtoupper($bankCode);
        if (!array_key_exists($bankCode, self::SUPPORTED_BANKS)) {
            $bankCode = 'BCA';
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

    /**
     * Validate and process Payment Gateway Webhook callback.
     *
     * @return array{ok: bool, message: string, sale?: Sale}
     */
    public function handleWebhook(array $payload): array
    {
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

        $expectedSig = $this->generateSignature($gatewayRef, $sale->invoice_no, (float) $sale->total, $status);
        if (!hash_equals($expectedSig, $signature)) {
            return ['ok' => false, 'message' => 'Signature callback tidak valid.'];
        }

        return DB::transaction(function () use ($sale, $gatewayRef, $status, $signature, $payload) {
            $payment = Payment::where('sale_id', $sale->id)
                ->where('gateway_reference', $gatewayRef)
                ->latest('id')
                ->first();

            $now = Carbon::now();

            if ($status === 'settlement') {
                if ($payment) {
                    $payment->update([
                        'status'  => 'settlement',
                        'paid_at' => $now,
                        'payload' => json_encode($payload),
                    ]);
                }

                $sale->update([
                    'payment_status' => 'paid',
                    'paid_amount'    => $sale->total,
                    'paid_at'        => $now,
                    'status'         => $sale->shipping_status === 'delivered' ? 'completed' : 'paid',
                ]);

                return ['ok' => true, 'message' => 'Pembayaran Transfer Bank berhasil diverifikasi.', 'sale' => $sale->fresh()];
            }

            if (in_array($status, ['failed', 'expired'], true)) {
                if ($payment) {
                    $payment->update([
                        'status'  => $status,
                        'payload' => json_encode($payload),
                    ]);
                }

                $sale->update([
                    'payment_status' => $status,
                ]);

                return ['ok' => true, 'message' => "Status pembayaran diperbarui menjadi {$status}.", 'sale' => $sale->fresh()];
            }

            return ['ok' => false, 'message' => 'Status webhook tidak dikenali.'];
        });
    }
}
