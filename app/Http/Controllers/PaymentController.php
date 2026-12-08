<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Services\PayPalService;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentController extends Controller
{
    public function index()
    {
        $settings = PaymentSetting::current();

        return view('payment', ['settings' => $settings]);
    }

    /**
     * Validates the payer details shared by every method and creates the payment.
     * The amount is never taken from the request: it comes from the selected fee
     * option, plus the method's tax.
     */
    protected function createPayment(Request $request, PaymentSetting $settings, string $method, array $currencies): Payment
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'j_id' => 'nullable|integer',
            'manuscript_id' => 'nullable|string|max:100',
            'currency' => ['required', Rule::in($currencies)],
            'option' => 'required|integer|min:0',
        ], ['option.required' => 'Please select the fee you are paying.']);

        $quote = $settings->quote((int) $data['option'], $data['currency'], $method);
        if (!$quote) {
            throw ValidationException::withMessages([
                'option' => 'The selected fee is not available in ' . $data['currency'] . '.',
            ]);
        }

        unset($data['option']);

        return Payment::create(array_merge($data, [
            'reference' => Payment::newReference(),
            'method' => $method,
            'status' => 'created',
            'purpose' => $quote['label'],
            'base_amount' => $quote['base_amount'],
            'tax_percent' => $quote['tax_percent'],
            'tax_amount' => $quote['tax_amount'],
            'amount' => $quote['amount'],
        ]));
    }

    // ---------------------------------------------------------------- Razorpay

    public function razorpayOrder(Request $request)
    {
        $settings = PaymentSetting::current();
        abort_unless($settings->razorpayReady(), 404);

        $payment = $this->createPayment($request, $settings, 'razorpay', $settings->razorpayCurrencies());

        try {
            $order = (new RazorpayService($settings))->createOrder($payment);
        } catch (Throwable $e) {
            Log::error('Razorpay order failed', ['ref' => $payment->reference, 'error' => $e->getMessage()]);
            $payment->update(['status' => 'failed', 'admin_note' => $e->getMessage()]);

            return response()->json(['message' => 'Unable to start Razorpay payment. Please try another method.'], 422);
        }

        $payment->update(['gateway_order_id' => $order['id']]);

        return response()->json([
            'reference' => $payment->reference,
            'key' => $settings->razorpay_key_id,
            'order_id' => $order['id'],
            'amount' => $order['amount'],
            'currency' => $order['currency'],
            'name' => $settings->razorpay_display_name ?: config('app.name'),
            'description' => $payment->purpose ?: 'Publication fee',
            'prefill' => ['name' => $payment->name, 'email' => $payment->email, 'contact' => $payment->phone],
        ]);
    }

    public function razorpayVerify(Request $request)
    {
        $settings = PaymentSetting::current();
        $data = $request->validate([
            'reference' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $payment = Payment::where('reference', $data['reference'])
            ->where('method', 'razorpay')
            ->where('gateway_order_id', $data['razorpay_order_id'])
            ->firstOrFail();

        $service = new RazorpayService($settings);
        if (!$service->verifySignature($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'])) {
            $payment->update(['status' => 'failed', 'admin_note' => 'Signature verification failed']);

            return response()->json(['message' => 'Payment verification failed.'], 422);
        }

        if ($payment->status !== 'paid') {
            $payment->markPaid($data['razorpay_payment_id'], $data);
        }

        return response()->json(['redirect' => url('payment/status/' . $payment->reference)]);
    }

    // ------------------------------------------------------------------ PayPal

    public function paypalOrder(Request $request)
    {
        $settings = PaymentSetting::current();
        abort_unless($settings->paypalReady(), 404);

        $payment = $this->createPayment($request, $settings, 'paypal', ['USD']);

        try {
            $order = (new PayPalService($settings))->createOrder($payment);
        } catch (Throwable $e) {
            Log::error('PayPal order failed', ['ref' => $payment->reference, 'error' => $e->getMessage()]);
            $payment->update(['status' => 'failed', 'admin_note' => $e->getMessage()]);

            return response()->json(['message' => 'Unable to start PayPal payment. Please try another method.'], 422);
        }

        $payment->update(['gateway_order_id' => $order['id']]);

        return response()->json(['id' => $order['id'], 'reference' => $payment->reference]);
    }

    public function paypalCapture(Request $request)
    {
        $settings = PaymentSetting::current();
        $data = $request->validate(['order_id' => 'required|string']);

        $payment = Payment::where('method', 'paypal')
            ->where('gateway_order_id', $data['order_id'])
            ->firstOrFail();

        if ($payment->status !== 'paid') {
            try {
                $service = new PayPalService($settings);
                $order = $service->captureOrder($data['order_id']);
                $capture = $service->completedCapture($order, $payment);
            } catch (Throwable $e) {
                Log::error('PayPal capture failed', ['ref' => $payment->reference, 'error' => $e->getMessage()]);

                return response()->json(['message' => 'Payment could not be completed. If you were charged, contact us with reference ' . $payment->reference . '.'], 422);
            }

            if (!$capture) {
                $payment->update(['status' => 'failed', 'gateway_response' => json_encode($order)]);

                return response()->json(['message' => 'Payment was not completed by PayPal.'], 422);
            }

            $payment->markPaid($capture['id'], $order);
        }

        return response()->json(['redirect' => url('payment/status/' . $payment->reference)]);
    }

    // ------------------------------------------------------- QR / Bank (manual)

    public function manual(Request $request)
    {
        $settings = PaymentSetting::current();

        $methods = array_values(array_filter([
            $settings->qrReady() ? 'qr' : null,
            $settings->bankReady() ? 'bank' : null,
        ]));

        $request->validate([
            'method' => ['required', Rule::in($methods)],
            'transaction_ref' => 'required|string|max:100',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);
        // UPI (QR) only works in INR; bank transfers can be INR or USD (SWIFT).
        $currencies = $request->input('method') === 'qr' ? ['INR'] : ['INR', 'USD'];
        $payment = $this->createPayment($request, $settings, $request->input('method'), $currencies);

        $proof = null;
        if ($request->hasFile('proof')) {
            $proof = time() . '_' . bin2hex(random_bytes(6)) . '.' . $request->file('proof')->extension();
            $request->file('proof')->move(base_path('public/assets/payments/proofs'), $proof);
        }

        $payment->update([
            'status' => 'pending_verification',
            'transaction_ref' => $request->input('transaction_ref'),
            'proof_file' => $proof,
        ]);

        return redirect('payment/status/' . $payment->reference)
            ->with('message', 'Thank you! Your payment details were submitted and will be verified by our team.');
    }

    public function status($reference)
    {
        $payment = Payment::where('reference', $reference)->firstOrFail();

        return view('payment_status', ['payment' => $payment]);
    }
}
