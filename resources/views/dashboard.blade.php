@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your organization')

@section('content')
@php $user = auth()->user(); @endphp

@if($user->isEmployee())
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">My Leaves</p>
                        <h3 class="fw-bold mb-0">{{ $stats['my_leaves'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Pending</p>
                        <h3 class="fw-bold mb-0">{{ $stats['pending_leaves'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Approved</p>
                        <h3 class="fw-bold mb-0">{{ $stats['approved_leaves'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Present This Month</p>
                        <h3 class="fw-bold mb-0">{{ $stats['attendance_this_month'] }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #dbeafe; color: #2563eb;">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>My Recent Leave Requests</span>
                    <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Request Leave</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead><tr><th>Type</th><th>Duration</th><th>Days</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($recentLeaves as $leave)
                                <tr>
                                    <td><span class="text-capitalize">{{ $leave->leave_type }}</span></td>
                                    <td>{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d, Y') }}</td>
                                    <td>{{ $leave->daysCount() }}</td>
                                    <td>
                                        <span class="badge-status bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No leave requests yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header">Quick Actions</div>
                <div class="card-body d-grid gap-2">
                    <form action="{{ route('attendance.check-in') }}" method="POST">@csrf<button class="btn btn-success"><i class="bi bi-box-arrow-in-right me-2"></i>Check In</button></form>
                    <form action="{{ route('attendance.check-out') }}" method="POST">@csrf<button class="btn btn-outline-primary"><i class="bi bi-box-arrow-right me-2"></i>Check Out</button></form>
                    <a href="{{ route('leaves.create') }}" class="btn btn-outline-secondary"><i class="bi bi-calendar-plus me-2"></i>Request Leave</a>
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary"><i class="bi bi-person me-2"></i>View Profile</a>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div><p class="text-muted small mb-1">Total Employees</p><h3 class="fw-bold mb-0">{{ $stats['employees'] }}</h3></div>
                    <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div><p class="text-muted small mb-1">Departments</p><h3 class="fw-bold mb-0">{{ $stats['departments'] }}</h3></div>
                    <div class="stat-icon" style="background: #dbeafe; color: #2563eb;"><i class="bi bi-diagram-3"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div><p class="text-muted small mb-1">Pending Leaves</p><h3 class="fw-bold mb-0">{{ $stats['pending_leaves'] }}</h3></div>
                    <div class="stat-icon" style="background: #fef3c7; color: #d97706;"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div><p class="text-muted small mb-1">Present Today</p><h3 class="fw-bold mb-0">{{ $stats['present_today'] }}</h3></div>
                    <div class="stat-icon" style="background: #dcfce7; color: #16a34a;"><i class="bi bi-check2-circle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-modern">
                <div class="card-header d-flex justify-content-between">
                    <span>Recent Leave Requests</span>
                    <a href="{{ route('leaves.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-modern">
                        <thead><tr><th>Employee</th><th>Type</th><th>Duration</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentLeaves as $leave)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar" style="width:32px;height:32px;font-size:0.75rem">{{ strtoupper(substr($leave->employee?->user?->name ?? 'U', 0, 1)) }}</div>
                                        <div>
                                        <div class="fw-semibold small">{{ $leave->employee?->user?->name ?? 'Unknown User' }}</div><div class="text-muted" style="font-size:0.75rem">{{ $leave->employee?->department?->name ?? 'N/A' }}
                                    </div>
</div>
                                </div>
                                </td>
                                <td class="text-capitalize">{{ $leave->leave_type }}</td>
                                <td class="small">{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d') }}</td>
                                <td><span class="badge-status bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No leave requests</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-modern">
                <div class="card-header d-flex justify-content-between">
                    <span>Recent Employees</span>
                    <a href="{{ route('employees.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Add</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-modern">
                        <thead><tr><th>Employee</th><th>Department</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentEmployees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar" style="width:32px;height:32px;font-size:0.75rem">{{ strtoupper(substr($employee->user?->name ?? 'U', 0, 1)) }}</div>
                                        <div><div class="fw-semibold small">{{ $employee->user?->name ?? 'Unknown User' }}</div><div class="text-muted" style="font-size:0.75rem">{{ $employee->employee_code }}</div></div>
                                    </div>
                                </td>
                                <td class="small">{{ $employee->department?->name ?? 'N/A' }}</td>
                                <td><span class="badge-status bg-{{ $employee->status === 'active' ? 'success' : 'secondary' }} bg-opacity-10 text-{{ $employee->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst(str_replace('_', ' ', $employee->status)) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No employees yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
