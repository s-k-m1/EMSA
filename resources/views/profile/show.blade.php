@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-modern text-center">
            <div class="card-body py-4">
                <div class="user-avatar mx-auto mb-3" style="width:80px;height:80px;font-size:2rem">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <h5 class="fw-bold">{{ $user->name }}</h5>
                <span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span>
                <hr>
                <div class="text-start small">
                    <div class="mb-2"><i class="bi bi-envelope me-2 text-muted"></i>{{ $user->email }}</div>
                    @if($user->employee)
                        <div class="mb-2"><i class="bi bi-hash me-2 text-muted"></i>{{ $user->employee->employee_code }}</div>
                        <div class="mb-2"><i class="bi bi-building me-2 text-muted"></i>{{ $user->employee->department?->name ?? 'N/A' }}</div>
                        <div class="mb-2"><i class="bi bi-briefcase me-2 text-muted"></i>{{ $user->employee->designation ?? 'N/A' }}</div>
                        <div><i class="bi bi-telephone me-2 text-muted"></i>{{ $user->employee->phone ?? 'N/A' }}</div>
                    @endif
                </div>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm mt-3 w-100"><i class="bi bi-pencil me-1"></i> Edit Profile</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        @if($user->employee)
        <div class="card-modern">
            <div class="card-header">Employee Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="text-muted small">Employee Code</label><div class="fw-semibold">{{ $user->employee->employee_code }}</div></div>
                    <div class="col-md-6"><label class="text-muted small">Department</label><div class="fw-semibold">{{ $user->employee->department?->name ?? 'N/A' }}</div></div>
                    <div class="col-md-6"><label class="text-muted small">Designation</label><div class="fw-semibold">{{ $user->employee->designation ?? 'N/A' }}</div></div>
                    <div class="col-md-6"><label class="text-muted small">Date of Joining</label><div class="fw-semibold">{{ $user->employee->date_of_joining?->format('M d, Y') ?? 'N/A' }}</div></div>
                    <div class="col-md-6"><label class="text-muted small">Status</label><div class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $user->employee->status) }}</div></div>
                    <div class="col-md-6"><label class="text-muted small">Salary</label><div class="fw-semibold">{{ $user->employee->salary ? '$'.number_format($user->employee->salary, 2) : 'N/A' }}</div></div>
                    <div class="col-12"><label class="text-muted small">Address</label><div class="fw-semibold">{{ $user->employee->address ?? 'N/A' }}</div></div>
                </div>
            </div>
        </div>
        @else
        <div class="card-modern">
            <div class="card-header">Account Information</div>
            <div class="card-body">
                <p class="text-muted">You are logged in as <strong>{{ ucfirst($user->role) }}</strong>. Manage system settings from the sidebar.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
