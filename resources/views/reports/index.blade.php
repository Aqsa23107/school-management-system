@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Reports Center</h1>
        <p class="page-subtitle">Generate, filter, print, and export school management reports as PDF.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <div class="d-flex gap-2">
            <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-outline-success btn-sm">
                <i class="ri-printer-line me-1"></i> Print Report
            </a>
            <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-sms btn-sm">
                <i class="ri-file-pdf-line me-1"></i> Export PDF
            </a>
        </div>
    @endif
</div>

<!-- Filters -->
<div class="sms-card p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-medium">Report Type</label>
            <select name="type" class="form-select">
                <option value="students" {{ $type === 'students' ? 'selected' : '' }}>Total Students Report</option>
                <option value="active_students" {{ $type === 'active_students' ? 'selected' : '' }}>Active Students Report</option>
                <option value="passed_out" {{ $type === 'passed_out' ? 'selected' : '' }}>Passed-Out Students Report</option>
                <option value="teachers" {{ $type === 'teachers' ? 'selected' : '' }}>Teachers Report</option>
                <option value="class_wise" {{ $type === 'class_wise' ? 'selected' : '' }}>Class-wise Students Report</option>
                <option value="monthly_fees" {{ $type === 'monthly_fees' ? 'selected' : '' }}>Monthly Fee Collection Report</option>
                <option value="pending_fees" {{ $type === 'pending_fees' ? 'selected' : '' }}>Pending Fee Report</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Class</label>
            <select name="class_id" class="form-select">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ $classId == $cls->id ? 'selected' : '' }}>{{ $cls->display_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Fee Month</label>
            <select name="fee_month" class="form-select">
                <option value="">All Months</option>
                @foreach($months as $m)
                    <option value="{{ $m }}" {{ $feeMonth === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Status</label>
            <input type="text" name="status" class="form-control" value="{{ $status }}" placeholder="Active, Paid...">
        </div>
        <div class="col-md-1">
            <label class="form-label small fw-medium">From</label>
            <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
        </div>
        <div class="col-md-1">
            <label class="form-label small fw-medium">To</label>
            <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-sms w-100"><i class="ri-filter-3-line"></i></button>
        </div>
    </form>
</div>

<!-- Summary Strip -->
<div class="row g-3 mb-3">
    @foreach($summary as $label => $value)
        <div class="col-sm-6 col-md-4">
            <div class="sms-card p-3">
                <div class="stat-label">{{ $label }}</div>
                <div class="fw-bold fs-4 text-success">{{ $value }}</div>
            </div>
        </div>
    @endforeach
</div>

<!-- Report Table -->
<div class="sms-card p-3 p-md-4">
    <h6 class="fw-bold mb-3">{{ $title }}</h6>
    <div class="table-responsive">
        @if(in_array($type, ['students', 'active_students', 'passed_out']))
            <table class="table table-hover sms-table mb-0">
                <thead>
                    <tr>
                        <th>Admission #</th>
                        <th>Student Name</th>
                        <th>Father Name</th>
                        <th>Class</th>
                        <th>Previous Class</th>
                        <th>Gender</th>
                        <th>Admission Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="fw-medium">{{ $row->admission_number }}</td>
                            <td class="fw-semibold">{{ $row->student_name }}</td>
                            <td>{{ $row->father_name }}</td>
                            <td>{{ $row->schoolClass?->display_name ?? '—' }}</td>
                            <td>{{ $row->previous_class ?: '—' }}</td>
                            <td>{{ $row->gender }}</td>
                            <td>{{ $row->admission_date->format('d M Y') }}</td>
                            <td><span class="badge badge-soft-success">{{ $row->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'teachers')
            <table class="table table-hover sms-table mb-0">
                <thead>
                    <tr>
                        <th>Teacher ID</th>
                        <th>Full Name</th>
                        <th>Qualification</th>
                        <th>Specialization</th>
                        <th>Classes</th>
                        <th>Joining Date</th>
                        <th>Salary</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="fw-medium">{{ $row->teacher_id }}</td>
                            <td class="fw-semibold">{{ $row->full_name }}</td>
                            <td>{{ $row->qualification }}</td>
                            <td>{{ $row->specialization }}</td>
                            <td>{{ $row->classes_count }}</td>
                            <td>{{ $row->joining_date->format('d M Y') }}</td>
                            <td>Rs. {{ number_format((float) $row->salary, 0) }}</td>
                            <td><span class="badge badge-soft-success">{{ $row->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($type === 'class_wise')
            <table class="table table-hover sms-table mb-0">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Academic Year</th>
                        <th>Teacher</th>
                        <th>Total Students</th>
                        <th>Active</th>
                        <th>Passed Out</th>
                        <th>Monthly Fee</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row->display_name }}</td>
                            <td>{{ $row->academic_year }}</td>
                            <td>{{ $row->teacher?->full_name ?? '—' }}</td>
                            <td class="fw-bold">{{ $row->students_count }}</td>
                            <td class="text-success">{{ $row->active_students_count }}</td>
                            <td>{{ $row->passed_out_count }}</td>
                            <td>Rs. {{ number_format((float) $row->monthly_fee, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @else
            <table class="table table-hover sms-table mb-0">
                <thead>
                    <tr>
                        <th>Receipt #</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Month</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Remaining</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="fw-medium">{{ $row->receipt_number }}</td>
                            <td class="fw-semibold">{{ $row->student?->student_name ?? 'N/A' }}</td>
                            <td>{{ $row->schoolClass?->class_name ?? '—' }}</td>
                            <td>{{ $row->fee_month }}</td>
                            <td>Rs. {{ number_format((float) $row->total_fee, 0) }}</td>
                            <td class="text-success">Rs. {{ number_format((float) $row->paid_amount, 0) }}</td>
                            <td class="text-warning">Rs. {{ number_format((float) $row->remaining_amount, 0) }}</td>
                            <td><span class="badge badge-soft-dark">{{ $row->payment_status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
