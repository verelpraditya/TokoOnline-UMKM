<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PakasirGateway;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PakasirWebhookController extends Controller
{
    public function __invoke(Request $request, PakasirGateway $gateway, PaymentService $paymentService): JsonResponse
    {
        $signatureValid = $gateway->verifyWebhook($request);
        $payload = $request->all();
        $reference = (string) ($payload['reference'] ?? $payload['provider_reference'] ?? '');
        $status = (string) ($payload['status'] ?? '');

        $payment = Payment::query()->where('provider_reference', $reference)->first();

        if (! $payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        $paymentService->logEvent(
            $payment,
            'callback_received',
            'inbound',
            $payload,
            'Webhook payment diterima.',
            $signatureValid,
            200,
        );

        if (! $signatureValid) {
            return response()->json(['message' => 'Invalid signature.'], 422);
        }

        $paymentService->applyProviderStatus($payment, $status, $payload, true);

        return response()->json(['message' => 'Webhook processed.']);
    }
}
