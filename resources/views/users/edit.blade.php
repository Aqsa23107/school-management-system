@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit User</h1>
        <p class="page-subtitle">Update account details for <strong>{{ $user->name }}</strong>.</p>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-light border"><i class="ri-arrow-left-line me-1"></i> Back</a>
</div>

<div class="sms-card p-4">
    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" placeholder="Enter full name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" placeholder="e.g. user@school.com" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select" required>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="e.g. 0300-1234567">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Enter address">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-medium">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter new password">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-medium">Avatar</label>
                <input type="file" name="avatar" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sms px-4"><i class="ri-save-line me-1"></i> Update User</button>
                <a href="{{ route('users.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
