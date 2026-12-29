@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">User Management</h1>
        <p class="page-subtitle">Manage system administrators and staff accounts.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-sms">
        <i class="ri-user-add-line me-1"></i> Add New User
    </a>
</div>

<div class="sms-card p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-medium">Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, email or phone...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Role</label>
            <select name="role" class="form-select">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sms w-100"><i class="ri-search-line"></i></button>
            <a href="{{ route('users.index') }}" class="btn btn-light border"><i class="ri-refresh-line"></i></a>
        </div>
    </form>
</div>

<div class="sms-card p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover sms-table mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="avatar-sm">
                                @else
                                    <div class="avatar-placeholder">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                @endif
                                <span class="fw-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-soft-success' : 'badge-soft-dark' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $user->status === 'active' ? 'badge-soft-success' : 'badge-soft-danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at?->format('d M Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light border" title="Edit">
                                <i class="ri-edit-line"></i>
                            </a>
                            @if($user->id !== auth()->id())
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                        data-action="{{ route('users.destroy', $user) }}"
                                        data-name="{{ $user->name }}">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
