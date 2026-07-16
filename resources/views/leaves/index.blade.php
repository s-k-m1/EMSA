@extends('layouts.app')

@section('title', 'Leave Requests')
@section('subtitle', 'Manage employee leave applications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form class="d-flex gap-2" method="GET">
        <select name="status" class="form-select" style="width: 160px">
            <option value="">All Status</option>
            @foreach(['pending', 'approved', 'rejected'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
    </form>
    @if(auth()->user()->isEmployee())
        <a href="{{ route('leaves.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Request Leave</a>
    @endif
</div>

<div class="card-modern">
    <div class="card-body p-0">
        <table class="table table-modern">
            <thead>
                <tr>
                    @unless(auth()->user()->isEmployee())<th>Employee</th>@endunless
                    <th>Type</th>
                    <th>Duration</th>
                    <th>Days</th>
                    <th>Reason</th>
                    <th>Status</th>
                    @if(auth()->user()->hasRole('admin', 'hr'))<th>Actions</th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                <tr>
                    @unless(auth()->user()->isEmployee())
                    <td>
                        <div class="fw-semibold small">{{ $leave->employee->user->name }}</div>
                        <div class="text-muted" style="font-size:0.75rem">{{ $leave->employee->department?->name }}</div>
                    </td>
                    @endunless
                    <td class="text-capitalize">{{ $leave->leave_type }}</td>
                    <td class="small">{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d, Y') }}</td>
                    <td>{{ $leave->daysCount() }}</td>
                    <td class="small text-truncate" style="max-width:200px">{{ $leave->reason }}</td>
                    <td>
                        <span class="badge-status bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }} bg-opacity-10 text-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span>
                    </td>
                    @if(auth()->user()->hasRole('admin', 'hr'))
                    <td>
                        @if($leave->status === 'pending')
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('leaves.review', $leave) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}" title="Reject"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('leaves.review', $leave) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <div class="modal-header"><h5 class="modal-title">Reject Leave</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            <label class="form-label">Reason (optional)</label>
                                            <textarea name="review_note" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Reject</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @else
                        <span class="text-muted small">{{ $leave->reviewer?->name ?? '—' }}</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No leave requests found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($leaves->hasPages())<div class="card-body border-top">{{ $leaves->links() }}</div>@endif
</div>
@endsection
