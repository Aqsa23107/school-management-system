@extends('layouts.guest')

@section('title', 'Sign In')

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
            <h3 class="fw-bold mb-3">Welcome Back!</h3>
            <p class="opacity-75 small mb-4">
                Simple, clean school management for students, teachers, classes, fees, and reports.
            </p>
        </div>

        <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.12);">
            <div class="small fw-semibold mb-2"><i class="ri-key-2-line me-1"></i> Demo Credentials</div>
            <div class="small opacity-90"><strong>Admin:</strong> admin@school.com / admin123</div>
            <div class="small opacity-90"><strong>User:</strong> user@school.com / user123</div>
        </div>
    </div>

    <div class="col-md-7 p-4 p-lg-5">
        <div class="d-md-none text-center mb-4">
            <div class="sms-brand-logo mx-auto mb-2"><i class="ri-graduation-cap-fill"></i></div>
            <h5 class="fw-bold mb-0">Greenwood School SMS</h5>
        </div>

        <h4 class="fw-bold mb-1">Sign In</h4>
        <p class="text-muted small mb-4">Enter your email and password to continue.</p>

        @include('partials.alerts')

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="ri-mail-line"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="Enter your email address" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="ri-lock-line"></i></span>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="Enter your password" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
                <a href="{{ route('register') }}" class="small text-success fw-semibold text-decoration-none">Create account</a>
            </div>

            <button type="submit" class="btn btn-sms w-100 py-2 fw-semibold">
                <i class="ri-login-box-line me-1"></i> Sign In
            </button>
        </form>
    </div>
</div>
@endsection
