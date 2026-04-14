<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

class PakasirGateway
{
    public function createQrisPayment(Order $order, Payment $payment): array
    {
        $reference = 'PKS-'.now()->format('YmdHis').'-'.$payment->id;
        $invoiceId = 'INV-'.$payment->payment_code;
        $expiresAt = Date::now()->addMinutes((int) config('services.pakasir.stub_expiry_minutes', 15));
        $qrPayload = "STUB|{$payment->payment_code}|{$order->total_amount}|{$reference}";

        return [
            'provider_reference' => $reference,
            'provider_invoice_id' => $invoiceId,
            'provider_qr_string' => $this->buildStubQrDataUri($payment->payment_code, $order->total_amount, $reference),
            'payment_url' => null,
            'expired_at' => $expiresAt,
            'raw_payload' => [
                'mode' => 'stub',
                'invoice_id' => $invoiceId,
                'reference' => $reference,
                'qr_payload' => $qrPayload,
                'expired_at' => $expiresAt->toIso8601String(),
            ],
        ];
    }

    public function fetchPaymentStatus(Payment $payment): array
    {
        if ($payment->status === Payment::STATUS_PENDING && $payment->expired_at && now()->greaterThanOrEqualTo($payment->expired_at)) {
            return [
                'status' => Payment::STATUS_EXPIRED,
                'provider_reference' => $payment->provider_reference,
                'event_id' => 'stub-expire-'.$payment->id,
            ];
        }

        return [
            'status' => $payment->status,
            'provider_reference' => $payment->provider_reference,
            'event_id' => null,
        ];
    }

    public function verifyWebhook(Request $request): bool
    {
        $signature = (string) $request->header('X-Pakasir-Signature', '');
        $secret = (string) config('services.pakasir.webhook_secret', 'pakasir-stub-secret');
        $payload = $request->getContent();

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }

    private function buildStubQrDataUri(string $paymentCode, int $amount, string $reference): string
    {
        $labelTop = htmlspecialchars($paymentCode, ENT_QUOTES);
        $labelBottom = htmlspecialchars($reference, ENT_QUOTES);
        $amountLabel = 'Rp'.number_format($amount, 0, ',', '.');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="420" height="540" viewBox="0 0 420 540">
  <rect width="420" height="540" rx="32" fill="#ffffff"/>
  <rect x="24" y="24" width="372" height="372" rx="24" fill="#f8fafc" stroke="#e2e8f0"/>
  <rect x="48" y="48" width="72" height="72" fill="#111827"/>
  <rect x="60" y="60" width="48" height="48" fill="#fff"/>
  <rect x="72" y="72" width="24" height="24" fill="#111827"/>
  <rect x="300" y="48" width="72" height="72" fill="#111827"/>
  <rect x="312" y="60" width="48" height="48" fill="#fff"/>
  <rect x="324" y="72" width="24" height="24" fill="#111827"/>
  <rect x="48" y="300" width="72" height="72" fill="#111827"/>
  <rect x="60" y="312" width="48" height="48" fill="#fff"/>
  <rect x="72" y="324" width="24" height="24" fill="#111827"/>
  <g fill="#111827">
    <rect x="156" y="60" width="18" height="18"/>
    <rect x="186" y="60" width="18" height="18"/>
    <rect x="216" y="60" width="18" height="18"/>
    <rect x="246" y="60" width="18" height="18"/>
    <rect x="156" y="90" width="18" height="18"/>
    <rect x="216" y="90" width="18" height="18"/>
    <rect x="246" y="90" width="18" height="18"/>
    <rect x="156" y="120" width="18" height="18"/>
    <rect x="186" y="120" width="18" height="18"/>
    <rect x="246" y="120" width="18" height="18"/>
    <rect x="156" y="168" width="18" height="18"/>
    <rect x="186" y="168" width="18" height="18"/>
    <rect x="216" y="168" width="18" height="18"/>
    <rect x="246" y="168" width="18" height="18"/>
    <rect x="276" y="168" width="18" height="18"/>
    <rect x="156" y="198" width="18" height="18"/>
    <rect x="216" y="198" width="18" height="18"/>
    <rect x="276" y="198" width="18" height="18"/>
    <rect x="156" y="228" width="18" height="18"/>
    <rect x="186" y="228" width="18" height="18"/>
    <rect x="246" y="228" width="18" height="18"/>
    <rect x="276" y="228" width="18" height="18"/>
    <rect x="306" y="228" width="18" height="18"/>
    <rect x="156" y="258" width="18" height="18"/>
    <rect x="216" y="258" width="18" height="18"/>
    <rect x="246" y="258" width="18" height="18"/>
    <rect x="306" y="258" width="18" height="18"/>
    <rect x="156" y="288" width="18" height="18"/>
    <rect x="186" y="288" width="18" height="18"/>
    <rect x="216" y="288" width="18" height="18"/>
    <rect x="276" y="288" width="18" height="18"/>
    <rect x="306" y="288" width="18" height="18"/>
    <rect x="336" y="288" width="18" height="18"/>
    <rect x="156" y="318" width="18" height="18"/>
    <rect x="216" y="318" width="18" height="18"/>
    <rect x="246" y="318" width="18" height="18"/>
    <rect x="276" y="318" width="18" height="18"/>
    <rect x="306" y="318" width="18" height="18"/>
    <rect x="336" y="318" width="18" height="18"/>
  </g>
  <text x="210" y="432" text-anchor="middle" font-size="28" font-weight="700" fill="#111827">SIMULASI QRIS</text>
  <text x="210" y="468" text-anchor="middle" font-size="20" font-weight="600" fill="#16a34a">{$amountLabel}</text>
  <text x="210" y="496" text-anchor="middle" font-size="16" fill="#475569">{$labelTop}</text>
  <text x="210" y="520" text-anchor="middle" font-size="14" fill="#64748b">{$labelBottom}</text>
</svg>
SVG;

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
