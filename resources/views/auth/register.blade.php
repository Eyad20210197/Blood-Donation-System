@extends('layouts.app')

@section('title', 'Donor Registration — ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h4 mb-0">Donor Registration</h1>
                <p class="text-muted small mb-0">Register to schedule blood donation appointments and download completion certificates.</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register.store') }}" novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city_id" class="form-label fw-semibold">City</label>
                            <select name="city_id"
                                    id="city_id"
                                    class="form-select @error('city_id') is-invalid @enderror"
                                    required>
                                <option value="">Select your city...</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" @selected((int) old('city_id') === $city->id)>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="text"
                                   name="phone"
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="national_id" class="form-label fw-semibold">National ID</label>
                            <input type="text"
                                   name="national_id"
                                   id="national_id"
                                   value="{{ old('national_id') }}"
                                   class="form-control @error('national_id') is-invalid @enderror"
                                   required>
                            @error('national_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required>
                            <div class="form-text">Minimum 8 characters.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-blood btn-lg">Create Donor Account</button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 small">
                Already registered? <a href="{{ route('login') }}" class="fw-semibold text-danger">Sign in here</a>
            </div>
        </div>
    </div>
</div>
@endsection
