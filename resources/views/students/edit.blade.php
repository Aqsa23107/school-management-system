@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Student</h1>
        <p class="page-subtitle">Updating record for <strong>{{ $student->student_name }}</strong> ({{ $student->admission_number }})</p>
    </div>
    <a href="{{ route('students.show', $student) }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Admission Number</label>
                <input type="text" class="form-control bg-light" value="{{ $student->admission_number }}" placeholder="Auto-generated" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Student Name <span class="text-danger">*</span></label>
                <input type="text" name="student_name" class="form-control" value="{{ old('student_name', $student->student_name) }}" placeholder="Enter student full name" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Father Name <span class="text-danger">*</span></label>
                <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $student->father_name) }}" placeholder="Enter father / guardian name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select" required>
                    <option value="Male" {{ old('gender', $student->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $student->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender', $student->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Date of Birth <span class="text-danger">*</span></label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Admission Date <span class="text-danger">*</span></label>
                <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', $student->admission_date?->format('Y-m-d')) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Student Email</label>
                <input type="email" name="student_email" class="form-control" value="{{ old('student_email', $student->student_email) }}" placeholder="e.g. student@school.com">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $student->contact_number) }}" placeholder="e.g. 0300-1234567">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Father/Guardian Contact <span class="text-danger">*</span></label>
                <input type="text" name="guardian_contact" class="form-control" value="{{ old('guardian_contact', $student->guardian_contact) }}" placeholder="e.g. 0300-7654321" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Active" {{ old('status', $student->status) === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status', $student->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="Passed Out" {{ old('status', $student->status) === 'Passed Out' ? 'selected' : '' }}>Passed Out</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">Select class</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}" {{ old('class_id', $student->class_id) == $cls->id ? 'selected' : '' }}>
                            {{ $cls->display_name }} ({{ $cls->academic_year }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Section</label>
                <input type="text" name="section" class="form-control" value="{{ old('section', $student->section) }}" placeholder="e.g. A, B, C">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Previous School</label>
                <input type="text" name="previous_school" class="form-control" value="{{ old('previous_school', $student->previous_school) }}" placeholder="Enter previous school name">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Profile Picture</label>
                <input type="file" name="profile_picture" class="form-control" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Address <span class="text-danger">*</span></label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $student->address) }}" placeholder="Enter complete residential address" required>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
