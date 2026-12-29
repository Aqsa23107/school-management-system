<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Greenwood School SMS</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Custom SMS CSS -->
    <link href="{{ asset('css/sms.css') }}" rel="stylesheet">
    

    @stack('styles')
</head>
<body>
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- Sidebar -->
    <aside class="sms-sidebar">
        <a href="{{ route('dashboard') }}" class="sms-brand">
            <div class="sms-brand-logo">
                <i class="ri-graduation-cap-fill"></i>
            </div>
            <div class="sms-brand-text">
                <h6>Greenwood School</h6>
                <small>Management System</small>
            </div>
        </a>

        <nav class="sms-nav">
            <div class="sms-nav-label">Main Menu</div>

            <a href="{{ route('dashboard') }}" class="sms-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="ri-dashboard-line"></i>
                <span>Dashboard</span>
            </a>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}" class="sms-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="ri-shield-user-line"></i>
                    <span>User Management</span>
                </a>
            @endif

            <a href="{{ route('students.index') }}" class="sms-nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="ri-user-3-line"></i>
                <span>Student Management</span>
            </a>

            <a href="{{ route('teachers.index') }}" class="sms-nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                <i class="ri-presentation-line"></i>
                <span>Teacher Management</span>
            </a>

            <a href="{{ route('classes.index') }}" class="sms-nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                <i class="ri-building-2-line"></i>
                <span>Classes Management</span>
            </a>

            <a href="{{ route('fees.index') }}" class="sms-nav-link {{ request()->routeIs('fees.*') ? 'active' : '' }}">
                <i class="ri-money-dollar-circle-line"></i>
                <span>Fee Management</span>
            </a>

            <a href="{{ route('reports.index') }}" class="sms-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="ri-bar-chart-box-line"></i>
                <span>Reports</span>
            </a>

            <div class="sms-nav-label mt-3">Account</div>

            <a href="{{ route('profile.index') }}" class="sms-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="ri-user-settings-line"></i>
                <span>Profile</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sms-nav-link text-danger">
                    <i class="ri-logout-box-r-line"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>

        <div class="sms-sidebar-footer">
            <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background: var(--sms-bg);">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="avatar-sm">
                @else
                    <div class="avatar-placeholder">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                @endif
                <div class="overflow-hidden">
                    <div class="fw-semibold text-truncate" style="font-size: 0.88rem;">{{ auth()->user()->name }}</div>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'badge-soft-success' : 'badge-soft-dark' }}" style="font-size: 0.68rem;">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="sms-main">
        <!-- Top Navigation Bar -->
        <header class="sms-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="sidebarToggle" class="sms-icon-btn" aria-label="Toggle sidebar">
                    <i class="ri-menu-line"></i>
                </button>
                <div class="d-none d-sm-block">
                    <div class="fw-bold text-dark" style="font-size: 0.98rem;">Greenwood International School</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Academic Session 2026–2027</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Notifications dropdown -->
                @php
                    $pendingFeeCount = \App\Models\Fee::whereIn('payment_status', ['Unpaid', 'Partial'])->count();
                    $recentNoticeStudents = \App\Models\Student::latest()->take(2)->get();
                @endphp
                <div class="dropdown">
                    <button class="sms-icon-btn position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                        <i class="ri-notification-3-line"></i>
                        @if($pendingFeeCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success" style="font-size: 0.62rem;">
                                {{ $pendingFeeCount > 9 ? '9+' : $pendingFeeCount }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-0" style="width: 300px; border-radius: 12px;">
                        <div class="px-3 py-2 border-bottom fw-semibold small d-flex justify-content-between align-items-center">
                            <span>Notifications</span>
                            <span class="badge badge-soft-success">{{ $pendingFeeCount }} Pending</span>
                        </div>
                        <div class="p-2">
                            <a href="{{ route('fees.index', ['payment_status' => 'Unpaid']) }}" class="dropdown-item rounded-2 py-2 small">
                                <i class="ri-error-warning-line text-warning me-2"></i>
                                {{ $pendingFeeCount }} fee record(s) awaiting full payment
                            </a>
                            @foreach($recentNoticeStudents as $ns)
                                <a href="{{ route('students.show', $ns) }}" class="dropdown-item rounded-2 py-2 small">
                                    <i class="ri-user-add-line text-success me-2"></i>
                                    New admission: {{ $ns->student_name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- User Profile dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light border d-flex align-items-center gap-2 rounded-3 py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="rounded-2" width="32" height="32" style="object-fit: cover;">
                        @else
                            <div class="avatar-placeholder" style="width: 32px; height: 32px; font-size: 0.78rem;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                        <span class="d-none d-md-inline fw-medium small">{{ auth()->user()->name }}</span>
                        <i class="ri-arrow-down-s-line"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: 12px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 small" href="{{ route('profile.index') }}">
                                <i class="ri-user-settings-line me-2"></i> My Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 small text-danger">
                                    <i class="ri-logout-box-r-line me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="sms-content">
            @include('partials.alerts')
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="sms-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} <strong>Greenwood School Management System</strong>. All rights reserved.</span>
            <span>Built with Laravel 12 &amp; Bootstrap 5</span>
        </footer>
    </div>

    @include('partials.delete-modal')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <!-- Custom SMS JS -->
    <script src="{{ asset('js/sms.js') }}"></script>

    @stack('scripts')
</body>
</html>
