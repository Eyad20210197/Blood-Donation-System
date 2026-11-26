@extends('layouts.app')

@section('title', 'Book Donation Appointment — ' . config('app.name'))

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 mb-0">Book a Blood Donation Appointment</h1>
            </div>
            <div class="card-body p-4">
                @if($centers->isEmpty() || $donationTypes->isEmpty())
                    <div class="alert alert-warning mb-0">
                        Appointment booking requires at least one registered Blood Bank Center and one Donation Type.
                        Please check back once an administrator has added centers.
                    </div>
                @else
                    <form method="POST" action="{{ route('donor.reservations.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="center_id" class="form-label fw-semibold">Blood Bank Center</label>
                            <select name="center_id" id="center_id" class="form-select @error('center_id') is-invalid @enderror" required>
                                <option value="">Select a blood bank center...</option>
                                @foreach($centers as $center)
                                    <option value="{{ $center->id }}"
                                        @selected((int) old('center_id', $preselectedCenterId) === $center->id)>
                                        {{ $center->name }} — {{ $center->city?->name }} ({{ ucfirst($center->type) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('center_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="donation_type_id" class="form-label fw-semibold">Donation Type</label>
                            <select name="donation_type_id" id="donation_type_id"
                                    class="form-select @error('donation_type_id') is-invalid @enderror" required>
                                <option value="">Select a donation type...</option>
                                @foreach($donationTypes as $type)
                                    <option value="{{ $type->id }}"
                                        @selected((int) old('donation_type_id', $preselectedTypeId) === $type->id)>
                                        {{ $type->name }} (Minimum gap: {{ $type->minimum_gap_days }} days)
                                    </option>
                                @endforeach
                            </select>
                            @error('donation_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="scheduled_date" class="form-label fw-semibold">Scheduled Date</label>
                            <input type="date"
                                   name="scheduled_date"
                                   id="scheduled_date"
                                   min="{{ $minDate }}"
                                   value="{{ old('scheduled_date', $minDate) }}"
                                   class="form-control @error('scheduled_date') is-invalid @enderror"
                                   required>
                            <div class="form-text">
                                Choose today ({{ $minDate }}) or a future date that satisfies the minimum gap from your last completed donation.
                            </div>
                            @error('scheduled_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-blood">Confirm Booking</button>
                            <a href="{{ route('donor.reservations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0">Donation Types &amp; Your Eligibility</h2>
            </div>
            <div class="list-group list-group-flush">
                @foreach($donationTypes as $type)
                    @php($nextDate = $nextEligibleDates[$type->id] ?? null)
                    <div class="list-group-item py-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $type->name }}</strong>
                            <span class="badge bg-secondary">{{ $type->minimum_gap_days }} days gap</span>
                        </div>
                        <div class="small text-muted mb-2">{{ $type->medical_precautions }}</div>
                        <div class="small">
                            @if($nextDate === null)
                                <span class="text-success fw-semibold">No prior completed donation &mdash; eligible now</span>
                            @else
                                <span class="text-dark">Earliest eligible date: <strong>{{ $nextDate->toDateString() }}</strong></span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
