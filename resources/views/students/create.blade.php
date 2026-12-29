@extends('layouts.app')

@section('title', 'Admit New Student')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Admit New Student</h1>
        <p class="page-subtitle">Admission Number: <strong class="text-success">{{ $nextAdmissionNumber }}</strong></p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Admission Number</label>
                <input type="text" class="form-control bg-light" value="{{ $nextAdmissionNumber }}" placeholder="Auto-generated" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Student Name <span class="text-danger">*</span></label>
                <input type="text" name="student_name" class="form-control" value="{{ old('student_name') }}" placeholder="Enter student full name" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Father Name <span class="text-danger">*</span></label>
                <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" placeholder="Enter father / guardian name" required>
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
                <label class="form-label fw-medium">Admission Date <span class="text-danger">*</span></label>
                <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', date('Y-m-d')) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Student Email</label>
                <input type="email" name="student_email" class="form-control" value="{{ old('student_email') }}" placeholder="e.g. student@school.com">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}" placeholder="e.g. 0300-1234567">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Father/Guardian Contact <span class="text-danger">*</span></label>
                <input type="text" name="guardian_contact" class="form-control" value="{{ old('guardian_contact') }}" placeholder="e.g. 0300-7654321" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="Passed Out" {{ old('status') === 'Passed Out' ? 'selected' : '' }}>Passed Out</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">Select class</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ old('class_id') == $cls->id ? 'selected' : '' }}>
                            {{ $cls->display_name }} ({{ $cls->academic_year }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Section</label>
                <input type="text" name="section" class="form-control" value="{{ old('section', 'A') }}" placeholder="e.g. A, B, C">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Previous School</label>
                <input type="text" name="previous_school" class="form-control" value="{{ old('previous_school') }}" placeholder="Enter previous school name">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Address <span class="text-danger">*</span></label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Enter complete residential address" required>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Save Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
