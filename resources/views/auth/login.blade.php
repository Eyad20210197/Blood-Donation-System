@extends('layouts.app')

@section('title', 'Login — ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Sign In</h1>
                <p class="text-muted small mb-0">Sign in as Donor, Blood Bank Center (BBC), or Administrator</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               required
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-blood btn-lg">Login</button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 small">
                New blood donor? <a href="{{ route('register') }}" class="fw-semibold text-danger">Create a Donor Account</a>
            </div>
        </div>
    </div>
</div>
@endsection
