@extends('adminpanel/layout')

@section('title', 'Payments')
@section('breadcrumb', 'Payment Transactions')

@section('content')
    <section class="content p-3">
        <div class="container-fluid">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <h4 class="mb-0">Payment Transactions</h4>
                <form method="GET" action="{{ url('payment-transactions') }}" class="d-flex gap-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All statuses</option>
                        @foreach (\App\Models\Payment::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="method" class="form-select form-select-sm">
                        <option value="">All methods</option>
                        @foreach (\App\Models\Payment::METHODS as $key => $label)
                            <option value="{{ $key }}" {{ request('method') === $key ? 'selected' : '' }}>
                                {{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary">Filter</button>
                </form>
            </div>

            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-sm align-middle mb-0" style="font-size: 13px">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Payer</th>
                                <th>Journal / Manuscript</th>
                                <th>Method</th>
                                <th class="text-end">Amount</th>
                                <th>Status</th>
                                <th>Gateway / Txn Ref</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $p)
                                <tr>
                                    <td class="text-nowrap">{{ $p->created_at->format('d M Y H:i') }}</td>
                                    <td><b>{{ $p->reference }}</b></td>
                                    <td>
                                        {{ $p->name }}<br>
                                        <small class="text-muted">{{ $p->email }}{{ $p->phone ? ' · ' . $p->phone : '' }}</small>
                                    </td>
                                    <td>
                                        {{ optional($p->journal)->j_name ?? '—' }}<br>
                                        <small class="text-muted">{{ $p->manuscript_id ?: '' }}
                                            {{ $p->purpose ? '· ' . $p->purpose : '' }}</small>
                                    </td>
                                    <td>{{ \App\Models\Payment::METHODS[$p->method] ?? $p->method }}</td>
                                    <td class="text-end text-nowrap">
                                        <b>{{ $p->currency }} {{ number_format($p->amount, 2) }}</b>
                                        @if ($p->tax_amount > 0)
                                            <br><small class="text-muted">{{ number_format($p->base_amount, 2) }} +
                                                {{ $p->tax_percent + 0 }}% tax</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $p->statusBadge() }}">{{ $p->statusLabel() }}</span>
                                        @if ($p->admin_note)
                                            <br><small class="text-muted">{{ $p->admin_note }}</small>
                                        @endif
                                    </td>
                                    <td style="max-width: 200px; word-break: break-all">
                                        @if ($p->gateway_payment_id)
                                            <small>{{ $p->gateway_payment_id }}</small><br>
                                        @endif
                                        @if ($p->transaction_ref)
                                            <small>Ref: {{ $p->transaction_ref }}</small><br>
                                        @endif
                                        @if ($p->proof_file)
                                            <a href="{{ url('assets/payments/proofs/' . $p->proof_file) }}"
                                                target="_blank"><small><i class="fas fa-paperclip"></i> Proof</small></a>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if (in_array($p->method, ['qr', 'bank']) && $p->status !== 'paid')
                                            <form method="POST" action="{{ url('payment-transactions/' . $p->id . '/status') }}"
                                                class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="paid">
                                                <button class="btn btn-sm btn-success"
                                                    onclick="return confirm('Mark {{ $p->reference }} as paid?')">Verify</button>
                                            </form>
                                        @endif
                                        @if (in_array($p->method, ['qr', 'bank']) && $p->status === 'pending_verification')
                                            <form method="POST" action="{{ url('payment-transactions/' . $p->id . '/status') }}"
                                                class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <input type="hidden" name="admin_note" value="">
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="var n = prompt('Reason for rejection (optional)'); if (n === null) return false; this.form.admin_note.value = n; return true;">Reject</button>
                                            </form>
                                        @endif
                                        @if (in_array($p->method, ['paypal', 'razorpay']) && $p->status !== 'paid' && $p->gateway_order_id)
                                            <form method="POST" action="{{ url('payment-transactions/' . $p->id . '/sync') }}"
                                                class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-primary"
                                                    title="Check the gateway for a completed payment">Re-check</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted p-4">No payments yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                {{ $payments->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </section>
@endsection
