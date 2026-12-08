@extends('layouts.app')

@section('title', 'Payment')

@php
    $amountOptions = $settings->amountOptions();
    $symbols = ['INR' => '₹', 'USD' => '$'];

    // One card per ready method, in display order.
    $cards = array_filter([
        'razorpay' => $settings->razorpayReady() ? [
            'icon' => 'bi-credit-card', 'title' => 'Razorpay',
            'hint' => 'Cards, UPI, Netbanking, Wallets',
            'currencies' => $settings->razorpayCurrencies(),
            'tax' => (float) $settings->razorpay_tax_percent,
        ] : null,
        'paypal' => $settings->paypalReady() ? [
            'icon' => 'bi-paypal', 'title' => 'PayPal',
            'hint' => 'PayPal balance or international cards · USD only',
            'currencies' => ['USD'],
            'tax' => (float) $settings->paypal_tax_percent,
        ] : null,
        'qr' => $settings->qrReady() ? [
            'icon' => 'bi-qr-code', 'title' => 'UPI / QR Code',
            'hint' => 'Scan with any UPI app, then submit the transaction reference',
            'currencies' => ['INR'],
            'tax' => 0.0,
        ] : null,
        'bank' => $settings->bankReady() ? [
            'icon' => 'bi-bank', 'title' => 'Bank Transfer',
            'hint' => 'NEFT / RTGS / IMPS / SWIFT, then submit the transaction reference',
            'currencies' => ['INR', 'USD'],
            'tax' => 0.0,
        ] : null,
    ]);

    $bankRows = array_filter([
        'Account Name' => $settings->bank_account_name,
        'Bank Name' => $settings->bank_name,
        'Account Number' => $settings->bank_account_number,
        'IFSC Code' => $settings->bank_ifsc,
        'SWIFT Code' => $settings->bank_swift,
        'Branch' => $settings->bank_branch,
    ]);

    // After a failed manual submission, restore the values in the card that was used.
    $oldMethod = old('method');
@endphp

@section('content')
    <style>
        .pay-card {
            border: 1px solid #e3e6ef;
            border-radius: 12px;
            background: #fff;
            margin-bottom: 1.25rem;
            overflow: hidden;
        }

        .pay-card-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            background: #f5f7ff;
            border-bottom: 1px solid #e3e6ef;
        }

        .pay-card-head .bi {
            font-size: 1.7rem;
            color: #4571ff;
        }

        .pay-card-body {
            padding: 18px;
        }

        .price-summary {
            background: #f8f9fb;
            border-radius: 8px;
            padding: 10px 14px;
        }

        .bank-table th {
            width: 40%;
            font-weight: 600;
        }

        .qr-img {
            max-width: 220px;
            width: 100%;
            border: 1px solid #e3e6ef;
            border-radius: 8px;
            padding: 6px;
            background: #fff;
        }
    </style>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card-c p-3 p-md-4">
                    <div class="card-header">
                        <div class="h-box">
                            <div class="h-box-text p-2">Payment</div>
                        </div>
                    </div>

                    @if ($settings->instructions)
                        <div class="alert alert-info mt-3 mb-0">{!! nl2br(e($settings->instructions)) !!}</div>
                    @endif

                    @if ($errors->any() && !isset($cards[$oldMethod]))
                        <div class="alert alert-danger mt-3 mb-0">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (empty($cards))
                        <div class="alert alert-warning mt-3">
                            Online payment is not available at the moment. Please <a href="/contact-us">contact us</a>
                            for payment details.
                        </div>
                    @else
                        {{-- PAYER DETAILS (shared by every method) --}}
                        <h5 class="fw-bold mt-4 mb-3">Your details</h5>
                        <div class="row g-3" id="payer-details">
                            <div class="col-md-6">
                                <label class="form-label">Full name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                    maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                    maxlength="150" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ old('phone') }}"
                                    maxlength="30">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Journal</label>
                                <select class="form-select" name="j_id">
                                    <option value="">Select journal</option>
                                    @foreach ($journals as $j)
                                        <option value="{{ $j->j_id }}"
                                            {{ old('j_id') == $j->j_id ? 'selected' : '' }}>{{ $j->j_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Manuscript ID</label>
                                <input type="text" class="form-control" name="manuscript_id"
                                    value="{{ old('manuscript_id') }}" maxlength="100">
                            </div>
                        </div>

                        @if (empty($amountOptions))
                            <div class="alert alert-warning mt-4 mb-0">Payment amounts haven't been set up yet. Please
                                <a href="/contact-us">contact us</a> for the amount to pay.
                            </div>
                        @endif

                        <h5 class="fw-bold mt-4 mb-3">Choose how to pay</h5>

                        @foreach ($cards as $key => $card)
                            @php
                                $isOld = $oldMethod === $key;
                                $cardCurrency = $isOld && in_array(old('currency'), $card['currencies'])
                                    ? old('currency') : $card['currencies'][0];
                                $isManual = in_array($key, ['qr', 'bank']);
                                $amountCol = $key === 'qr' ? 'col-md-7' : ($key === 'bank' ? 'col-md-6' : 'col-md-8');
                            @endphp

                            <form class="pay-card" id="card-{{ $key }}" data-method="{{ $key }}"
                                data-tax="{{ $card['tax'] }}" data-old-option="{{ $isOld ? old('option') : '' }}"
                                @if ($isManual) method="POST" action="{{ url('payment/manual') }}" enctype="multipart/form-data" @endif
                                novalidate>
                                @if ($isManual)
                                    @csrf
                                    <input type="hidden" name="method" value="{{ $key }}">
                                @endif

                                <div class="pay-card-head">
                                    <i class="bi {{ $card['icon'] }}"></i>
                                    <div>
                                        <div class="fw-bold fs-5">{{ $card['title'] }}</div>
                                        <div class="small text-muted">{{ $card['hint'] }}</div>
                                    </div>
                                    @if ($card['tax'] > 0)
                                        <span class="badge bg-light text-dark border ms-auto">+{{ $card['tax'] + 0 }}%
                                            tax</span>
                                    @endif
                                </div>

                                <div class="pay-card-body">
                                    @if ($isOld && $errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $e)
                                                    <li>{{ $e }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <div class="alert alert-danger d-none pay-error"></div>

                                    <div class="row g-4">
                                        {{-- Method-specific details --}}
                                        @if ($key === 'qr')
                                            <div class="col-md-5 text-center">
                                                @if ($settings->qr_image)
                                                    <img src="{{ url('assets/payments/' . $settings->qr_image) }}"
                                                        class="qr-img" alt="Payment QR code">
                                                @endif
                                                @if ($settings->qr_upi_id)
                                                    <div class="mt-2">UPI ID: <b>{{ $settings->qr_upi_id }}</b></div>
                                                @endif
                                                @if ($settings->qr_payee_name)
                                                    <div class="small text-muted">{{ $settings->qr_payee_name }}</div>
                                                @endif
                                                @if ($settings->qr_instructions)
                                                    <p class="small mt-2 text-start">
                                                        {!! nl2br(e($settings->qr_instructions)) !!}</p>
                                                @endif
                                            </div>
                                        @elseif ($key === 'bank')
                                            <div class="col-md-6">
                                                <table class="table table-bordered table-sm bank-table mb-2">
                                                    @foreach ($bankRows as $label => $value)
                                                        <tr>
                                                            <th>{{ $label }}</th>
                                                            <td>{{ $value }}</td>
                                                        </tr>
                                                    @endforeach
                                                </table>
                                                @if ($settings->bank_instructions)
                                                    <p class="small">{!! nl2br(e($settings->bank_instructions)) !!}</p>
                                                @endif
                                            </div>
                                        @endif

                                        {{-- Amount + pay --}}
                                        <div class="{{ $amountCol }}">
                                            @if (count($card['currencies']) > 1)
                                                <label class="form-label d-block">Currency</label>
                                                <div class="btn-group mb-3" role="group">
                                                    @foreach ($card['currencies'] as $cur)
                                                        <input type="radio" class="btn-check" name="currency"
                                                            id="{{ $key }}-cur-{{ $cur }}" value="{{ $cur }}"
                                                            autocomplete="off"
                                                            {{ $cardCurrency === $cur ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-primary btn-sm"
                                                            for="{{ $key }}-cur-{{ $cur }}">{{ $symbols[$cur] }}
                                                            {{ $cur }}</label>
                                                    @endforeach
                                                </div>
                                            @else
                                                <input type="hidden" name="currency" value="{{ $cardCurrency }}">
                                                <div class="small text-muted mb-2">Charged in
                                                    <b>{{ $cardCurrency }}</b>
                                                </div>
                                            @endif

                                            <label class="form-label">Amount <span class="text-danger">*</span></label>
                                            <select class="form-select option-select" name="option" required></select>

                                            <div class="price-summary mt-3">
                                                <div class="d-flex justify-content-between">
                                                    <span>Amount</span><span class="sum-base">—</span>
                                                </div>
                                                @if ($card['tax'] > 0)
                                                    <div class="d-flex justify-content-between text-muted">
                                                        <span>{{ $card['title'] }} tax ({{ $card['tax'] + 0 }}%)</span>
                                                        <span class="sum-tax">—</span>
                                                    </div>
                                                @endif
                                                <hr class="my-2">
                                                <div class="d-flex justify-content-between fw-bold">
                                                    <span>Total payable</span><span class="sum-total">—</span>
                                                </div>
                                            </div>

                                            @if ($key === 'razorpay')
                                                <button type="button" class="btn btn-primary mt-3 razorpay-btn">
                                                    <i class="bi bi-lock"></i> Pay with Razorpay
                                                </button>
                                            @elseif ($key === 'paypal')
                                                <div id="paypal-buttons" class="mt-3" style="max-width: 400px"></div>
                                            @else
                                                <div class="row g-3 mt-1">
                                                    <div class="col-12">
                                                        <label class="form-label">Transaction reference / UTR <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="transaction_ref"
                                                            value="{{ $isOld ? old('transaction_ref') : '' }}"
                                                            maxlength="100" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Payment screenshot / receipt
                                                            (optional)</label>
                                                        <input type="file" class="form-control" name="proof"
                                                            accept=".jpg,.jpeg,.png,.pdf">
                                                        <div class="form-text">JPG, PNG or PDF, max 4 MB.</div>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary mt-3">Submit payment
                                                    details</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @if (!empty($cards))
        @isset($cards['razorpay'])
            <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        @endisset
        @isset($cards['paypal'])
            <script
                src="https://www.paypal.com/sdk/js?client-id={{ urlencode($settings->paypal_client_id) }}&currency=USD&intent=capture&components=buttons">
            </script>
        @endisset

        <script>
            (function() {
                const csrf = '{{ csrf_token() }}';
                const options = @json($amountOptions); // [{label, inr, usd}]
                const symbols = @json($symbols);
                const payerBox = document.getElementById('payer-details');
                const PAYER_FIELDS = ['name', 'email', 'phone', 'j_id', 'manuscript_id'];

                function money(cur, n) {
                    return symbols[cur] + ' ' + Number(n).toLocaleString('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }

                function payerData() {
                    const out = {};
                    PAYER_FIELDS.forEach(k => out[k] = payerBox.querySelector('[name=' + k + ']').value || '');
                    return out;
                }

                function validPayer() {
                    for (const el of payerBox.querySelectorAll('input, select')) {
                        if (!el.checkValidity()) {
                            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            el.reportValidity();
                            return false;
                        }
                    }
                    return true;
                }

                async function postJSON(url, data) {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify(data),
                    });
                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        const first = json.errors ? Object.values(json.errors)[0][0] : null;
                        throw new Error(first || json.message || 'Something went wrong. Please try again.');
                    }
                    return json;
                }

                // ---- One controller per method card
                function setupCard(card) {
                    const tax = parseFloat(card.dataset.tax) || 0;
                    const select = card.querySelector('.option-select');
                    const errorBox = card.querySelector('.pay-error');
                    let wanted = card.dataset.oldOption;

                    const currency = () => {
                        const el = card.querySelector('input[name=currency]:checked') ||
                            card.querySelector('input[type=hidden][name=currency]');
                        return el ? el.value : 'INR';
                    };

                    function summary() {
                        const cur = currency();
                        const opt = options[select.value];
                        const base = opt ? opt[cur.toLowerCase()] : null;
                        const set = (cls, txt) => {
                            const el = card.querySelector(cls);
                            if (el) el.textContent = txt;
                        };
                        if (!base) {
                            ['.sum-base', '.sum-tax', '.sum-total'].forEach(c => set(c, '—'));
                            return;
                        }
                        const taxAmt = Math.round(base * tax) / 100; // same rounding as the server
                        set('.sum-base', money(cur, base));
                        set('.sum-tax', money(cur, taxAmt));
                        set('.sum-total', money(cur, base + taxAmt));
                    }

                    // Fill the amount dropdown with options priced in this card's currency.
                    function rebuild() {
                        const cur = currency();
                        const key = cur.toLowerCase();
                        const keep = select.value !== '' ? select.value : wanted;
                        const available = options.map((o, i) => [o, i]).filter(([o]) => o[key]);

                        select.innerHTML = '';
                        select.add(new Option(available.length ? 'Select amount' : 'No amounts available in ' + cur,
                            ''));
                        available.forEach(([o, i]) => select.add(new Option(o.label + ' — ' + money(cur, o[key]),
                            i)));

                        if (keep && available.some(([, i]) => String(i) === String(keep))) {
                            select.value = keep;
                        } else if (available.length === 1) {
                            select.value = available[0][1];
                        }
                        summary();
                    }

                    card.showError = msg => {
                        errorBox.textContent = msg;
                        errorBox.classList.remove('d-none');
                        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    };

                    // Payer details valid + this card's own fields (amount, UTR) valid.
                    card.validate = () => {
                        errorBox.classList.add('d-none');
                        if (!validPayer()) return false;
                        if (!card.checkValidity()) {
                            card.reportValidity();
                            return false;
                        }
                        return true;
                    };

                    card.payload = () => Object.assign(payerData(), {
                        currency: currency(),
                        option: select.value
                    });

                    card.querySelectorAll('input[name=currency]').forEach(r => r.addEventListener('change', rebuild));
                    select.addEventListener('change', () => {
                        wanted = select.value;
                        summary();
                    });
                    rebuild();
                    return card;
                }

                const cards = {};
                document.querySelectorAll('.pay-card').forEach(c => cards[c.dataset.method] = setupCard(c));

                // ---- QR / Bank: normal form post, carrying the shared payer details along
                ['qr', 'bank'].forEach(m => {
                    const card = cards[m];
                    if (!card) return;
                    card.addEventListener('submit', e => {
                        if (!card.validate()) {
                            e.preventDefault();
                            return;
                        }
                        card.querySelectorAll('input.payer-copy').forEach(el => el.remove());
                        Object.entries(payerData()).forEach(([k, v]) => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = k;
                            input.value = v;
                            input.className = 'payer-copy';
                            card.appendChild(input);
                        });
                    });
                });

                // ---- Gateway cards never submit as forms (e.g. Enter key)
                ['razorpay', 'paypal'].forEach(m => cards[m] && cards[m].addEventListener('submit', e => e
                    .preventDefault()));

                // ---- Razorpay
                if (cards.razorpay) {
                    const card = cards.razorpay;
                    const btn = card.querySelector('.razorpay-btn');
                    btn.addEventListener('click', async () => {
                        if (!card.validate()) return;
                        btn.disabled = true;
                        try {
                            const order = await postJSON('{{ url('payment/razorpay/order') }}', card.payload());
                            const rzp = new Razorpay({
                                key: order.key,
                                amount: order.amount,
                                currency: order.currency,
                                order_id: order.order_id,
                                name: order.name,
                                description: order.description,
                                prefill: order.prefill,
                                theme: { color: '#4571ff' },
                                handler: async function(resp) {
                                    try {
                                        const result = await postJSON(
                                            '{{ url('payment/razorpay/verify') }}',
                                            Object.assign({ reference: order.reference }, resp));
                                        window.location = result.redirect;
                                    } catch (err) {
                                        card.showError(err.message + ' Reference: ' + order.reference);
                                    }
                                },
                                modal: { ondismiss: () => btn.disabled = false },
                            });
                            rzp.on('payment.failed', resp => card.showError(resp.error.description ||
                                'Payment failed. Please try again.'));
                            rzp.open();
                        } catch (err) {
                            card.showError(err.message);
                            btn.disabled = false;
                        }
                    });
                }

                // ---- PayPal
                if (cards.paypal && window.paypal) {
                    const card = cards.paypal;
                    paypal.Buttons({
                        style: { layout: 'vertical', label: 'pay' },
                        onClick: (data, actions) => card.validate() ? actions.resolve() : actions.reject(),
                        createOrder: async () => {
                            try {
                                const order = await postJSON('{{ url('payment/paypal/order') }}', card.payload());
                                return order.id;
                            } catch (err) {
                                card.showError(err.message);
                                throw err;
                            }
                        },
                        onApprove: async data => {
                            try {
                                const result = await postJSON('{{ url('payment/paypal/capture') }}', {
                                    order_id: data.orderID
                                });
                                window.location = result.redirect;
                            } catch (err) {
                                card.showError(err.message);
                            }
                        },
                        onError: () => card.showError('PayPal could not process the payment. Please try again.'),
                    }).render('#paypal-buttons');
                }
            })();
        </script>
    @endif
@endsection
