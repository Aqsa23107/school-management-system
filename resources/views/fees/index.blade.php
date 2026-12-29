@extends('layouts.app')

@section('title', 'Fee Management')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Fee Management</h1>
        <p class="page-subtitle">Generate monthly fees, track partial/pending payments, and print receipts.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#generateMonthlyModal">
                <i class="ri-calendar-check-line me-1"></i> Generate Monthly Fees
            </button>
            <a href="{{ route('fees.create') }}" class="btn btn-sms">
                <i class="ri-add-circle-line me-1"></i> Add Fee Record
            </a>
        </div>
    @endif
</div>

<!-- Fee Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="sms-card p-3">
            <div class="stat-label">Total Collected</div>
            <div class="fw-bold fs-4 text-success">Rs. {{ number_format($summary['total_collected'], 0) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="sms-card p-3">
            <div class="stat-label">Total Pending</div>
            <div class="fw-bold fs-4 text-warning">Rs. {{ number_format($summary['total_pending'], 0) }}</div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-2">
        <div class="sms-card p-3">
            <div class="stat-label">Paid</div>
            <div class="fw-bold fs-4 text-success">{{ $summary['paid_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-2">
        <div class="sms-card p-3">
            <div class="stat-label">Partial</div>
            <div class="fw-bold fs-4 text-warning">{{ $summary['partial_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-4 col-xl-2">
        <div class="sms-card p-3">
            <div class="stat-label">Unpaid</div>
            <div class="fw-bold fs-4 text-danger">{{ $summary['unpaid_count'] }}</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="sms-card p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('fees.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-medium">Search Student / Receipt</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, Admission #, RCP...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Class</label>
            <select name="class_id" class="form-select">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->display_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Month</label>
            <select name="fee_month" class="form-select">
                <option value="">All Months</option>
                @foreach($months as $m)
                    <option value="{{ $m }}" {{ request('fee_month') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Status</label>
            <select name="payment_status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Paid" {{ request('payment_status') === 'Paid' ? 'selected' : '' }}>Paid</option>
                <option value="Partial" {{ request('payment_status') === 'Partial' ? 'selected' : '' }}>Partial</option>
                <option value="Unpaid" {{ request('payment_status') === 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sms w-100"><i class="ri-search-line"></i></button>
            <a href="{{ route('fees.index') }}" class="btn btn-light border"><i class="ri-refresh-line"></i></a>
        </div>
    </form>
</div>

<div class="sms-card p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover sms-table mb-0">
            <thead>
                <tr>
                    <th>Receipt</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Month</th>
                    <th>Total Payable</th>
                    <th>Paid</th>
                    <th>Remaining</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fees as $fee)
                    @php $payable = (float) $fee->total_fee + (float) $fee->late_fee - (float) $fee->discount; @endphp
                    <tr>
                        <td class="fw-medium text-success">{{ $fee->receipt_number }}</td>
                        <td>
                            <div class="fw-semibold">{{ $fee->student?->student_name ?? 'N/A' }}</div>
                            <div class="small text-muted">{{ $fee->admission_number }}</div>
                        </td>
                        <td>{{ $fee->schoolClass?->class_name ?? '—' }}</td>
                        <td>{{ $fee->fee_month }}</td>
                        <td>Rs. {{ number_format($payable, 0) }}</td>
                        <td class="text-success fw-semibold">Rs. {{ number_format((float) $fee->paid_amount, 0) }}</td>
                        <td class="text-warning fw-semibold">Rs. {{ number_format((float) $fee->remaining_amount, 0) }}</td>
                        <td>
                            <span class="badge {{ $fee->payment_status === 'Paid' ? 'badge-soft-success' : ($fee->payment_status === 'Partial' ? 'badge-soft-warning' : 'badge-soft-danger') }}">
                                {{ $fee->payment_status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('fees.show', $fee) }}" class="btn btn-sm btn-light border" title="View / Add Payment">
                                <i class="ri-eye-line"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('fees.receipt', $fee) }}" class="btn btn-sm btn-light border" title="Print Receipt" target="_blank">
                                    <i class="ri-printer-line"></i>
                                </a>
                                <a href="{{ route('fees.edit', $fee) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="ri-edit-line"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                        data-action="{{ route('fees.destroy', $fee) }}"
                                        data-name="{{ $fee->receipt_number }}">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No fee records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $fees->links('pagination::bootstrap-5') }}</div>
</div>

<!-- Generate Monthly Fees Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="generateMonthlyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <form action="{{ route('fees.generate-monthly') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold"><i class="ri-calendar-check-line text-success me-1"></i> Generate Monthly Fees</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Automatically create unpaid fee vouchers for all active students based on their class monthly fee. Existing records for the same month are skipped.</p>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Fee Month <span class="text-danger">*</span></label>
                        <input type="text" name="fee_month" class="form-control" value="{{ date('F Y') }}" placeholder="e.g. December 2026" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Academic Year <span class="text-danger">*</span></label>
                        <input type="text" name="academic_year" class="form-control" value="2026-2027" placeholder="e.g. 2026-2027" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-medium">Class (optional)</label>
                        <select name="class_id" class="form-select">
                            <option value="">All Active Classes</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">{{ $cls->display_name }} (Rs. {{ number_format((float) $cls->monthly_fee, 0) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sms">Generate Vouchers</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
