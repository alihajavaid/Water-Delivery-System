@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mt-5">
            <div class="card-body p-5">
                <h2 class="card-title mb-4 text-center">
                    <i class="fas fa-sign-in-alt me-2" style="color: var(--primary)"></i>
                    Login to OasisFlow
                </h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </button>
                </form>

                <hr>

                <p class="text-center mb-0">
                    Don't have an account?
                    <a href="{{ route('register') }}">Register here</a>
                </p>

                <p class="text-center mt-2">
                    Are you a company?
                    <a href="{{ route('register-tenant') }}">Create a tenant account</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
