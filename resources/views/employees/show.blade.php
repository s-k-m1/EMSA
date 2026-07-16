@extends('layouts.app')

@section('title', $employee->user->name)
@section('subtitle', $employee->employee_code)

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-modern text-center">
            <div class="card-body py-4">
                <div class="user-avatar mx-auto mb-3" style="width:80px;height:80px;font-size:2rem">{{ strtoupper(substr($employee->user->name, 0, 1)) }}</div>
                <h5 class="fw-bold">{{ $employee->user->name }}</h5>
                <p class="text-muted">{{ $employee->designation ?? 'Employee' }}</p>
                <span class="badge-status bg-{{ $employee->status === 'active' ? 'success' : 'warning' }} bg-opacity-10 text-{{ $employee->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst(str_replace('_', ' ', $employee->status)) }}</span>
                <hr>
                <div class="text-start small">
                    <div class="mb-2"><i class="bi bi-envelope me-2 text-muted"></i>{{ $employee->user->email }}</div>
                    <div class="mb-2"><i class="bi bi-telephone me-2 text-muted"></i>{{ $employee->phone ?? 'N/A' }}</div>
                    <div class="mb-2"><i class="bi bi-building me-2 text-muted"></i>{{ $employee->department?->name ?? 'N/A' }}</div>
                    <div class="mb-2"><i class="bi bi-calendar me-2 text-muted"></i>Joined {{ $employee->date_of_joining?->format('M d, Y') ?? 'N/A' }}</div>
                    <div><i class="bi bi-cash me-2 text-muted"></i>{{ $employee->salary ? '$'.number_format($employee->salary, 2) : 'N/A' }}</div>
                </div>
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary btn-sm mt-3 w-100"><i class="bi bi-pencil me-1"></i> Edit</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-modern mb-4">
            <div class="card-header">Leave History</div>
            <div class="card-body p-0">
                <table class="table table-modern">
                    <thead><tr><th>Type</th><th>Duration</th><th>Status</th><th>Reviewed By</th></tr></thead>
                    <tbody>
                        @forelse($employee->leaveRequests as $leave)
                        <tr>
                            <td class="text-capitalize">{{ $leave->leave_type }}</td>
                            <td>{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d, Y') }}</td>
                            <td><span class="badge-status bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span></td>
                            <td>{{ $leave->reviewer?->name ?? '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No leave records</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-modern">
            <div class="card-header">Recent Attendance</div>
            <div class="card-body p-0">
                <table class="table table-modern">
                    <thead><tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($employee->attendances->take(10) as $attendance)
                        <tr>
                            <td>{{ $attendance->date->format('M d, Y') }}</td>
                            <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') : '—' }}</td>
                            <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') : '—' }}</td>
                            <td><span class="badge-status bg-primary bg-opacity-10 text-primary">{{ ucfirst(str_replace('_', ' ', $attendance->status)) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No attendance records</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
