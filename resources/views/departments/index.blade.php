@extends('layouts.app')

@section('title', 'Departments')
@section('subtitle', 'Organize your teams')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Department</a>
</div>

<div class="row g-4">
    @forelse($departments as $department)
    <div class="col-md-6 col-lg-4">
        <div class="card-modern h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="bi bi-diagram-3"></i></div>
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $department->employees_count }} employees</span>
                </div>
                <h5 class="fw-bold">{{ $department->name }}</h5>
                <p class="text-muted small">{{ $department->description ?? 'No description' }}</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                    <form action="{{ route('departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Delete this department?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card-modern"><div class="card-body text-center text-muted py-5">No departments yet</div></div></div>
    @endforelse
</div>
@if($departments->hasPages())<div class="mt-4">{{ $departments->links() }}</div>@endif
@endsection
