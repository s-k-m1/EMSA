@extends('layouts.app')

@section('title', 'Edit Employee')
@section('subtitle', $employee->user->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-modern">
            <div class="card-header">Edit Employee</div>
            <div class="card-body">
                <form action="{{ route('employees.update', $employee) }}" method="POST">
                    @csrf @method('PUT')
                    @include('employees._form', ['employee' => $employee])
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update Employee</button>
                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
