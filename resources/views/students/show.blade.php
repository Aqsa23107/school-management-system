@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Student Profile</h1>
        <p class="page-subtitle">Admission Number: <strong class="text-success">{{ $student->admission_number }}</strong></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('students.admission-form', $student) }}" class="btn btn-outline-success btn-sm" target="_blank">
                <i class="ri-printer-line me-1"></i> Print Admission Form
            </a>
            <a href="{{ route('students.admission-pdf', $student) }}" class="btn btn-sms btn-sm">
                <i class="ri-file-pdf-line me-1"></i> Download PDF
            </a>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-dark btn-sm">
                <i class="ri-edit-line me-1"></i> Edit
            </a>
        @endif
        <a href="{{ route('students.index') }}" class="btn btn-light border btn-sm">
            <i class="ri-arrow-left-line me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4" data-aos="fade-up">
        <div class="sms-card p-4 text-center h-100">
            @if($student->profile_picture)
                <img src="{{ asset('storage/' . $student->profile_picture) }}" alt="{{ $student->student_name }}" class="avatar-lg mb-3">
            @else
                <div class="avatar-lg-placeholder mb-3">{{ strtoupper(substr($student->student_name, 0, 2)) }}</div>
            @endif
            <h5 class="fw-bold mb-1">{{ $student->student_name }}</h5>
            <p class="text-muted small mb-2">S/O or D/O {{ $student->father_name }}</p>
            <span class="badge {{ $student->status === 'Active' ? 'badge-soft-success' : ($student->status === 'Passed Out' ? 'badge-soft-dark' : 'badge-soft-warning') }} mb-3">
                {{ $student->status }}
            </span>

            <div class="text-start border-top pt-3 small">
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Class</span>
                    <strong>{{ $student->schoolClass?->display_name ?? 'Unassigned' }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Previous Class</span>
                    <strong>{{ $student->previous_class ?? '—' }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Section</span>
                    <strong>{{ $student->section ?? '—' }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Gender</span>
                    <strong>{{ $student->gender }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">Admission Date</span>
                    <strong>{{ $student->admission_date->format('d M Y') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
        <div class="sms-card p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="ri-information-line text-success me-1"></i> Personal &amp; Guardian Details</h6>
            <div class="row g-3 small">
                <div class="col-sm-6">
                    <div class="text-muted">Date of Birth</div>
                    <div class="fw-semibold">{{ $student->date_of_birth->format('d M Y') }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Student Email</div>
                    <div class="fw-semibold">{{ $student->student_email ?: '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Contact Number</div>
                    <div class="fw-semibold">{{ $student->contact_number ?: '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Guardian Contact</div>
                    <div class="fw-semibold">{{ $student->guardian_contact }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Previous School</div>
                    <div class="fw-semibold">{{ $student->previous_school ?: '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Class Teacher</div>
                    <div class="fw-semibold">{{ $student->schoolClass?->teacher?->full_name ?? 'Not assigned' }}</div>
                </div>
                <div class="col-12">
                    <div class="text-muted">Residential Address</div>
                    <div class="fw-semibold">{{ $student->address }}</div>
                </div>
            </div>
        </div>

        <div class="sms-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="ri-money-dollar-circle-line text-success me-1"></i> Fee History</h6>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('fees.create') }}" class="btn btn-sm btn-outline-success">Add Fee</a>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-hover sms-table mb-0">
                    <thead>
                        <tr>
                            <th>Receipt</th>
                            <th>Month</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->fees as $fee)
                            <tr>
                                <td class="fw-medium">{{ $fee->receipt_number }}</td>
                                <td>{{ $fee->fee_month }}</td>
                                <td>Rs. {{ number_format((float) $fee->total_fee, 0) }}</td>
                                <td class="text-success">Rs. {{ number_format((float) $fee->paid_amount, 0) }}</td>
                                <td class="text-warning">Rs. {{ number_format((float) $fee->remaining_amount, 0) }}</td>
                                <td>
                                    <span class="badge {{ $fee->payment_status === 'Paid' ? 'badge-soft-success' : ($fee->payment_status === 'Partial' ? 'badge-soft-warning' : 'badge-soft-danger') }}">
                                        {{ $fee->payment_status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('fees.show', $fee) }}" class="btn btn-sm btn-light border"><i class="ri-eye-line"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-3">No fee records for this student yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
