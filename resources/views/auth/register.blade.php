@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="auth-card row g-0" data-aos="fade-up">
    <div class="col-md-5 auth-side d-none d-md-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-2 mb-4">
                <div class="bg-white text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 24px;">
                    <i class="ri-graduation-cap-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Greenwood School</h5>
                    <small class="opacity-75">Management System</small>
                </div>
            </div>
            <h3 class="fw-bold mb-3">Create Your Account</h3>
            <p class="opacity-75 small">
                Register to access your school dashboard and manage your personal profile.
            </p>
        </div>

        <div class="small opacity-75">
            Already registered? Sign in with your email and password.
        </div>
    </div>

    <div class="col-md-7 p-4 p-lg-5">
        <h4 class="fw-bold mb-1">Register</h4>
        <p class="text-muted small mb-4">Fill in your details below.</p>

        @include('partials.alerts')

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter full name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="e.g. you@school.com" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="e.g. 0300-1234567">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Address</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Enter address">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                </div>

                <div class="col-12 pt-1">
                    <button type="submit" class="btn btn-sms w-100 py-2 fw-semibold mb-3">
                        <i class="ri-user-add-line me-1"></i> Create Account
                    </button>
                    <p class="text-center small text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Sign In</a>
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
