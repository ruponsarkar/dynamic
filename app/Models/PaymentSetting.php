<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $table = 'payment_settings';
    protected $guarded = [];

    protected $casts = [
        'paypal_enabled' => 'boolean',
        'razorpay_enabled' => 'boolean',
        'razorpay_inr_enabled' => 'boolean',
        'razorpay_usd_enabled' => 'boolean',
        'qr_enabled' => 'boolean',
        'bank_enabled' => 'boolean',
        'paypal_client_secret' => 'encrypted',
        'razorpay_key_secret' => 'encrypted',
        'amount_options' => 'array',
        'paypal_tax_percent' => 'float',
        'razorpay_tax_percent' => 'float',
    ];

    /** The single settings row, created on first use. */
    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }

    public function paypalReady(): bool
    {
        return $this->paypal_enabled && $this->paypal_client_id && $this->paypal_client_secret;
    }

    public function razorpayReady(): bool
    {
        return $this->razorpay_enabled && $this->razorpay_key_id && $this->razorpay_key_secret
            && ($this->razorpay_inr_enabled || $this->razorpay_usd_enabled);
    }

    /** Currencies Razorpay is configured to accept. */
    public function razorpayCurrencies(): array
    {
        return array_values(array_filter([
            $this->razorpay_inr_enabled ? 'INR' : null,
            $this->razorpay_usd_enabled ? 'USD' : null,
        ]));
    }

    /** Fee options with at least one price, normalised to [label, inr|null, usd|null]. */
    public function amountOptions(): array
    {
        $out = [];
        foreach ((array) $this->amount_options as $opt) {
            $label = trim($opt['label'] ?? '');
            $inr = is_numeric($opt['inr'] ?? null) && $opt['inr'] > 0 ? round((float) $opt['inr'], 2) : null;
            $usd = is_numeric($opt['usd'] ?? null) && $opt['usd'] > 0 ? round((float) $opt['usd'], 2) : null;
            if ($label !== '' && ($inr || $usd)) {
                $out[] = ['label' => $label, 'inr' => $inr, 'usd' => $usd];
            }
        }

        return $out;
    }

    /** Extra tax (percent) charged for a method; manual methods carry none. */
    public function taxPercent(string $method): float
    {
        return [
            'paypal' => (float) $this->paypal_tax_percent,
            'razorpay' => (float) $this->razorpay_tax_percent,
        ][$method] ?? 0.0;
    }

    /** Price breakdown for an option/currency/method, or null if the option has no price in that currency. */
    public function quote(int $optionIndex, string $currency, string $method): ?array
    {
        $opt = $this->amountOptions()[$optionIndex] ?? null;
        $base = $opt[strtolower($currency)] ?? null;
        if (!$opt || !$base) {
            return null;
        }

        $percent = $this->taxPercent($method);
        $tax = round($base * $percent / 100, 2);

        return [
            'label' => $opt['label'],
            'base_amount' => $base,
            'tax_percent' => $percent,
            'tax_amount' => $tax,
            'amount' => round($base + $tax, 2),
        ];
    }

    public function qrReady(): bool
    {
        return $this->qr_enabled && ($this->qr_image || $this->qr_upi_id);
    }

    public function bankReady(): bool
    {
        return $this->bank_enabled && $this->bank_account_number;
    }
}
