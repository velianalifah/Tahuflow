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

    /**
     * Webhook/Callback endpoint for Sandbox Bank Transfer Payment Gateway.
     * Validates HMAC signature before updating payment and order status.
     */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'gateway_reference' => 'required|string',
            'invoice_no'        => 'required|string',
            'status'            => 'required|in:settlement,failed,expired',
            'signature'         => 'required|string',
        ]);

        $result = $this->gateway->handleWebhook($payload);

        if (!$result['ok']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 403);
        }

        return response()->json([
            'success'        => true,
            'message'        => $result['message'],
            'invoice_no'     => $result['sale']->invoice_no,
            'payment_status' => $result['sale']->payment_status,
        ]);
    }
}
