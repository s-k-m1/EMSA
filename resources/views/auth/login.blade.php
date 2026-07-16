@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 72px; height: 72px; background: linear-gradient(135deg, #4f46e5, #818cf8);">
                        <i class="bi bi-building text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h2 class="text-white fw-bold">EMS Pro</h2>
                    <p class="text-secondary">Employee Management System</p>
                </div>

                <div class="card border-0 shadow-lg" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <h5 class="fw-semibold mb-1">Welcome back</h5>
                        <p class="text-muted small mb-4">Sign in to your account</p>

                        @if(session('error'))
                            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="you@company.com" required autofocus>
                                </div>
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="Enter password" required>
                                </div>
                                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label small" for="remember">Remember me</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 mt-3" style="border-radius: 1rem; background: rgba(255,255,255,0.08);">
                    <div class="card-body p-3">
                        <p class="text-white-50 small mb-2 fw-semibold">Demo Accounts</p>
                        <div class="small text-white-50">
                            <div><strong class="text-warning">Admin:</strong> admin@ems.com / password</div>
                            <div><strong class="text-info">HR:</strong> hr@ems.com / password</div>
                            <div><strong class="text-success">Employee:</strong> john@ems.com / password</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
