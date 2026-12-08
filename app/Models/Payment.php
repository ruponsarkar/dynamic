<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    protected $table = 'payments';
    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'tax_percent' => 'float',
        'paid_at' => 'datetime',
    ];

    const METHODS = ['paypal' => 'PayPal', 'razorpay' => 'Razorpay', 'qr' => 'UPI / QR', 'bank' => 'Bank Transfer'];

    const STATUSES = [
        'created' => 'Initiated',
        'paid' => 'Paid',
        'failed' => 'Failed',
        'pending_verification' => 'Pending Verification',
        'rejected' => 'Rejected',
    ];

    public static function newReference(): string
    {
        do {
            $ref = 'GSP' . now()->format('ymd') . strtoupper(Str::random(8));
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public function journal()
    {
        return $this->belongsTo(journal::class, 'j_id', 'j_id');
    }

    public function markPaid(string $gatewayPaymentId = null, $response = null): void
    {
        $this->update([
            'status' => 'paid',
            'gateway_payment_id' => $gatewayPaymentId ?? $this->gateway_payment_id,
            'gateway_response' => $response ? json_encode($response) : $this->gateway_response,
            'paid_at' => now(),
        ]);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadge(): string
    {
        return [
            'paid' => 'success',
            'pending_verification' => 'warning',
            'failed' => 'danger',
            'rejected' => 'danger',
        ][$this->status] ?? 'secondary';
    }
}
