@extends('layouts.app')

@section('title', 'Edit Class')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Class</h1>
        <p class="page-subtitle">Updating <strong>{{ $schoolClass->display_name }}</strong></p>
    </div>
    <a href="{{ route('classes.index') }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('classes.update', $schoolClass) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Class Name <span class="text-danger">*</span></label>
                <input type="text" name="class_name" class="form-control" value="{{ old('class_name', $schoolClass->class_name) }}" placeholder="e.g. Nursery, Prep, 1st" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Section <span class="text-danger">*</span></label>
                <input type="text" name="section" class="form-control" value="{{ old('section', $schoolClass->section) }}" placeholder="e.g. A, B, C" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Academic Year <span class="text-danger">*</span></label>
                <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $schoolClass->academic_year) }}" placeholder="e.g. 2026-2027" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Class Teacher</label>
                <select name="teacher_id" class="form-select">
                    <option value="">Select teacher</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ old('teacher_id', $schoolClass->teacher_id) == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->full_name }} ({{ $teacher->teacher_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Room Number</label>
                <input type="text" name="room_number" class="form-control" value="{{ old('room_number', $schoolClass->room_number) }}" placeholder="e.g. Room 101">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Monthly Fee (Rs.) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="monthly_fee" class="form-control" value="{{ old('monthly_fee', $schoolClass->monthly_fee) }}" placeholder="e.g. 3500" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Class Capacity <span class="text-danger">*</span></label>
                <input type="number" name="class_capacity" class="form-control" value="{{ old('class_capacity', $schoolClass->class_capacity) }}" placeholder="e.g. 40" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Promotion Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $schoolClass->sort_order) }}" placeholder="e.g. 1, 2, 3">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Active" {{ old('status', $schoolClass->status) === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status', $schoolClass->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Update Class</button>
                <a href="{{ route('classes.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
