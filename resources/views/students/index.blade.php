@extends('layouts.app')

@section('title', 'Student Management')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Student Management</h1>
        <p class="page-subtitle">Manage admissions, profiles, class assignments, and admission forms.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('students.create') }}" class="btn btn-sms">
            <i class="ri-user-add-line me-1"></i> Add New Student
        </a>
    @endif
</div>

<div class="sms-card p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-medium">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, Admission #, Father...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Class</label>
            <select name="class_id" class="form-select">
                <option value="">All Classes</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>
                        {{ $cls->display_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Gender</label>
            <select name="gender" class="form-select">
                <option value="">All</option>
                <option value="Male" {{ request('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ request('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ request('gender') === 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-medium">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="Passed Out" {{ request('status') === 'Passed Out' ? 'selected' : '' }}>Passed Out</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sms w-100"><i class="ri-search-line"></i></button>
            <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="ri-refresh-line"></i></a>
        </div>
    </form>
</div>

<div class="sms-card p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover sms-table mb-0">
            <thead>
                <tr>
                    <th>Admission No</th>
                    <th>Student</th>
                    <th>Father Name</th>
                    <th>Class</th>
                    <th>Gender</th>
                    <th>Guardian Contact</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td class="fw-semibold text-success">{{ $student->admission_number }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($student->profile_picture)
                                    <img src="{{ asset('storage/' . $student->profile_picture) }}" alt="{{ $student->student_name }}" class="avatar-sm">
                                @else
                                    <div class="avatar-placeholder">{{ strtoupper(substr($student->student_name, 0, 2)) }}</div>
                                @endif
                                <div>
                                    <a href="{{ route('students.show', $student) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $student->student_name }}
                                    </a>
                                    <div class="small text-muted">{{ $student->admission_date->format('d M Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $student->father_name }}</td>
                        <td>{{ $student->schoolClass?->display_name ?? 'Unassigned' }}</td>
                        <td>{{ $student->gender }}</td>
                        <td>{{ $student->guardian_contact }}</td>
                        <td>
                            <span class="badge {{ $student->status === 'Active' ? 'badge-soft-success' : ($student->status === 'Passed Out' ? 'badge-soft-dark' : 'badge-soft-warning') }}">
                                {{ $student->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-light border" title="View Profile">
                                <i class="ri-eye-line"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('students.admission-form', $student) }}" class="btn btn-sm btn-light border" title="Print Admission Form">
                                    <i class="ri-printer-line"></i>
                                </a>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="ri-edit-line"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                        data-action="{{ route('students.destroy', $student) }}"
                                        data-name="{{ $student->student_name }}">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No students found matching your criteria.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $students->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
