@extends('layouts.app')

@section('title', 'Fee Details')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Fee Record: {{ $fee->receipt_number }}</h1>
        <p class="page-subtitle">{{ $fee->student?->student_name }} ({{ $fee->admission_number }}) &bull; {{ $fee->fee_month }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if(auth()->user()->isAdmin())
            @if((float) $fee->remaining_amount > 0)
                <button type="button" class="btn btn-sms btn-sm" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                    <i class="ri-money-dollar-circle-line me-1"></i> Add Payment
                </button>
            @endif
            <a href="{{ route('fees.receipt', $fee) }}" class="btn btn-outline-success btn-sm" target="_blank">
                <i class="ri-printer-line me-1"></i> Print Receipt
            </a>
            <a href="{{ route('fees.receipt-pdf', $fee) }}" class="btn btn-dark btn-sm">
                <i class="ri-file-pdf-line me-1"></i> Download PDF
            </a>
            <a href="{{ route('fees.edit', $fee) }}" class="btn btn-light border btn-sm">
                <i class="ri-edit-line me-1"></i> Edit
            </a>
        @endif
        <a href="{{ route('fees.index') }}" class="btn btn-light border btn-sm"><i class="ri-arrow-left-line me-1"></i> Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3"><div class="sms-card p-3"><div class="stat-label">Total Fee</div><div class="fw-bold fs-4">Rs. {{ number_format((float) $fee->total_fee, 2) }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="sms-card p-3"><div class="stat-label">Discount / Late Fee</div><div class="fw-bold fs-6">-{{ number_format((float) $fee->discount, 0) }} / +{{ number_format((float) $fee->late_fee, 0) }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="sms-card p-3"><div class="stat-label">Paid Amount</div><div class="fw-bold fs-4 text-success">Rs. {{ number_format((float) $fee->paid_amount, 2) }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="sms-card p-3"><div class="stat-label">Remaining Balance</div><div class="fw-bold fs-4 text-warning">Rs. {{ number_format((float) $fee->remaining_amount, 2) }}</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="sms-card p-4 h-100">
            <h6 class="fw-bold mb-3">Voucher Summary</h6>
            <div class="small">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Receipt Number</span><strong>{{ $fee->receipt_number }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Student</span><strong>{{ $fee->student?->student_name }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Class</span><strong>{{ $fee->schoolClass?->display_name ?? '—' }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Fee Month</span><strong>{{ $fee->fee_month }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Academic Year</span><strong>{{ $fee->academic_year }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Last Payment Method</span><strong>{{ $fee->payment_method ?: '—' }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Payment Status</span>
                    <span class="badge {{ $fee->payment_status === 'Paid' ? 'badge-soft-success' : ($fee->payment_status === 'Partial' ? 'badge-soft-warning' : 'badge-soft-danger') }}">
                        {{ $fee->payment_status }}
                    </span>
                </div>
                <div class="pt-2"><span class="text-muted d-block">Notes:</span>{{ $fee->notes ?: 'No notes.' }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="sms-card p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="ri-history-line text-success me-1"></i> Payment Installments</h6>
            <div class="table-responsive">
                <table class="table table-hover sms-table mb-0">
                    <thead>
                        <tr>
                            <th>Receipt #</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Recorded By</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fee->payments as $payment)
                            <tr>
                                <td class="fw-medium">{{ $payment->receipt_number }}</td>
                                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                <td><span class="badge badge-soft-dark">{{ $payment->payment_method }}</span></td>
                                <td>{{ $payment->recorder?->name ?? 'System' }}</td>
                                <td class="text-end fw-semibold text-success">Rs. {{ number_format((float) $payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
@if(auth()->user()->isAdmin() && (float) $fee->remaining_amount > 0)
<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <form action="{{ route('fees.payments.store', $fee) }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Record Fee Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        Remaining balance: <strong class="text-success">Rs. {{ number_format((float) $fee->remaining_amount, 2) }}</strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Amount (Rs.) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control" value="{{ $fee->remaining_amount }}" placeholder="Enter payment amount" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Online">Online</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-medium">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional payment note"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sms">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
