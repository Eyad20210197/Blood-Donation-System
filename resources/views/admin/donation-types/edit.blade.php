@extends('layouts.app')

@section('title', 'Edit Donation Type — ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0">Edit Donation Type: {{ $donationType->name }}</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.donation-types.update', $donationType) }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Donation Type Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $donationType->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="minimum_gap_days" class="form-label fw-semibold">Minimum Gap Between Donations (Days)</label>
                        <input type="number" name="minimum_gap_days" id="minimum_gap_days" min="1"
                               value="{{ old('minimum_gap_days', $donationType->minimum_gap_days) }}"
                               class="form-control @error('minimum_gap_days') is-invalid @enderror" required>
                        @error('minimum_gap_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="medical_precautions" class="form-label fw-semibold">Medical Precautions</label>
                        <textarea name="medical_precautions" id="medical_precautions" rows="4"
                                  class="form-control @error('medical_precautions') is-invalid @enderror" required>{{ old('medical_precautions', $donationType->medical_precautions) }}</textarea>
                        @error('medical_precautions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-blood">Update Donation Type</button>
                        <a href="{{ route('admin.donation-types.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
