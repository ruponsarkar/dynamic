@extends('layouts.app')

@section('title', 'Payment Status')

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card-c p-4 text-center">
                    @if ($payment->status === 'paid')
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3.5rem"></i>
                        <h3 class="fw-bold mt-2">Payment successful</h3>
                        <p class="text-muted">Thank you. A record of this payment has been saved.</p>
                    @elseif ($payment->status === 'pending_verification')
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 3.5rem"></i>
                        <h3 class="fw-bold mt-2">Payment submitted</h3>
                        <p class="text-muted">
                            {{ session('message') ?? 'Your payment details will be verified by our team.' }}
                        </p>
                    @elseif (in_array($payment->status, ['failed', 'rejected']))
                        <i class="bi bi-x-circle-fill text-danger" style="font-size: 3.5rem"></i>
                        <h3 class="fw-bold mt-2">Payment {{ $payment->status === 'rejected' ? 'rejected' : 'failed' }}</h3>
                        <p class="text-muted">Please <a href="{{ url('payment') }}">try again</a> or contact us
                            with the reference below.</p>
                    @else
                        <i class="bi bi-clock text-secondary" style="font-size: 3.5rem"></i>
                        <h3 class="fw-bold mt-2">Payment not completed</h3>
                        <p class="text-muted">If you were charged, contact us with the reference below.</p>
                    @endif

                    <table class="table table-bordered text-start mt-3">
                        <tr>
                            <th>Reference</th>
                            <td><b>{{ $payment->reference }}</b></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="badge bg-{{ $payment->statusBadge() }}">{{ $payment->statusLabel() }}</span>
                            </td>
                        </tr>
                        @if ($payment->purpose)
                            <tr>
                                <th>For</th>
                                <td>{{ $payment->purpose }}</td>
                            </tr>
                        @endif
                        @if ($payment->tax_amount > 0)
                            <tr>
                                <th>Amount</th>
                                <td>{{ $payment->currency }} {{ number_format($payment->base_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Tax ({{ $payment->tax_percent + 0 }}%)</th>
                                <td>{{ $payment->currency }} {{ number_format($payment->tax_amount, 2) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Total {{ in_array($payment->status, ['paid']) ? 'paid' : 'payable' }}</th>
                            <td><b>{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</b></td>
                        </tr>
                        <tr>
                            <th>Method</th>
                            <td>{{ \App\Models\Payment::METHODS[$payment->method] ?? $payment->method }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $payment->name }}</td>
                        </tr>
                        @if ($payment->manuscript_id)
                            <tr>
                                <th>Manuscript ID</th>
                                <td>{{ $payment->manuscript_id }}</td>
                            </tr>
                        @endif
                        @if ($payment->transaction_ref)
                            <tr>
                                <th>Transaction Ref</th>
                                <td>{{ $payment->transaction_ref }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Date</th>
                            <td>{{ ($payment->paid_at ?? $payment->created_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>

                    <button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i>
                        Print</button>
                    <a href="{{ url('/') }}" class="btn btn-primary">Home</a>
                </div>
            </div>
        </div>
    </div>
@endsection
