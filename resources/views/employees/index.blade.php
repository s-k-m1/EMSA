@extends('layouts.app')

@section('title', 'Employees')
@section('subtitle', 'Manage your workforce')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="search" class="form-control" placeholder="Search employees..." value="{{ request('search') }}" style="width: 250px">
        <select name="department_id" class="form-select" style="width: 180px">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Employee</a>
</div>

<div class="card-modern">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar" style="width:36px;height:36px">{{ strtoupper(substr($employee->user?->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <div class="fw-semibold">{{ $employee->user?->name ?? 'Unknown User' }}</div>
                                    <div class="text-muted small">{{ $employee->user?->email ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $employee->employee_code }}</code></td>
                        <td>{{ $employee->department?->name ?? '—' }}</td>
                        <td>{{ $employee->designation ?? '—' }}</td>
                        <td>
                            <span class="badge-status bg-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'on_leave' ? 'warning' : 'secondary') }} bg-opacity-10 text-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'on_leave' ? 'warning' : 'secondary') }}">
                                {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Delete this employee?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No employees found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($employees->hasPages())
    <div class="card-body border-top">{{ $employees->links() }}</div>
    @endif
</div>
@endsection
