@extends('layouts.app')

@section('title', 'Teacher Management')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Teacher Management</h1>
        <p class="page-subtitle">Manage faculty profiles, qualifications, salaries, and assigned classes.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('teachers.create') }}" class="btn btn-sms">
            <i class="ri-user-add-line me-1"></i> Add Teacher
        </a>
    @endif
</div>

<div class="sms-card p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('teachers.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-medium">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, ID, email, subject...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Qualification</label>
            <select name="qualification" class="form-select">
                <option value="">All Qualifications</option>
                @foreach($qualifications as $q)
                    <option value="{{ $q }}" {{ request('qualification') === $q ? 'selected' : '' }}>{{ $q }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sms w-100"><i class="ri-search-line"></i></button>
            <a href="{{ route('teachers.index') }}" class="btn btn-light border"><i class="ri-refresh-line"></i></a>
        </div>
    </form>
</div>

<div class="sms-card p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover sms-table mb-0">
            <thead>
                <tr>
                    <th>Teacher ID</th>
                    <th>Teacher</th>
                    <th>Qualification</th>
                    <th>Specialization</th>
                    <th>Classes</th>
                    <th>Salary</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                    <tr>
                        <td class="fw-semibold text-success">{{ $teacher->teacher_id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($teacher->profile_picture)
                                    <img src="{{ asset('storage/' . $teacher->profile_picture) }}" alt="{{ $teacher->full_name }}" class="avatar-sm">
                                @else
                                    <div class="avatar-placeholder">{{ strtoupper(substr($teacher->full_name, 0, 2)) }}</div>
                                @endif
                                <div>
                                    <a href="{{ route('teachers.show', $teacher) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $teacher->full_name }}
                                    </a>
                                    <div class="small text-muted">{{ $teacher->phone_number }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $teacher->qualification }}</td>
                        <td>{{ $teacher->specialization }}</td>
                        <td><span class="badge badge-soft-dark">{{ $teacher->classes_count }} class(es)</span></td>
                        <td>Rs. {{ number_format((float) $teacher->salary, 0) }}</td>
                        <td>
                            <span class="badge {{ $teacher->status === 'Active' ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                {{ $teacher->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-light border" title="View">
                                <i class="ri-eye-line"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="ri-edit-line"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                        data-action="{{ route('teachers.destroy', $teacher) }}"
                                        data-name="{{ $teacher->full_name }}">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No teachers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $teachers->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
