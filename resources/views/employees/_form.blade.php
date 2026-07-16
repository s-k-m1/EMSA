@php $employee = $employee ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Full Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee?->user->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email *</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $employee?->user->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Password {{ $employee ? '(leave blank to keep)' : '*' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $employee ? '' : 'required' }}>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Employee Code *</label>
        <input type="text" name="employee_code" class="form-control @error('employee_code') is-invalid @enderror" value="{{ old('employee_code', $employee?->employee_code) }}" required>
        @error('employee_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Department</label>
        <select name="department_id" class="form-select">
            <option value="">Select Department</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" @selected(old('department_id', $employee?->department_id) == $dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Designation</label>
        <input type="text" name="designation" class="form-control" value="{{ old('designation', $employee?->designation) }}" placeholder="e.g. Software Engineer">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee?->phone) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Date of Joining</label>
        <input type="date" name="date_of_joining" class="form-control" value="{{ old('date_of_joining', $employee?->date_of_joining?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Salary</label>
        <input type="number" step="0.01" name="salary" class="form-control" value="{{ old('salary', $employee?->salary) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Status *</label>
        <select name="status" class="form-select" required>
            @foreach(['active', 'inactive', 'on_leave'] as $status)
                <option value="{{ $status }}" @selected(old('status', $employee?->status ?? 'active') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Address</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $employee?->address) }}</textarea>
    </div>
    @if($employee)
    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $employee->user->is_active))>
            <label class="form-check-label" for="is_active">Account is active</label>
        </div>
    </div>
    @endif
</div>
