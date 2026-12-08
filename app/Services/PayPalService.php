<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentSetting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Minimal PayPal REST (Orders v2) client. PayPal is used for USD only.
 */
class PayPalService
{
    protected PaymentSetting $settings;

    public function __construct(PaymentSetting $settings)
    {
        $this->settings = $settings;
    }

    protected function baseUrl(): string
    {
        return $this->settings->paypal_mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    protected function token(): string
    {
        $res = Http::asForm()
            ->withBasicAuth($this->settings->paypal_client_id, $this->settings->paypal_client_secret)
            ->post($this->baseUrl() . '/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        if (!$res->successful() || !$res->json('access_token')) {
            throw new RuntimeException('PayPal authentication failed. Check the client ID / secret and mode.');
        }

        return $res->json('access_token');
    }

    protected function client()
    {
        return Http::withToken($this->token())->acceptJson();
    }

    public function createOrder(Payment $payment): array
    {
        $res = $this->client()->post($this->baseUrl() . '/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => $payment->reference,
                'custom_id' => $payment->reference,
                'description' => substr($payment->purpose ?: 'Publication fee', 0, 127),
                'amount' => [
                    'currency_code' => 'USD',
                    'value' => number_format((float) $payment->amount, 2, '.', ''),
                ],
            ]],
        ]);

        if (!$res->successful()) {
            throw new RuntimeException('Could not create PayPal order.');
        }

        return $res->json();
    }

    public function captureOrder(string $orderId): array
    {
        $res = $this->client()->withBody('{}', 'application/json')
            ->post($this->baseUrl() . '/v2/checkout/orders/' . urlencode($orderId) . '/capture');

        // Already captured (e.g. retried request) – fall back to reading the order.
        if ($res->status() === 422) {
            return $this->getOrder($orderId);
        }

        if (!$res->successful()) {
            throw new RuntimeException('PayPal capture failed.');
        }

        return $res->json();
    }

    public function getOrder(string $orderId): array
    {
        $res = $this->client()->get($this->baseUrl() . '/v2/checkout/orders/' . urlencode($orderId));

        if (!$res->successful()) {
            throw new RuntimeException('Could not fetch PayPal order.');
        }

        return $res->json();
    }

    /**
     * Returns the completed capture for the order if it matches the payment, else null.
     */
    public function completedCapture(array $order, Payment $payment): ?array
    {
        if (($order['status'] ?? null) !== 'COMPLETED') {
            return null;
        }

        $capture = $order['purchase_units'][0]['payments']['captures'][0] ?? null;
        if (!$capture || ($capture['status'] ?? null) !== 'COMPLETED') {
            return null;
        }

        $amountOk = ($capture['amount']['currency_code'] ?? null) === 'USD'
            && abs((float) ($capture['amount']['value'] ?? 0) - (float) $payment->amount) < 0.01;

        return $amountOk ? $capture : null;
    }
}
