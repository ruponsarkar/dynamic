@extends('layouts.app')

@section('title', 'Payments')

@section('content')
    @include('partials.page-head', ['heading' => 'Payment information', 'lead' => 'Choose the payment method that works best for you. Indian authors can pay by QR code, international authors can use PayPal, and bank transfer details are listed below.'])
    <div class="container dam-section dam-split payments-page">
                <div>
                    <div class="row g-4">
                        @if ($paymentConfig['methods']['upi'] ?? true)
                        <div class="col-lg-6">
                            <div class="payment-card">
                                <div class="payment-card-title">
                                    <span class="payment-card-icon payment-icon-upi">
                                        <i class="bi bi-qr-code-scan"></i>
                                    </span>
                                    <span>For Indian Payments</span>
                                </div>

                                <div class="payment-qr-box">
                                    @if (!empty($paymentConfig['qr_image']))
                                        <img src="{{ asset($paymentConfig['qr_image']) }}" alt="Indian payment QR code">
                                    @else
                                        <div class="payment-placeholder">
                                            <i class="bi bi-qr-code"></i>
                                            <strong>QR code not available yet</strong>
                                        </div>
                                    @endif
                                </div>

                                <div class="payment-meta">
                                    <div><strong>UPI Name:</strong> {{ $paymentConfig['upi_name'] }}</div>
                                    <div class="mt-2"><strong>UPI ID:</strong> {{ $paymentConfig['upi_id'] }}</div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if ($paymentConfig['methods']['razorpay'] ?? true)
                        <div class="col-lg-6">
                            <div class="payment-card">
                                <div class="payment-card-title">
                                    <span class="payment-card-icon payment-icon-razorpay">
                                        <i class="bi bi-phone"></i>
                                    </span>
                                    <span>Pay Online with Razorpay</span>
                                </div>

                                <p class="text-muted">
                                    Indian authors can also pay securely using Razorpay with UPI, cards, net banking, and wallets.
                                </p>

                                <div class="payment-select mb-3">
                                    <label class="payment-select-label" for="razorpay-currency-option">Select currency</label>
                                    <select class="form-select" id="razorpay-currency-option">
                                        @foreach ($paymentConfig['razorpay_supported_currencies'] ?? [] as $currencyOption)
                                            <option value="{{ $currencyOption['key'] }}" {{ ($currencyOption['key'] ?? '') === 'USD' ? 'selected' : '' }}>
                                                {{ $currencyOption['label'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="payment-select mb-3">
                                    <label class="payment-select-label" for="razorpay-amount-option">Select payment amount</label>
                                    <select class="form-select" id="razorpay-amount-option">
                                        @foreach (($paymentConfig['razorpay_amount_options']['USD'] ?? []) as $option)
                                            <option value="{{ $option['key'] }}">
                                                {{ $option['label'] }} - {{ $option['amount'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="small text-muted mt-2" id="razorpay-amount-description">
                                        {{ $paymentConfig['razorpay_amount_options']['USD'][0]['description'] ?? '' }}
                                    </div>
                                </div>

                                @if (!empty($razorpayConfig['key_id']))
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <input type="text" class="form-control payment-input" id="razorpay-name" placeholder="Full name">
                                        </div>
                                        <div class="col-12">
                                            <input type="email" class="form-control payment-input" id="razorpay-email" placeholder="Email address">
                                        </div>
                                        <div class="col-12">
                                            <input type="text" class="form-control payment-input" id="razorpay-phone" placeholder="Phone number">
                                        </div>
                                        <div class="col-12">
                                            <button type="button" class="payment-action" id="razorpay-pay-button">Pay with Razorpay</button>
                                        </div>
                                    </div>

                                    <div id="razorpay-status" class="gateway-status"></div>
                                @else
                                    <div class="payment-note">
                                        Razorpay checkout is not available right now. Please use another payment method.
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if ($paymentConfig['methods']['paypal'] ?? true)
                        <div class="col-lg-6">
                            <div class="payment-card">
                                <div class="payment-card-title">
                                    <span class="payment-card-icon payment-icon-paypal">
                                        <i class="bi bi-globe2"></i>
                                    </span>
                                    <span>For International Payments</span>
                                </div>

                                <p class="text-muted">
                                    Use PayPal for international payments. Select the payment type below, then complete checkout.
                                </p>

                                <div class="payment-select mb-3">
                                    <label class="payment-select-label" for="paypal-amount-option">Select payment amount</label>
                                    <select class="form-select" id="paypal-amount-option">
                                        @foreach ($paymentConfig['paypal_amount_options'] ?? [] as $option)
                                            <option value="{{ $option['key'] }}">
                                                {{ $option['label'] }} - {{ $option['currency'] }} {{ $option['amount'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="small text-muted mt-2" id="paypal-amount-description">
                                        {{ $paymentConfig['paypal_amount_options'][0]['description'] ?? '' }}
                                    </div>
                                </div>

                                @if (!empty($paypalConfig['client_id']))
                                    <div id="paypal-button-container"></div>
                                    <div id="paypal-status" class="gateway-status"></div>
                                @else
                                    <div class="payment-note">
                                        PayPal checkout is not available right now. Please use another payment method.
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if ($paymentConfig['methods']['bank'] ?? true)
                        <div class="col-12">
                            <div class="payment-card">
                                <div class="payment-card-title">
                                    <span class="payment-card-icon payment-icon-bank">
                                        <i class="bi bi-bank"></i>
                                    </span>
                                    <span>Bank Details</span>
                                </div>

                                <ul class="payment-bank-list">
                                    <li>
                                        <span class="payment-bank-label">Account Name</span>
                                        <span class="payment-bank-value">{{ $paymentConfig['bank']['account_name'] }}</span>
                                    </li>
                                    <li>
                                        <span class="payment-bank-label">Account Number</span>
                                        <span class="payment-bank-value">{{ $paymentConfig['bank']['account_number'] }}</span>
                                    </li>
                                    <li>
                                        <span class="payment-bank-label">Bank Name</span>
                                        <span class="payment-bank-value">{{ $paymentConfig['bank']['bank_name'] }}</span>
                                    </li>
                                    <li>
                                        <span class="payment-bank-label">Branch</span>
                                        <span class="payment-bank-value">{{ $paymentConfig['bank']['branch'] }}</span>
                                    </li>
                                    <li>
                                        <span class="payment-bank-label">IFSC Code</span>
                                        <span class="payment-bank-value">{{ $paymentConfig['bank']['ifsc'] }}</span>
                                    </li>
                                    <li>
                                        <span class="payment-bank-label">SWIFT Code</span>
                                        <span class="payment-bank-value">{{ $paymentConfig['bank']['swift'] }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        @endif

                        <div class="col-12">
                            <div class="payment-note">
                                After payment, please share your payment reference with the editorial office so your submission can be verified quickly.
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="payment-card">
                                <div class="payment-card-title">
                                    <span class="payment-card-icon payment-icon-bank">
                                        <i class="bi bi-card-checklist"></i>
                                    </span>
                                    <span>Payment Instructions</span>
                                </div>

                                <ul class="payment-list">
                                    <li>Authors should make the payment only after receiving the manuscript acceptance letter.</li>
                                    <li>After completing the payment, authors must send the payment receipt or transaction proof to the editorial office.</li>
                                    <li>The editorial team will verify the payment and proceed with the publication process.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="payment-card">
                                <div class="payment-card-title">
                                    <span class="payment-card-icon payment-icon-paypal">
                                        <i class="bi bi-exclamation-circle"></i>
                                    </span>
                                    <span>Important Notes</span>
                                </div>

                                <ul class="payment-list">
                                    <li>Submission of manuscripts is completely free of charge.</li>
                                    <li>The publication fee is non-refundable once the article enters the production stage.</li>
                                    {{-- <li>Payment of the processing fee does not guarantee acceptance of the manuscript.</li> --}}
                                    <li>All manuscripts undergo a strict peer-review process before acceptance.</li>
                                    <li>Additional processing charges may apply for lengthy manuscripts.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="payment-contact">
                                <h2>Contact for payment assistance</h2>
                                <div class="mb-1"><strong>{{ $paymentConfig['contact']['name'] }}</strong></div>
                                <div class="mb-1">{{ $paymentConfig['contact']['organisation'] }}</div>
                                <div><strong>Phone:</strong> {{ $paymentConfig['contact']['phone'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside>
                    @include('partials.quicklinks1')
                    @include('partials.top_editors')
                </aside>
    </div>

    <script>
        function updateGatewayStatus(element, message, type) {
            if (!element) {
                return;
            }

            element.textContent = message;
            element.className = 'gateway-status' + (type ? ' ' + type : '');
        }
    </script>

    @if (!empty($razorpayConfig['key_id']))
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script>
            const razorpayStatus = document.getElementById('razorpay-status');
            const razorpayCurrencySelect = document.getElementById('razorpay-currency-option');
            const razorpayAmountSelect = document.getElementById('razorpay-amount-option');
            const razorpayAmountDescription = document.getElementById('razorpay-amount-description');
            const razorpayAmountOptions = @json($paymentConfig['razorpay_amount_options'] ?? []);
            const razorpaySupportedCurrencies = @json($paymentConfig['razorpay_supported_currencies'] ?? []);
            const razorpayPayButton = document.getElementById('razorpay-pay-button');
            const razorpayName = document.getElementById('razorpay-name');
            const razorpayEmail = document.getElementById('razorpay-email');
            const razorpayPhone = document.getElementById('razorpay-phone');

            function getSelectedRazorpayCurrency() {
                if (!razorpayCurrencySelect) {
                    return 'USD';
                }

                return razorpayCurrencySelect.value || 'USD';
            }

            function getSelectedRazorpayCurrencyLabel() {
                const selectedCurrency = razorpaySupportedCurrencies.find(function(currencyOption) {
                    return currencyOption.key === getSelectedRazorpayCurrency();
                });

                return selectedCurrency && selectedCurrency.symbol ? selectedCurrency.symbol : getSelectedRazorpayCurrency();
            }

            function getRazorpayOptionsForCurrency() {
                return razorpayAmountOptions[getSelectedRazorpayCurrency()] || [];
            }

            function rebuildRazorpayAmountOptions() {
                if (!razorpayAmountSelect) {
                    return;
                }

                const options = getRazorpayOptionsForCurrency();
                razorpayAmountSelect.innerHTML = '';

                options.forEach(function(option) {
                    const optionElement = document.createElement('option');
                    optionElement.value = option.key;
                    optionElement.textContent = option.label + ' - ' + option.amount;
                    razorpayAmountSelect.appendChild(optionElement);
                });
            }

            function updateRazorpayDescription() {
                if (!razorpayAmountSelect || !razorpayAmountDescription) {
                    return;
                }

                const selectedOption = getRazorpayOptionsForCurrency().find(function(option) {
                    return option.key === razorpayAmountSelect.value;
                });

                if (!selectedOption) {
                    razorpayAmountDescription.textContent = '';
                    return;
                }

                const currencyLabel = getSelectedRazorpayCurrencyLabel();
                const description = selectedOption.description ? selectedOption.description + '. ' : '';
                razorpayAmountDescription.textContent = description + 'Selected amount: ' + currencyLabel + ' ' + selectedOption.amount;
            }

            function setRazorpayButtonLoading(isLoading) {
                if (!razorpayPayButton) {
                    return;
                }

                razorpayPayButton.disabled = isLoading;
                razorpayPayButton.textContent = isLoading ? 'Processing...' : 'Pay with Razorpay';
            }

            if (razorpayPayButton) {
                razorpayPayButton.addEventListener('click', function() {
                    updateGatewayStatus(razorpayStatus, '', '');

                    if (!razorpayName.value.trim() || !razorpayEmail.value.trim()) {
                        updateGatewayStatus(razorpayStatus, 'Name and email are required to continue with Razorpay.', 'is-error');
                        return;
                    }

                    setRazorpayButtonLoading(true);
                    updateGatewayStatus(razorpayStatus, 'Creating Razorpay order...', 'is-info');

                    fetch('/razorpay/orders', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            amount_option: razorpayAmountSelect ? razorpayAmountSelect.value : null,
                            currency: getSelectedRazorpayCurrency(),
                            name: razorpayName.value.trim(),
                            email: razorpayEmail.value.trim(),
                            phone: razorpayPhone ? razorpayPhone.value.trim() : ''
                        })
                    }).then(function(response) {
                        return response.json().then(function(payload) {
                            if (!response.ok) {
                                throw new Error(payload.message || 'Unable to create Razorpay order.');
                            }

                            return payload;
                        });
                    }).then(function(payload) {
                        const razorpay = new Razorpay({
                            key: '{{ $razorpayConfig['key_id'] }}',
                            amount: payload.amount,
                            currency: payload.currency,
                            name: payload.name,
                            description: payload.description,
                            order_id: payload.id,
                            handler: function(response) {
                                updateGatewayStatus(razorpayStatus, 'Verifying Razorpay payment...', 'is-info');

                                fetch('/razorpay/verify', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify(response)
                                }).then(function(verifyResponse) {
                                    return verifyResponse.json().then(function(verifyPayload) {
                                        if (!verifyResponse.ok) {
                                            throw new Error(verifyPayload.message || 'Unable to verify Razorpay payment.');
                                        }

                                        return verifyPayload;
                                    });
                                }).then(function(verifyPayload) {
                                    const paymentId = verifyPayload.order && verifyPayload.order.razorpay_payment_id ? verifyPayload.order.razorpay_payment_id : '';
                                    const message = 'Payment completed successfully' + (paymentId ? ' (Payment ID: ' + paymentId + ')' : '.');
                                    updateGatewayStatus(razorpayStatus, message, 'is-success');
                                }).catch(function(error) {
                                    updateGatewayStatus(razorpayStatus, error && error.message ? error.message : 'Razorpay payment verification failed.', 'is-error');
                                }).finally(function() {
                                    setRazorpayButtonLoading(false);
                                });
                            },
                            prefill: payload.prefill || {},
                            theme: {
                                color: '{{ $razorpayConfig['theme_color'] ?? '#5c1030' }}'
                            },
                            modal: {
                                ondismiss: function() {
                                    updateGatewayStatus(razorpayStatus, 'Razorpay checkout was closed before payment completion.', 'is-error');
                                    setRazorpayButtonLoading(false);
                                }
                            }
                        });

                        razorpay.open();
                    }).catch(function(error) {
                        updateGatewayStatus(razorpayStatus, error && error.message ? error.message : 'Razorpay payment could not be started. Please try again.', 'is-error');
                        setRazorpayButtonLoading(false);
                    });
                });
            }

            updateRazorpayDescription();

            if (razorpayAmountSelect) {
                razorpayAmountSelect.addEventListener('change', updateRazorpayDescription);
            }

            if (razorpayCurrencySelect) {
                razorpayCurrencySelect.addEventListener('change', function() {
                    rebuildRazorpayAmountOptions();
                    updateRazorpayDescription();
                });
            }

            rebuildRazorpayAmountOptions();
            updateRazorpayDescription();
        </script>
    @endif

    @if (!empty($paypalConfig['client_id']))
        <script src="https://www.paypal.com/sdk/js?client-id={{ urlencode($paypalConfig['client_id']) }}&currency={{ urlencode($paypalConfig['currency'] ?? 'USD') }}&intent={{ urlencode(strtolower($paypalConfig['intent'] ?? 'CAPTURE')) }}"></script>
        <script>
            const paypalStatus = document.getElementById('paypal-status');
            const amountSelect = document.getElementById('paypal-amount-option');
            const amountDescription = document.getElementById('paypal-amount-description');
            const amountOptions = @json($paymentConfig['paypal_amount_options'] ?? []);

            function updateAmountDescription() {
                if (!amountSelect || !amountDescription) {
                    return;
                }

                const selectedOption = amountOptions.find(function(option) {
                    return option.key === amountSelect.value;
                });

                amountDescription.textContent = selectedOption && selectedOption.description ? selectedOption.description : '';
            }

            if (window.paypal) {
                paypal.Buttons({
                    style: {
                        layout: 'vertical',
                        color: 'gold',
                        shape: 'rect',
                        label: 'paypal'
                    },
                    createOrder: function() {
                        updateGatewayStatus(paypalStatus, '', '');

                        return fetch('/paypal/orders', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                amount_option: amountSelect ? amountSelect.value : null
                            })
                        }).then(function(response) {
                            return response.json().then(function(payload) {
                                if (!response.ok) {
                                    throw new Error(payload.message || 'Unable to create PayPal order.');
                                }

                                return payload.id;
                            });
                        });
                    },
                    onApprove: function(data) {
                        return fetch('/paypal/orders/' + data.orderID + '/capture', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        }).then(function(response) {
                            return response.json().then(function(payload) {
                                if (!response.ok) {
                                    throw new Error(payload.message || 'Unable to capture PayPal order.');
                                }

                                const payerName = payload.order && payload.order.payer_name ? payload.order.payer_name : 'Customer';
                                const transactionId = payload.order && payload.order.paypal_capture_id ? payload.order.paypal_capture_id : '';
                                const message = 'Payment completed successfully for ' + payerName + (transactionId ? ' (Transaction ID: ' + transactionId + ')' : '.');
                                updateGatewayStatus(paypalStatus, message, 'is-success');
                            });
                        });
                    },
                    onError: function(error) {
                        updateGatewayStatus(paypalStatus, error && error.message ? error.message : 'PayPal payment could not be completed. Please try again.', 'is-error');
                    }
                }).render('#paypal-button-container');
            }

            updateAmountDescription();

            if (amountSelect) {
                amountSelect.addEventListener('change', updateAmountDescription);
            }
        </script>
    @endif
@endsection
