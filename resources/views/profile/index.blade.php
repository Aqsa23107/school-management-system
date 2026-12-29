@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">My Profile</h1>
        <p class="page-subtitle">Manage your personal information and security settings.</p>
    </div>
</div>

<!-- Profile Header Card -->
<div class="sms-card mb-4 overflow-hidden" data-aos="fade-up">
    <div class="profile-banner"></div>
    <div class="px-4 pb-4">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-end gap-3">
                <div class="profile-avatar-wrap">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                             class="rounded-circle profile-avatar-ring" width="104" height="104" style="object-fit: cover;">
                    @else
                        <div class="rounded-circle profile-avatar-ring bg-white text-success d-flex align-items-center justify-content-center fw-bold"
                             style="width: 104px; height: 104px; font-size: 2rem;">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
                <div class="pt-2">
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <div class="d-flex flex-wrap align-items-center gap-2 text-muted small">
                        <span><i class="ri-mail-line me-1"></i>{{ $user->email }}</span>
                        <span>&bull;</span>
                        <span><i class="ri-phone-line me-1"></i>{{ $user->phone ?: 'No phone added' }}</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $user->isAdmin() ? 'badge-soft-success' : 'badge-soft-dark' }} px-3 py-2">
                    <i class="ri-shield-user-line me-1"></i>{{ ucfirst($user->role) }}
                </span>
                <span class="badge {{ $user->status === 'active' ? 'badge-soft-success' : 'badge-soft-danger' }} px-3 py-2">
                    {{ ucfirst($user->status) }}
                </span>
            </div>
        </div>

        <div class="row g-3 mt-3 pt-3 border-top small text-muted">
            <div class="col-md-6">
                <i class="ri-map-pin-line text-success me-1"></i>
                <strong class="text-dark">Address:</strong> {{ $user->address ?: 'Not provided' }}
            </div>
            <div class="col-md-6 text-md-end">
                <i class="ri-calendar-line text-success me-1"></i>
                <strong class="text-dark">Member since:</strong> {{ $user->created_at?->format('d M Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Profile Forms (Tabs) -->
<div class="sms-card p-3 p-md-4" data-aos="fade-up" data-aos-delay="80">
    <ul class="nav nav-pills gap-2 mb-4 pb-3 border-bottom" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="edit-tab" data-bs-toggle="pill" data-bs-target="#edit-pane" type="button" role="tab">
                <i class="ri-user-line me-1"></i> Profile Details
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="password-tab" data-bs-toggle="pill" data-bs-target="#password-pane" type="button" role="tab">
                <i class="ri-lock-password-line me-1"></i> Change Password
            </button>
        </li>
    </ul>

    <div class="tab-content" id="profileTabContent">
        <!-- Edit Profile -->
        <div class="tab-pane fade show active" id="edit-pane" role="tabpanel">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" placeholder="Enter full name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" placeholder="Enter email address" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="e.g. 0300-1234567">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Profile Picture</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Enter your address">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-sms px-4">
                            <i class="ri-save-line me-1"></i> Save Profile
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="tab-pane fade" id="password-pane" role="tabpanel">
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter new password" required>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark px-4">
                            <i class="ri-shield-keyhole-line me-1"></i> Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
#profileTabs .nav-link {
    color: var(--sms-dark);
    font-weight: 500;
    border-radius: 10px;
}
#profileTabs .nav-link.active {
    background-color: var(--sms-primary);
    color: #ffffff;
}
</style>
@endpush
