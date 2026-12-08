<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentSetting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Minimal Razorpay Orders API client. Supports INR and USD.
 * Note: USD requires International Payments to be enabled on the Razorpay account.
 */
class RazorpayService
{
    const BASE = 'https://api.razorpay.com/v1';

    protected PaymentSetting $settings;

    public function __construct(PaymentSetting $settings)
    {
        $this->settings = $settings;
    }

    protected function client()
    {
        return Http::withBasicAuth($this->settings->razorpay_key_id, $this->settings->razorpay_key_secret)
            ->acceptJson();
    }

    /** Amount in the smallest currency unit (paise / cents). */
    public static function minorUnits($amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    public function createOrder(Payment $payment): array
    {
        $res = $this->client()->post(self::BASE . '/orders', [
            'amount' => self::minorUnits($payment->amount),
            'currency' => $payment->currency,
            'receipt' => $payment->reference,
            'notes' => [
                'reference' => $payment->reference,
                'manuscript_id' => (string) $payment->manuscript_id,
                'email' => $payment->email,
            ],
        ]);

        if (!$res->successful() || !$res->json('id')) {
            $msg = $res->json('error.description') ?: 'Could not create Razorpay order.';
            throw new RuntimeException($msg);
        }

        return $res->json();
    }

    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->settings->razorpay_key_secret);

        return hash_equals($expected, $signature);
    }

    /** First captured payment for an order, if any. */
    public function capturedPaymentForOrder(string $orderId): ?array
    {
        $res = $this->client()->get(self::BASE . '/orders/' . urlencode($orderId) . '/payments');

        if (!$res->successful()) {
            throw new RuntimeException('Could not fetch Razorpay order payments.');
        }

        foreach ($res->json('items', []) as $item) {
            if (($item['status'] ?? null) === 'captured') {
                return $item;
            }
        }

        return null;
    }
}
