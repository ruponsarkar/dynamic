<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Services\PayPalService;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class PaymentAdminController extends Controller
{
    public function settings()
    {
        return view('adminpanel.payment-settings', ['settings' => PaymentSetting::current()]);
    }

    public function saveSettings(Request $request)
    {
        $settings = PaymentSetting::current();

        $data = $request->validate([
            'instructions' => 'nullable|string|max:5000',
            'options' => 'nullable|array|max:50',
            'options.*.label' => 'nullable|string|max:150',
            'options.*.inr' => 'nullable|numeric|min:0|max:10000000',
            'options.*.usd' => 'nullable|numeric|min:0|max:10000000',

            'paypal_mode' => ['required', Rule::in(['sandbox', 'live'])],
            'paypal_client_id' => 'nullable|string|max:255',
            'paypal_client_secret' => 'nullable|string|max:255',
            'paypal_tax_percent' => 'nullable|numeric|min:0|max:100',

            'razorpay_key_id' => 'nullable|string|max:255',
            'razorpay_key_secret' => 'nullable|string|max:255',
            'razorpay_display_name' => 'nullable|string|max:255',
            'razorpay_tax_percent' => 'nullable|numeric|min:0|max:100',

            'qr_image' => 'nullable|image|max:2048',
            'qr_upi_id' => 'nullable|string|max:255',
            'qr_payee_name' => 'nullable|string|max:255',
            'qr_instructions' => 'nullable|string|max:5000',

            'bank_account_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_ifsc' => 'nullable|string|max:255',
            'bank_swift' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'bank_instructions' => 'nullable|string|max:5000',
        ]);

        foreach (['paypal_enabled', 'razorpay_enabled', 'razorpay_inr_enabled', 'razorpay_usd_enabled', 'qr_enabled', 'bank_enabled'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        // Fee options: a row that is partly filled must have a label and at least one price.
        $optionErrors = [];
        foreach ($data['options'] ?? [] as $i => $o) {
            $label = trim($o['label'] ?? '');
            $hasPrice = (is_numeric($o['inr'] ?? null) && $o['inr'] > 0) || (is_numeric($o['usd'] ?? null) && $o['usd'] > 0);
            $touched = $label !== '' || filled($o['inr'] ?? null) || filled($o['usd'] ?? null);
            if ($touched && $label === '') {
                $optionErrors["options.$i.label"] = 'Amount option row ' . ($i + 1) . ': enter a label.';
            } elseif ($touched && !$hasPrice) {
                $optionErrors["options.$i.inr"] = 'Amount option "' . $label . '": enter an INR and/or USD price greater than 0.';
            }
        }
        if ($optionErrors) {
            return redirect()->back()->withInput()->withErrors($optionErrors);
        }

        // Keep rows that have a label and at least one price, in the order given.
        $data['amount_options'] = collect($data['options'] ?? [])
            ->map(fn ($o) => [
                'label' => trim($o['label'] ?? ''),
                'inr' => is_numeric($o['inr'] ?? null) && $o['inr'] > 0 ? round((float) $o['inr'], 2) : null,
                'usd' => is_numeric($o['usd'] ?? null) && $o['usd'] > 0 ? round((float) $o['usd'], 2) : null,
            ])
            ->filter(fn ($o) => $o['label'] !== '' && ($o['inr'] || $o['usd']))
            ->values()
            ->all();
        unset($data['options']);

        $data['paypal_tax_percent'] = (float) ($data['paypal_tax_percent'] ?? 0);
        $data['razorpay_tax_percent'] = (float) ($data['razorpay_tax_percent'] ?? 0);

        // Secrets: a blank field keeps the stored value.
        foreach (['paypal_client_secret', 'razorpay_key_secret'] as $secret) {
            if (blank($data[$secret] ?? null)) {
                unset($data[$secret]);
            }
        }

        unset($data['qr_image']);
        if ($request->hasFile('qr_image')) {
            $file = 'qr_' . time() . '.' . $request->file('qr_image')->extension();
            $request->file('qr_image')->move(base_path('public/assets/payments'), $file);
            $data['qr_image'] = $file;
        }
        if ($request->boolean('remove_qr_image')) {
            $data['qr_image'] = null;
        }

        $settings->update($data);

        return redirect()->back()->with('message', 'Payment settings updated');
    }

    public function transactions(Request $request)
    {
        $query = Payment::with('journal')->orderBy('id', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('method')) {
            $query->where('method', $request->input('method'));
        }

        return view('adminpanel.payments', [
            'payments' => $query->paginate(50)->withQueryString(),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $data = $request->validate([
            'status' => ['required', Rule::in(['paid', 'rejected', 'pending_verification'])],
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $payment->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? $payment->admin_note,
            'paid_at' => $data['status'] === 'paid' ? ($payment->paid_at ?? now()) : null,
        ]);

        return redirect()->back()->with('message', 'Payment ' . $payment->reference . ' updated');
    }

    /** Re-check a gateway payment (e.g. payer closed the window before we confirmed it). */
    public function sync($id)
    {
        $payment = Payment::findOrFail($id);
        $settings = PaymentSetting::current();

        if (!$payment->gateway_order_id || !in_array($payment->method, ['paypal', 'razorpay'])) {
            return redirect()->back()->withErrors('Only gateway payments with an order ID can be synced.');
        }

        try {
            if ($payment->method === 'razorpay') {
                $captured = (new RazorpayService($settings))->capturedPaymentForOrder($payment->gateway_order_id);
                if ($captured) {
                    $payment->markPaid($captured['id'], $captured);
                }
            } else {
                $service = new PayPalService($settings);
                $order = $service->getOrder($payment->gateway_order_id);
                if (($order['status'] ?? null) === 'APPROVED') {
                    $order = $service->captureOrder($payment->gateway_order_id);
                }
                $capture = $service->completedCapture($order, $payment);
                if ($capture) {
                    $payment->markPaid($capture['id'], $order);
                }
            }
        } catch (Throwable $e) {
            return redirect()->back()->withErrors('Sync failed: ' . $e->getMessage());
        }

        return redirect()->back()->with(
            'message',
            $payment->status === 'paid'
                ? 'Payment ' . $payment->reference . ' confirmed as paid'
                : 'No completed payment found at the gateway for ' . $payment->reference
        );
    }
}
