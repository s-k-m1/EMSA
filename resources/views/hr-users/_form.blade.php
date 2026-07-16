@php $hrUser = $hrUser ?? null; @endphp
<div class="mb-3">
    <label class="form-label fw-semibold">Full Name *</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $hrUser?->name) }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Email *</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $hrUser?->email) }}" required>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Password {{ $hrUser ? '(leave blank to keep)' : '*' }}</label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $hrUser ? '' : 'required' }}>
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@if($hrUser)
<div class="form-check">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $hrUser->is_active))>
    <label class="form-check-label" for="is_active">Account is active</label>
</div>
@endif
