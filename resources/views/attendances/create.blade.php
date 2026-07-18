@extends('layouts.app')
@section('title', 'Record Attendance')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-modern">
            <div class="card-header">Attendance Record</div>
            <div class="card-body">
                <form action="{{ route('attendances.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Employee *</label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $emp)
                               <option value="{{ $emp->id }}" @selected(old('employee_id') == $emp->id)>{{ $emp->user?->name ?? 'Unknown User' }} ({{ $emp->employee_code ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                        @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', today()->format('Y-m-d')) }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Check In</label>
                            <input type="time" name="check_in" class="form-control" value="{{ old('check_in') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Check Out</label>
                            <input type="time" name="check_out" class="form-control" value="{{ old('check_out') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status *</label>
                        <select name="status" class="form-select" required>
                            @foreach(['present', 'absent', 'late', 'half_day', 'on_leave'] as $status)
                                <option value="{{ $status }}" @selected(old('status', 'present') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Attendance</button>
                        <a href="{{ route('attendances.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

