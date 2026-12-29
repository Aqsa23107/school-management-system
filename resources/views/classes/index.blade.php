@extends('layouts.app')

@section('title', 'Classes Management')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">Classes Management</h1>
        <p class="page-subtitle">Manage classes, sections, assigned teachers, fees, and student promotions.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('classes.create') }}" class="btn btn-sms">
            <i class="ri-add-circle-line me-1"></i> Create Class
        </a>
    @endif
</div>

<div class="sms-card p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('classes.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-medium">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Class name, section, room...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Academic Year</label>
            <select name="academic_year" class="form-select">
                <option value="">All Years</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year }}" {{ request('academic_year') === $year ? 'selected' : '' }}>{{ $year }}</option>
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
            <a href="{{ route('classes.index') }}" class="btn btn-light border"><i class="ri-refresh-line"></i></a>
        </div>
    </form>
</div>

<div class="sms-card p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover sms-table mb-0">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Academic Year</th>
                    <th>Class Teacher</th>
                    <th>Room</th>
                    <th>Monthly Fee</th>
                    <th>Students / Capacity</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $cls)
                    <tr>
                        <td>
                            <a href="{{ route('classes.show', $cls) }}" class="fw-semibold text-dark text-decoration-none">
                                {{ $cls->class_name }} <span class="badge badge-soft-success ms-1">Sec {{ $cls->section }}</span>
                            </a>
                        </td>
                        <td>{{ $cls->academic_year }}</td>
                        <td>{{ $cls->teacher?->full_name ?? 'Not assigned' }}</td>
                        <td>{{ $cls->room_number ?: '—' }}</td>
                        <td class="fw-semibold text-success">Rs. {{ number_format((float) $cls->monthly_fee, 0) }}</td>
                        <td>{{ $cls->students_count }} / {{ $cls->class_capacity }}</td>
                        <td>
                            <span class="badge {{ $cls->status === 'Active' ? 'badge-soft-success' : 'badge-soft-warning' }}">
                                {{ $cls->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('classes.show', $cls) }}" class="btn btn-sm btn-light border" title="View Students & Promote">
                                <i class="ri-eye-line"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('classes.edit', $cls) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="ri-edit-line"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                        data-action="{{ route('classes.destroy', $cls) }}"
                                        data-name="{{ $cls->display_name }}">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No classes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $classes->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
