@extends('adminpanel/layout')

@section('title', 'Payment Settings')
@section('breadcrumb', 'Payment Settings')

@section('content')
    <section class="content p-3">
        <div class="container-fluid">
            <form action="{{ url('payment-settings') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Payment Settings</h4>
                    <div>
                        <a href="{{ url('payment') }}" target="_blank" class="btn btn-outline-secondary">
                            <i class="fas fa-external-link-alt"></i> View payment page</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save settings</button>
                    </div>
                </div>

                {{-- GENERAL --}}
                <div class="card mb-3">
                    <div class="card-header fw-bold">General</div>
                    <div class="card-body row g-3">
                        <div class="col-12">
                            <label class="form-label">Instructions shown at the top of the payment page</label>
                            <textarea class="form-control" rows="3" name="instructions">{{ old('instructions', $settings->instructions) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- FEE OPTIONS --}}
                @php
                    $options = old('options', $settings->amountOptions());
                    if (empty($options)) {
                        $options = [['label' => '', 'inr' => '', 'usd' => '']];
                    }
                @endphp
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Payment amount options</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-option">
                            <i class="fas fa-plus"></i> Add option</button>
                    </div>
                    <div class="card-body">
                        @if (empty($settings->amountOptions()))
                            <div class="alert alert-warning py-2">No amount options saved yet. Payers can't pay
                                until you add at least one (a label plus an INR and/or USD price) and save.</div>
                        @endif
                        <p class="text-muted small mb-2">Payers choose one of these from a dropdown. Leave a price
                            blank if the option isn't offered in that currency. Razorpay / PayPal tax is added on top
                            of these prices.</p>
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Label (e.g. Research Article APC)</th>
                                    <th style="width: 180px">Price INR (₹)</th>
                                    <th style="width: 180px">Price USD ($)</th>
                                    <th style="width: 50px"></th>
                                </tr>
                            </thead>
                            <tbody id="options-body">
                                @foreach ($options as $i => $opt)
                                    <tr>
                                        <td><input type="text" class="form-control form-control-sm"
                                                name="options[{{ $i }}][label]" value="{{ $opt['label'] ?? '' }}"
                                                maxlength="150"></td>
                                        <td><input type="number" step="0.01" min="0"
                                                class="form-control form-control-sm" name="options[{{ $i }}][inr]"
                                                value="{{ $opt['inr'] ?? '' }}"></td>
                                        <td><input type="number" step="0.01" min="0"
                                                class="form-control form-control-sm" name="options[{{ $i }}][usd]"
                                                value="{{ $opt['usd'] ?? '' }}"></td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger remove-option"
                                                title="Remove"><i class="fas fa-trash"></i></button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- RAZORPAY --}}
                    <div class="col-lg-6">
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Razorpay <small class="text-muted fw-normal">(INR &amp;
                                        USD)</small></span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="razorpay_enabled"
                                        value="1" id="razorpay_enabled"
                                        {{ $settings->razorpay_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label" for="razorpay_enabled">Enabled</label>
                                </div>
                            </div>
                            <div class="card-body row g-3">
                                <div class="col-12">
                                    <label class="form-label">Key ID</label>
                                    <input type="text" class="form-control" name="razorpay_key_id"
                                        value="{{ old('razorpay_key_id', $settings->razorpay_key_id) }}"
                                        placeholder="rzp_live_xxxxxxxx" autocomplete="off">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Key Secret</label>
                                    <input type="password" class="form-control" name="razorpay_key_secret"
                                        autocomplete="new-password"
                                        placeholder="{{ $settings->razorpay_key_secret ? '•••••••• (saved — leave blank to keep)' : 'Enter key secret' }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Extra tax / charge (%)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" max="100" class="form-control"
                                            name="razorpay_tax_percent"
                                            value="{{ old('razorpay_tax_percent', $settings->razorpay_tax_percent + 0) }}">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <div class="form-text">Added on top of the selected amount when paying via Razorpay.
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Name shown on checkout</label>
                                    <input type="text" class="form-control" name="razorpay_display_name"
                                        value="{{ old('razorpay_display_name', $settings->razorpay_display_name) }}"
                                        placeholder="GSASR Publisher">
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block">Accepted currencies</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="razorpay_inr_enabled"
                                            value="1" id="rz_inr"
                                            {{ $settings->razorpay_inr_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="rz_inr">INR</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="razorpay_usd_enabled"
                                            value="1" id="rz_usd"
                                            {{ $settings->razorpay_usd_enabled ? 'checked' : '' }}>
                                        <label class="form-check-label" for="rz_usd">USD</label>
                                    </div>
                                    <div class="form-text">USD requires International Payments to be enabled on your
                                        Razorpay account.</div>
                                </div>
                                <div class="col-12">
                                    @if ($settings->razorpayReady())
                                        <span class="badge bg-success">Active on payment page</span>
                                    @else
                                        <span class="badge bg-secondary">Not shown (needs enabled + Key ID + Secret + a
                                            currency)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PAYPAL --}}
                    <div class="col-lg-6">
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">PayPal <small class="text-muted fw-normal">(USD
                                        only)</small></span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="paypal_enabled"
                                        value="1" id="paypal_enabled"
                                        {{ $settings->paypal_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label" for="paypal_enabled">Enabled</label>
                                </div>
                            </div>
                            <div class="card-body row g-3">
                                <div class="col-12">
                                    <label class="form-label">Mode</label>
                                    <select class="form-select" name="paypal_mode">
                                        <option value="sandbox"
                                            {{ old('paypal_mode', $settings->paypal_mode) === 'sandbox' ? 'selected' : '' }}>
                                            Sandbox (testing)</option>
                                        <option value="live"
                                            {{ old('paypal_mode', $settings->paypal_mode) === 'live' ? 'selected' : '' }}>
                                            Live</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Client ID</label>
                                    <input type="text" class="form-control" name="paypal_client_id"
                                        value="{{ old('paypal_client_id', $settings->paypal_client_id) }}"
                                        autocomplete="off">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Client Secret</label>
                                    <input type="password" class="form-control" name="paypal_client_secret"
                                        autocomplete="new-password"
                                        placeholder="{{ $settings->paypal_client_secret ? '•••••••• (saved — leave blank to keep)' : 'Enter client secret' }}">
                                    <div class="form-text">From developer.paypal.com → Apps &amp; Credentials. Use the
                                        credentials that match the selected mode.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Extra tax / charge (%)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" max="100" class="form-control"
                                            name="paypal_tax_percent"
                                            value="{{ old('paypal_tax_percent', $settings->paypal_tax_percent + 0) }}">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <div class="form-text">Added on top of the selected amount when paying via PayPal.
                                    </div>
                                </div>
                                <div class="col-12">
                                    @if ($settings->paypalReady())
                                        <span class="badge bg-success">Active on payment page
                                            ({{ $settings->paypal_mode }})</span>
                                    @else
                                        <span class="badge bg-secondary">Not shown (needs enabled + Client ID +
                                            Secret)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- QR --}}
                    <div class="col-lg-6">
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">UPI / QR Code</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="qr_enabled" value="1"
                                        id="qr_enabled" {{ $settings->qr_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label" for="qr_enabled">Enabled</label>
                                </div>
                            </div>
                            <div class="card-body row g-3">
                                <div class="col-md-7">
                                    <label class="form-label">QR code image</label>
                                    <input type="file" class="form-control" name="qr_image" accept="image/*">
                                    @if ($settings->qr_image)
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="remove_qr_image"
                                                value="1" id="remove_qr_image">
                                            <label class="form-check-label" for="remove_qr_image">Remove current
                                                image</label>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-5 text-center">
                                    @if ($settings->qr_image)
                                        <img src="{{ url('assets/payments/' . $settings->qr_image) }}" alt="QR"
                                            class="img-thumbnail" style="max-height: 140px">
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">UPI ID</label>
                                    <input type="text" class="form-control" name="qr_upi_id"
                                        value="{{ old('qr_upi_id', $settings->qr_upi_id) }}" placeholder="name@bank">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Payee name</label>
                                    <input type="text" class="form-control" name="qr_payee_name"
                                        value="{{ old('qr_payee_name', $settings->qr_payee_name) }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Instructions</label>
                                    <textarea class="form-control" rows="2" name="qr_instructions">{{ old('qr_instructions', $settings->qr_instructions) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BANK --}}
                    <div class="col-lg-6">
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Bank Transfer</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="bank_enabled" value="1"
                                        id="bank_enabled" {{ $settings->bank_enabled ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bank_enabled">Enabled</label>
                                </div>
                            </div>
                            <div class="card-body row g-3">
                                @php
                                    $bankFields = [
                                        'bank_account_name' => 'Account name',
                                        'bank_name' => 'Bank name',
                                        'bank_account_number' => 'Account number',
                                        'bank_ifsc' => 'IFSC code',
                                        'bank_swift' => 'SWIFT code',
                                        'bank_branch' => 'Branch',
                                    ];
                                @endphp
                                @foreach ($bankFields as $field => $label)
                                    <div class="col-md-6">
                                        <label class="form-label">{{ $label }}</label>
                                        <input type="text" class="form-control" name="{{ $field }}"
                                            value="{{ old($field, $settings->$field) }}">
                                    </div>
                                @endforeach
                                <div class="col-12">
                                    <label class="form-label">Instructions</label>
                                    <textarea class="form-control" rows="2" name="bank_instructions">{{ old('bank_instructions', $settings->bank_instructions) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mb-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save settings</button>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('script2')
    <script>
        (function() {
            const body = document.getElementById('options-body');
            let next = body.rows.length;

            document.getElementById('add-option').addEventListener('click', () => {
                const i = next++;
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><input type="text" class="form-control form-control-sm" name="options[${i}][label]" maxlength="150"></td>
                    <td><input type="number" step="0.01" min="0" class="form-control form-control-sm" name="options[${i}][inr]"></td>
                    <td><input type="number" step="0.01" min="0" class="form-control form-control-sm" name="options[${i}][usd]"></td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-option" title="Remove"><i class="fas fa-trash"></i></button></td>`;
                body.appendChild(tr);
                tr.querySelector('input').focus();
            });

            body.addEventListener('click', e => {
                const btn = e.target.closest('.remove-option');
                if (btn) btn.closest('tr').remove();
            });
        })();
    </script>
@endsection
