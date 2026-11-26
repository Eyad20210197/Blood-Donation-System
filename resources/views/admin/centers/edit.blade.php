@extends('layouts.app')

@section('title', 'Edit Blood Bank Center — ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0">Edit Blood Bank Center: {{ $center->name }}</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.centers.update', $center) }}" novalidate>
                    @csrf
                    @method('PUT')

                    <h2 class="h6 text-uppercase text-muted mb-3">1. Center Information</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Center Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $center->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city_id" class="form-label fw-semibold">City</label>
                            <select name="city_id" id="city_id" class="form-select @error('city_id') is-invalid @enderror" required>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" @selected((int) old('city_id', $center->city_id) === $city->id)>{{ $city->name }}</option>
                                @endforeach
                            </select>
                            @error('city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="type" class="form-label fw-semibold">Center Type</label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="government" @selected(old('type', $center->type) === 'government')>Government</option>
                                <option value="private" @selected(old('type', $center->type) === 'private')>Private</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="contact_number" class="form-label fw-semibold">Contact Number</label>
                            <input type="text" name="contact_number" id="contact_number" value="{{ old('contact_number', $center->contact_number) }}"
                                   class="form-control @error('contact_number') is-invalid @enderror" required>
                            @error('contact_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Street Address</label>
                            <textarea name="address" id="address" rows="2"
                                      class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $center->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr>

                    <h2 class="h6 text-uppercase text-muted mb-3">2. Linked BBC Login Credentials</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label for="bbc_email" class="form-label fw-semibold">BBC Account Email</label>
                            <input type="email" name="bbc_email" id="bbc_email" value="{{ old('bbc_email', $center->user?->email) }}"
                                   class="form-control @error('bbc_email') is-invalid @enderror" required>
                            @error('bbc_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="bbc_password" class="form-label fw-semibold">New Password (Optional)</label>
                            <input type="password" name="bbc_password" id="bbc_password" autocomplete="new-password"
                                   class="form-control @error('bbc_password') is-invalid @enderror">
                            <div class="form-text">Leave blank to keep the current password.</div>
                            @error('bbc_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="bbc_password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" name="bbc_password_confirmation" id="bbc_password_confirmation"
                                   autocomplete="new-password" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-blood">Save Changes</button>
                        <a href="{{ route('admin.centers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
