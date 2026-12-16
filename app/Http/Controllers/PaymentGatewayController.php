<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function __construct(
        protected PaymentGatewayService $gateway
    ) {}

    public function webhook(Request $request): JsonResponse
    {
        if ($request->has('order_id') && $request->has('signature_key')) {
            $payload = $request->validate([
                'order_id'           => 'required|string',
                'status_code'        => 'required|string',
                'gross_amount'       => 'required|string',
                'signature_key'      => 'required|string',
                'transaction_status' => 'required|string',
                'fraud_status'       => 'nullable|string',
            ]);
        } else {
            $payload = $request->validate([
                'gateway_reference' => 'required|string',
                'invoice_no'        => 'required|string',
                'status'            => 'required|in:settlement,failed,expired',
                'signature'         => 'required|string',
                'amount'            => 'nullable|numeric',
            ]);
        }

        $result = $this->gateway->handleWebhook($payload);

        if (!$result['ok']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 403);
        }

        return response()->json([
            'success'           => true,
            'already_processed' => (bool) ($result['already_processed'] ?? false),
            'message'           => $result['message'],
            'invoice_no'        => $result['sale']->invoice_no,
            'payment_status'    => $result['sale']->payment_status,
        ]);
    }
}
