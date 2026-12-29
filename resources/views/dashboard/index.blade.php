@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Quick overview of Greenwood School.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('students.create') }}" class="btn btn-sms btn-sm">
                <i class="ri-user-add-line me-1"></i> Admit Student
            </a>
            <a href="{{ route('fees.create') }}" class="btn btn-outline-success btn-sm">
                <i class="ri-add-circle-line me-1"></i> Add Fee
            </a>
        </div>
    @endif
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="40">
        <div class="sms-card stat-card">
            <div>
                <div class="stat-label">Total Students</div>
                <div class="stat-value">{{ number_format($stats['total_students']) }}</div>
                <small class="text-success">{{ $stats['active_students'] }} active</small>
            </div>
            <div class="stat-icon"><i class="ri-user-3-line"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="80">
        <div class="sms-card stat-card">
            <div>
                <div class="stat-label">Total Teachers</div>
                <div class="stat-value">{{ number_format($stats['total_teachers']) }}</div>
                <small class="text-muted">Faculty members</small>
            </div>
            <div class="stat-icon dark"><i class="ri-presentation-line"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="120">
        <div class="sms-card stat-card">
            <div>
                <div class="stat-label">Total Classes</div>
                <div class="stat-value">{{ number_format($stats['total_classes']) }}</div>
                <small class="text-muted">Active sections</small>
            </div>
            <div class="stat-icon"><i class="ri-building-2-line"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="160">
        <div class="sms-card stat-card">
            <div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                <small class="text-muted">Portal accounts</small>
            </div>
            <div class="stat-icon dark"><i class="ri-shield-user-line"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="200">
        <div class="sms-card stat-card">
            <div>
                <div class="stat-label">Total Fees Collected</div>
                <div class="stat-value text-success">Rs. {{ number_format($stats['total_fees_collected'], 0) }}</div>
                <small class="text-success">Paid amount</small>
            </div>
            <div class="stat-icon"><i class="ri-wallet-3-line"></i></div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="240">
        <div class="sms-card stat-card">
            <div>
                <div class="stat-label">Pending Fees</div>
                <div class="stat-value text-warning">Rs. {{ number_format($stats['pending_fees'], 0) }}</div>
                <small class="text-muted">Remaining balance</small>
            </div>
            <div class="stat-icon warning"><i class="ri-time-line"></i></div>
        </div>
    </div>
</div>

<!-- Minimal Recent Tables -->
<div class="row g-3">
    <div class="col-lg-6" data-aos="fade-up">
        <div class="sms-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Admissions</h6>
                <a href="{{ route('students.index') }}" class="small text-success fw-semibold text-decoration-none">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover sms-table mb-0">
                    <thead>
                        <tr>
                            <th>Admission #</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAdmissions as $student)
                            <tr>
                                <td class="fw-medium">{{ $student->admission_number }}</td>
                                <td>
                                    <a href="{{ route('students.show', $student) }}" class="text-decoration-none text-dark fw-semibold">
                                        {{ $student->student_name }}
                                    </a>
                                </td>
                                <td>{{ $student->schoolClass?->class_name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $student->status === 'Active' ? 'badge-soft-success' : ($student->status === 'Passed Out' ? 'badge-soft-dark' : 'badge-soft-warning') }}">
                                        {{ $student->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No recent admissions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
        <div class="sms-card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Fee Payments</h6>
                <a href="{{ route('fees.index') }}" class="small text-success fw-semibold text-decoration-none">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover sms-table mb-0">
                    <thead>
                        <tr>
                            <th>Receipt</th>
                            <th>Student</th>
                            <th>Date</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                            <tr>
                                <td class="fw-medium">{{ $payment->receipt_number }}</td>
                                <td>{{ $payment->fee?->student?->student_name ?? 'N/A' }}</td>
                                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                <td class="text-end fw-semibold text-success">Rs. {{ number_format((float) $payment->amount, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No payments recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
