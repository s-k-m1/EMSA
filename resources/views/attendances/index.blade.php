@extends('layouts.app')

@section('title', 'Attendance')
@section('subtitle', 'Track employee attendance records')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <form class="d-flex gap-2" method="GET">
        <input type="date" name="date" class="form-control" value="{{ request('date') }}" style="width:180px">

        @if(auth()->user()->hasRole('admin', 'hr'))
            <select name="employee_id" class="form-select" style="width:200px">
                <option value="">All Employees</option>

                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" @selected(request('employee_id') == $emp->id)>
                        {{ $emp->user?->name ?? 'Unknown User' }}
                    </option>
                @endforeach

            </select>
        @endif

        <button class="btn btn-outline-secondary">
            <i class="bi bi-funnel"></i>
        </button>
    </form>

    @if(auth()->user()->hasRole('admin', 'hr'))
        <a href="{{ route('attendances.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Record Attendance
        </a>
    @endif
</div>


@if(auth()->user()->isEmployee())
<div class="row g-3 mb-4">
    <div class="col-auto">
        <form action="{{ route('attendance.check-in') }}" method="POST">
            @csrf
            <button class="btn btn-success">
                <i class="bi bi-box-arrow-in-right me-1"></i> Check In Today
            </button>
        </form>
    </div>

    <div class="col-auto">
        <form action="{{ route('attendance.check-out') }}" method="POST">
            @csrf
            <button class="btn btn-outline-primary">
                <i class="bi bi-box-arrow-right me-1"></i> Check Out Today
            </button>
        </form>
    </div>
</div>
@endif


<div class="card-modern">
    <div class="card-body p-0">
        <table class="table table-modern">
            <thead>
                <tr>
                    @if(auth()->user()->hasRole('admin', 'hr'))
                        <th>Employee</th>
                    @endif
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>

            <tbody>
                @forelse($attendances as $attendance)
                <tr>

                    @if(auth()->user()->hasRole('admin', 'hr'))
                    <td>
                        <div class="fw-semibold small">
                            {{ $attendance->employee?->user?->name ?? 'Unknown User' }}
                        </div>
                        <div class="text-muted" style="font-size:0.75rem">
                            {{ $attendance->employee?->employee_code ?? 'N/A' }}
                        </div>
                    </td>
                    @endif

                    <td>
                        {{ $attendance->date?->format('M d, Y') ?? 'N/A' }}
                    </td>

                    <td>
                        {{ $attendance->check_in 
                            ? \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') 
                            : '—' 
                        }}
                    </td>

                    <td>
                        {{ $attendance->check_out 
                            ? \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') 
                            : '—' 
                        }}
                    </td>

                    @php
                        $status = $attendance->status ?? 'unknown';

                        $badgeColor = match($status) {
                            'present' => 'success',
                            'late' => 'warning',
                            'absent' => 'danger',
                            'half_day' => 'info',
                            'on_leave' => 'primary',
                            default => 'secondary'
                        };
                    @endphp

                    <td>
                        <span class="badge-status bg-{{ $badgeColor }} bg-opacity-10 text-{{ $badgeColor }}">
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </span>
                    </td>

                    <td class="small text-muted">
                        {{ $attendance->notes ?? '—' }}
                    </td>

                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        No attendance records
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($attendances->hasPages())
    <div class="card-body border-top">
        {{ $attendances->links() }}
    </div>
    @endif
</div>

@endsection