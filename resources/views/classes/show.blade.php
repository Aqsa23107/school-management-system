@extends('layouts.app')

@section('title', $schoolClass->display_name)

@section('content')
<div class="page-header" data-aos="fade-down">
    <div>
        <h1 class="page-title">{{ $schoolClass->display_name }}</h1>
        <p class="page-subtitle">Academic Year {{ $schoolClass->academic_year }} &bull; Teacher: {{ $schoolClass->teacher?->full_name ?? 'Not assigned' }}</p>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('classes.edit', $schoolClass) }}" class="btn btn-dark btn-sm"><i class="ri-edit-line me-1"></i> Edit Class</a>
        @endif
        <a href="{{ route('classes.index') }}" class="btn btn-light border btn-sm"><i class="ri-arrow-left-line me-1"></i> Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="sms-card p-3"><div class="stat-label">Room Number</div><div class="fw-bold fs-5">{{ $schoolClass->room_number ?: '—' }}</div></div></div>
    <div class="col-md-3"><div class="sms-card p-3"><div class="stat-label">Monthly Fee</div><div class="fw-bold fs-5 text-success">Rs. {{ number_format((float) $schoolClass->monthly_fee, 0) }}</div></div></div>
    <div class="col-md-3"><div class="sms-card p-3"><div class="stat-label">Enrolled Students</div><div class="fw-bold fs-5">{{ $schoolClass->students->count() }} / {{ $schoolClass->class_capacity }}</div></div></div>
    <div class="col-md-3"><div class="sms-card p-3"><div class="stat-label">Status</div><div><span class="badge {{ $schoolClass->status === 'Active' ? 'badge-soft-success' : 'badge-soft-warning' }}">{{ $schoolClass->status }}</span></div></div></div>
</div>

<div class="sms-card p-3 p-md-4">
    <form action="{{ route('classes.promote', $schoolClass) }}" method="POST">
        @csrf
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0"><i class="ri-group-line text-success me-1"></i> Students in this Class</h6>
            @if(auth()->user()->isAdmin() && $schoolClass->students->isNotEmpty())
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select name="action_type" id="promoteActionType" class="form-select form-select-sm" style="width: auto;">
                        <option value="promote">Promote to Next Class</option>
                        <option value="pass_out">Mark as Passed Out</option>
                    </select>
                    <select name="target_class_id" id="targetClassSelect" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Select Target Class</option>
                        @foreach($targetClasses as $tc)
                            <option value="{{ $tc->id }}">{{ $tc->display_name }} ({{ $tc->academic_year }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sms btn-sm">
                        <i class="ri-arrow-up-circle-line me-1"></i> Apply to Selected
                    </button>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover sms-table mb-0">
                <thead>
                    <tr>
                        @if(auth()->user()->isAdmin())
                            <th style="width: 38px;"><input type="checkbox" id="selectAllStudents" class="form-check-input"></th>
                        @endif
                        <th>Admission No</th>
                        <th>Student Name</th>
                        <th>Father Name</th>
                        <th>Previous Class</th>
                        <th>Status</th>
                        <th class="text-end">Profile</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schoolClass->students as $student)
                        <tr>
                            @if(auth()->user()->isAdmin())
                                <td><input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="form-check-input student-check"></td>
                            @endif
                            <td class="fw-medium text-success">{{ $student->admission_number }}</td>
                            <td class="fw-semibold">{{ $student->student_name }}</td>
                            <td>{{ $student->father_name }}</td>
                            <td>{{ $student->previous_class ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $student->status === 'Active' ? 'badge-soft-success' : ($student->status === 'Passed Out' ? 'badge-soft-dark' : 'badge-soft-warning') }}">
                                    {{ $student->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-light border"><i class="ri-eye-line"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No students enrolled in this class yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAllStudents');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.student-check').forEach(cb => cb.checked = selectAll.checked);
        });
    }

    const actionType = document.getElementById('promoteActionType');
    const targetSelect = document.getElementById('targetClassSelect');
    if (actionType && targetSelect) {
        function syncTarget() {
            const isPromote = actionType.value === 'promote';
            targetSelect.style.display = isPromote ? 'inline-block' : 'none';
            targetSelect.required = isPromote;
        }
        actionType.addEventListener('change', syncTarget);
        syncTarget();
    }
});
</script>
@endpush
