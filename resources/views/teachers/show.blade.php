@extends('layouts.app')

@section('title', 'Teacher Profile')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Teacher Profile</h1>
        <p class="page-subtitle">Teacher ID: <strong class="text-success">{{ $teacher->teacher_id }}</strong></p>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-dark btn-sm"><i class="ri-edit-line me-1"></i> Edit</a>
        @endif
        <a href="{{ route('teachers.index') }}" class="btn btn-light border btn-sm"><i class="ri-arrow-left-line me-1"></i> Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="sms-card p-4 text-center h-100">
            @if($teacher->profile_picture)
                <img src="{{ asset('storage/' . $teacher->profile_picture) }}" alt="{{ $teacher->full_name }}" class="avatar-lg mb-3">
            @else
                <div class="avatar-lg-placeholder mb-3">{{ strtoupper(substr($teacher->full_name, 0, 2)) }}</div>
            @endif
            <h5 class="fw-bold mb-1">{{ $teacher->full_name }}</h5>
            <p class="text-muted small mb-2">{{ $teacher->specialization }}</p>
            <span class="badge {{ $teacher->status === 'Active' ? 'badge-soft-success' : 'badge-soft-warning' }} mb-3">
                {{ $teacher->status }}
            </span>

            <div class="text-start border-top pt-3 small">
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Qualification</span><strong>{{ $teacher->qualification }}</strong></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Experience</span><strong>{{ $teacher->experience }}</strong></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Monthly Salary</span><strong>Rs. {{ number_format((float) $teacher->salary, 2) }}</strong></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Joined</span><strong>{{ $teacher->joining_date->format('d M Y') }}</strong></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="sms-card p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="ri-information-line text-success me-1"></i> Personal Details</h6>
            <div class="row g-3 small">
                <div class="col-sm-6"><div class="text-muted">Father Name</div><div class="fw-semibold">{{ $teacher->father_name }}</div></div>
                <div class="col-sm-6"><div class="text-muted">Gender</div><div class="fw-semibold">{{ $teacher->gender }}</div></div>
                <div class="col-sm-6"><div class="text-muted">Date of Birth</div><div class="fw-semibold">{{ $teacher->date_of_birth->format('d M Y') }}</div></div>
                <div class="col-sm-6"><div class="text-muted">Email</div><div class="fw-semibold">{{ $teacher->email }}</div></div>
                <div class="col-sm-6"><div class="text-muted">Phone Number</div><div class="fw-semibold">{{ $teacher->phone_number }}</div></div>
                <div class="col-12"><div class="text-muted">Address</div><div class="fw-semibold">{{ $teacher->address }}</div></div>
            </div>
        </div>

        <div class="sms-card p-4">
            <h6 class="fw-bold mb-3"><i class="ri-building-2-line text-success me-1"></i> Assigned Classes</h6>
            <div class="table-responsive">
                <table class="table table-hover sms-table mb-0">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Academic Year</th>
                            <th>Room</th>
                            <th>Students</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teacher->classes as $cls)
                            <tr>
                                <td class="fw-semibold">{{ $cls->display_name }}</td>
                                <td>{{ $cls->academic_year }}</td>
                                <td>{{ $cls->room_number ?: '—' }}</td>
                                <td>{{ $cls->students->count() }} / {{ $cls->class_capacity }}</td>
                                <td class="text-end">
                                    <a href="{{ route('classes.show', $cls) }}" class="btn btn-sm btn-light border"><i class="ri-eye-line"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No classes assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
