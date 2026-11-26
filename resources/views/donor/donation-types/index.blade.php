@extends('layouts.app')

@section('title', 'Donation Types & Eligibility — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Donation Types &amp; Medical Precautions</h1>
        <p class="text-muted mb-0">Review the required interval between completed donations and medical guidelines before booking.</p>
    </div>
    <a href="{{ route('donor.reservations.create') }}" class="btn btn-blood">Book Appointment</a>
</div>

<div class="row g-4">
    @forelse($donationTypes as $type)
        @php($nextDate = $nextEligibleDates[$type->id] ?? null)
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">{{ $type->name }}</h2>
                    <span class="badge bg-dark">{{ $type->minimum_gap_days }}-day gap</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-secondary small flex-grow-1">{{ $type->medical_precautions }}</p>

                    <div class="border-top pt-3 mt-2">
                        <div class="small text-muted mb-1">Your Eligibility Status:</div>
                        @if($nextDate === null || $nextDate->lte($today))
                            <span class="badge bg-success">Eligible Today</span>
                        @else
                            <span class="badge bg-warning text-dark">
                                Next Eligible: {{ $nextDate->toDateString() }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('donor.reservations.create', ['donation_type_id' => $type->id]) }}"
                       class="btn btn-sm btn-outline-danger w-100">
                        Select {{ $type->name }}
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5 text-muted">
                    No donation types have been configured yet.
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection
