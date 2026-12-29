@extends('layouts.app')

@section('title', 'Add Teacher')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Add New Teacher</h1>
        <p class="page-subtitle">Teacher ID: <strong class="text-success">{{ $nextTeacherId }}</strong></p>
    </div>
    <a href="{{ route('teachers.index') }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Teacher ID</label>
                <input type="text" class="form-control bg-light" value="{{ $nextTeacherId }}" placeholder="Auto-generated" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" placeholder="Enter teacher full name" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Father Name <span class="text-danger">*</span></label>
                <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" placeholder="Enter father name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select" required>
                    <option value="">Select gender</option>
                    <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Date of Birth <span class="text-danger">*</span></label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Joining Date <span class="text-danger">*</span></label>
                <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date', date('Y-m-d')) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="e.g. teacher@school.com" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" placeholder="e.g. 0300-1234567" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Qualification <span class="text-danger">*</span></label>
                <input type="text" name="qualification" class="form-control" value="{{ old('qualification') }}" placeholder="e.g. M.Sc Mathematics" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Specialization <span class="text-danger">*</span></label>
                <input type="text" name="specialization" class="form-control" value="{{ old('specialization') }}" placeholder="e.g. Mathematics" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Experience <span class="text-danger">*</span></label>
                <input type="text" name="experience" class="form-control" value="{{ old('experience') }}" placeholder="e.g. 5 Years" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Monthly Salary (Rs.) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="salary" class="form-control" value="{{ old('salary', '') }}" placeholder="e.g. 55000" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Address <span class="text-danger">*</span></label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Enter complete address" required>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Save Teacher</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
