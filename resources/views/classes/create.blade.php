@extends('layouts.app')

@section('title', 'Create Class')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Create New Class</h1>
        <p class="page-subtitle">Add a class section, teacher, room, and monthly fee.</p>
    </div>
    <a href="{{ route('classes.index') }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('classes.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Class Name <span class="text-danger">*</span></label>
                <input type="text" name="class_name" class="form-control" value="{{ old('class_name') }}" placeholder="e.g. Nursery, Prep, 1st" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Section <span class="text-danger">*</span></label>
                <input type="text" name="section" class="form-control" value="{{ old('section', 'A') }}" placeholder="e.g. A, B, C" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Academic Year <span class="text-danger">*</span></label>
                <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', '2026-2027') }}" placeholder="e.g. 2026-2027" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Class Teacher</label>
                <select name="teacher_id" class="form-select">
                    <option value="">Select teacher</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->full_name }} ({{ $teacher->teacher_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Room Number</label>
                <input type="text" name="room_number" class="form-control" value="{{ old('room_number') }}" placeholder="e.g. Room 101">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Monthly Fee (Rs.) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="monthly_fee" class="form-control" value="{{ old('monthly_fee', '') }}" placeholder="e.g. 3500" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Class Capacity <span class="text-danger">*</span></label>
                <input type="number" name="class_capacity" class="form-control" value="{{ old('class_capacity', 40) }}" placeholder="e.g. 40" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Promotion Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" placeholder="e.g. 1, 2, 3">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Create Class</button>
                <a href="{{ route('classes.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
