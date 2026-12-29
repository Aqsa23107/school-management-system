@extends('layouts.app')

@section('title', 'Edit Fee Record')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Fee Record</h1>
        <p class="page-subtitle">Receipt: <strong class="text-success">{{ $fee->receipt_number }}</strong> — {{ $fee->student?->student_name }}</p>
    </div>
    <a href="{{ route('fees.show', $fee) }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('fees.update', $fee) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Fee Month <span class="text-danger">*</span></label>
                <input type="text" name="fee_month" class="form-control" value="{{ old('fee_month', $fee->fee_month) }}" placeholder="e.g. December 2026" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Academic Year <span class="text-danger">*</span></label>
                <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $fee->academic_year) }}" placeholder="e.g. 2026-2027" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Total Fee (Rs.) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="total_fee" id="totalFee" class="form-control calc-field" value="{{ old('total_fee', $fee->total_fee) }}" placeholder="e.g. 4500" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Discount (Rs.)</label>
                <input type="number" step="0.01" name="discount" id="discount" class="form-control calc-field" value="{{ old('discount', $fee->discount) }}" placeholder="e.g. 200">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Late Fee (Rs.)</label>
                <input type="number" step="0.01" name="late_fee" id="lateFee" class="form-control calc-field" value="{{ old('late_fee', $fee->late_fee) }}" placeholder="e.g. 100">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Paid Amount (Rs.)</label>
                <input type="number" step="0.01" name="paid_amount" id="paidAmount" class="form-control calc-field" value="{{ old('paid_amount', $fee->paid_amount) }}" placeholder="e.g. 4500">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Remaining Balance</label>
                <div class="form-control bg-light fw-bold text-success" id="remainingPreview">Rs. {{ number_format((float) $fee->remaining_amount, 2) }}</div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', $fee->payment_date?->format('Y-m-d')) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Payment Method</label>
                <select name="payment_method" class="form-select">
                    <option value="">Select payment method</option>
                    <option value="Cash" {{ old('payment_method', $fee->payment_method) === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Bank Transfer" {{ old('payment_method', $fee->payment_method) === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="Online" {{ old('payment_method', $fee->payment_method) === 'Online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Notes</label>
                <input type="text" name="notes" class="form-control" value="{{ old('notes', $fee->notes) }}" placeholder="Optional payment note">
            </div>

            <div class="col-12 pt-1">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Update Fee</button>
                <a href="{{ route('fees.show', $fee) }}" class="btn btn-light border ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const totalFee = document.getElementById('totalFee');
    const discount = document.getElementById('discount');
    const lateFee = document.getElementById('lateFee');
    const paidAmount = document.getElementById('paidAmount');
    const preview = document.getElementById('remainingPreview');

    function calculate() {
        const t = parseFloat(totalFee.value) || 0;
        const d = parseFloat(discount.value) || 0;
        const l = parseFloat(lateFee.value) || 0;
        const p = parseFloat(paidAmount.value) || 0;
        const rem = Math.max(0, t + l - d - p);
        preview.textContent = 'Rs. ' + rem.toFixed(2);
    }

    document.querySelectorAll('.calc-field').forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endpush
