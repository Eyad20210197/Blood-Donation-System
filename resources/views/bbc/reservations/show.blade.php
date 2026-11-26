@extends('layouts.app')

@section('title', 'Manage Reservation ' . $reservation->reservation_number . ' — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Reservation <code>{{ $reservation->reservation_number }}</code></h1>
        <p class="text-muted mb-0">{{ $reservation->center?->name }} &mdash; {{ $reservation->center?->city?->name }}</p>
    </div>
    <a href="{{ route('bbc.reservations.index') }}" class="btn btn-outline-secondary">Back to Schedule</a>
</div>

@if($isBlockedByGap)
    <div class="alert alert-danger border-danger" role="alert">
        <strong>Donation Gap Violation &mdash; Completion Blocked:</strong>
        This donor already completed a <strong>{{ $reservation->donationType?->name }}</strong> donation on
        <strong>{{ $completionEligibility['last_completed_at'] }}</strong>
        ({{ $reservation->donationType?->minimum_gap_days }}-day minimum gap) and is not eligible again until
        <strong>{{ $completionEligibility['next_eligible_date'] }}</strong>.
        Completion of this appointment is disabled.
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Donor &amp; Appointment Information</h2>
                @if($reservation->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($reservation->status === 'completed')
                    <span class="badge bg-success">Completed</span>
                @else
                    <span class="badge bg-secondary">Cancelled</span>
                @endif
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Donor Name</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservation->donor?->name }}</dd>

                    <dt class="col-sm-4 text-muted">National ID</dt>
                    <dd class="col-sm-8"><code>{{ $reservation->donor?->national_id }}</code></dd>

                    <dt class="col-sm-4 text-muted">Phone Number</dt>
                    <dd class="col-sm-8">{{ $reservation->donor?->phone }}</dd>

                    <dt class="col-sm-4 text-muted">Email</dt>
                    <dd class="col-sm-8">{{ $reservation->donor?->email }}</dd>

                    <dt class="col-sm-4 text-muted">Donor City</dt>
                    <dd class="col-sm-8">{{ $reservation->donor?->city?->name ?? 'N/A' }}</dd>

                    <hr class="my-2">

                    <dt class="col-sm-4 text-muted">Donation Type</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservation->donationType?->name }}</dd>

                    <dt class="col-sm-4 text-muted">Scheduled Date</dt>
                    <dd class="col-sm-8">{{ $reservation->scheduled_date?->format('Y-m-d') }}</dd>

                    @if($reservation->completed_at)
                        <dt class="col-sm-4 text-muted">Completed At</dt>
                        <dd class="col-sm-8 mb-0">{{ $reservation->completed_at->format('Y-m-d H:i:s') }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Step 1: Completion Confirmation -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0">1. Donation Completion</h2>
            </div>
            <div class="card-body">
                @if($reservation->status === 'pending' && $isBlockedByGap)
                    <p class="small text-danger mb-3">
                        This reservation cannot be marked as completed because the donor has not satisfied the
                        {{ $reservation->donationType?->minimum_gap_days }}-day minimum interval
                        (next eligible: <strong>{{ $completionEligibility['next_eligible_date'] }}</strong>).
                    </p>
                    <button type="button" class="btn btn-secondary w-100" disabled>
                        Confirm Donation Completion (Blocked &mdash; Gap Violated)
                    </button>
                @elseif($reservation->status === 'pending')
                    <p class="small text-muted">
                        Confirm once the donor has completed their blood donation session at your center.
                        This sets <code>status = completed</code> and records <code>completed_at</code>.
                    </p>
                    <form method="POST"
                          action="{{ route('bbc.reservations.complete', $reservation) }}"
                          data-confirm="Confirm that {{ $reservation->donor?->name }} completed this donation?">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Confirm Donation Completion</button>
                    </form>
                @elseif($reservation->status === 'completed')
                    <div class="text-success fw-semibold small">
                        Completed on {{ $reservation->completed_at?->format('Y-m-d H:i') }}.
                    </div>
                @else
                    <div class="text-muted small">
                        This reservation was cancelled by the donor and cannot be completed.
                    </div>
                @endif
            </div>
        </div>

        <!-- Step 2: Certificate Upload -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0">2. Completion Certificate</h2>
            </div>
            <div class="card-body">
                @if($reservation->certificate)
                    <div class="alert alert-success mb-0 small">
                        <div class="fw-semibold mb-1">Certificate Uploaded</div>
                        <div>Filename: <strong>{{ $reservation->certificate->original_filename }}</strong></div>
                        <div>Uploaded at: {{ $reservation->certificate->uploaded_at?->format('Y-m-d H:i') }}</div>
                    </div>
                @elseif($reservation->status === 'completed')
                    <form method="POST"
                          action="{{ route('bbc.reservations.certificate.store', $reservation) }}"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="certificate" class="form-label fw-semibold small">
                                Select Certificate File (PDF, JPG, PNG &mdash; Max 5 MB)
                            </label>
                            <input type="file"
                                   name="certificate"
                                   id="certificate"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="form-control @error('certificate') is-invalid @enderror"
                                   required>
                            @error('certificate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-blood w-100">Upload Certificate</button>
                    </form>
                @else
                    <p class="text-muted small mb-0">
                        Certificate upload unlocks after confirming donation completion.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
