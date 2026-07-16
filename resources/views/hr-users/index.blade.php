@extends('layouts.app')

@section('title', 'HR Users')
@section('subtitle', 'Manage HR staff accounts')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('hr-users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add HR User</a>
</div>

<div class="card-modern">
    <div class="card-body p-0">
        <table class="table table-modern">
            <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($hrUsers as $hrUser)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar" style="width:36px;height:36px">{{ strtoupper(substr($hrUser->name, 0, 1)) }}</div>
                            <span class="fw-semibold">{{ $hrUser->name }}</span>
                        </div>
                    </td>
                    <td>{{ $hrUser->email }}</td>
                    <td>
                        <span class="badge-status bg-{{ $hrUser->is_active ? 'success' : 'danger' }} bg-opacity-10 text-{{ $hrUser->is_active ? 'success' : 'danger' }}">
                            {{ $hrUser->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $hrUser->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('hr-users.edit', $hrUser) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('hr-users.destroy', $hrUser) }}" method="POST" onsubmit="return confirm('Delete this HR user?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No HR users found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($hrUsers->hasPages())<div class="card-body border-top">{{ $hrUsers->links() }}</div>@endif
</div>
@endsection
