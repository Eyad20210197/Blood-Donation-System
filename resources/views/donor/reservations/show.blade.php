@extends('layouts.app')

@section('title', 'Reservation ' . $reservation->reservation_number . ' — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Reservation <code>{{ $reservation->reservation_number }}</code></h1>
        <p class="text-muted mb-0">Present this reservation number when arriving at the blood bank center.</p>
    </div>
    <a href="{{ route('donor.reservations.index') }}" class="btn btn-outline-secondary">Back to My Reservations</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Appointment Details</h2>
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
                    <dt class="col-sm-4 text-muted">Reservation Number</dt>
                    <dd class="col-sm-8"><code>{{ $reservation->reservation_number }}</code></dd>

                    <dt class="col-sm-4 text-muted">Blood Bank Center</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservation->center?->name }}</dd>

                    <dt class="col-sm-4 text-muted">Center Location</dt>
                    <dd class="col-sm-8">{{ $reservation->center?->address }} ({{ $reservation->center?->city?->name }})</dd>

                    <dt class="col-sm-4 text-muted">Center Contact</dt>
                    <dd class="col-sm-8">{{ $reservation->center?->contact_number }}</dd>

                    <dt class="col-sm-4 text-muted">Donation Type</dt>
                    <dd class="col-sm-8">{{ $reservation->donationType?->name }} ({{ $reservation->donationType?->minimum_gap_days }}-day minimum gap)</dd>

                    <dt class="col-sm-4 text-muted">Scheduled Date</dt>
                    <dd class="col-sm-8">{{ $reservation->scheduled_date?->format('Y-m-d') }}</dd>

                    @if($reservation->completed_at)
                        <dt class="col-sm-4 text-muted">Completed At</dt>
                        <dd class="col-sm-8">{{ $reservation->completed_at->format('Y-m-d H:i') }}</dd>
                    @endif

                    <dt class="col-sm-4 text-muted">Medical Precautions</dt>
                    <dd class="col-sm-8 mb-0 text-secondary">{{ $reservation->donationType?->medical_precautions }}</dd>
                </dl>
            </div>

            @if($reservation->status === 'pending')
                <div class="card-footer bg-white d-flex justify-content-end">
                    <form method="POST"
                          action="{{ route('donor.reservations.cancel', $reservation) }}"
                          data-confirm="Are you sure you want to cancel this pending reservation?">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Cancel Pending Reservation</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0">Completion Certificate</h2>
            </div>
            <div class="card-body">
                @if($reservation->certificate)
                    <p class="small text-muted mb-2">
                        File: <strong>{{ $reservation->certificate->original_filename }}</strong><br>
                        Uploaded: {{ $reservation->certificate->uploaded_at?->format('Y-m-d H:i') }}
                    </p>
                    @if(Route::has('donor.certificates.download'))
                        <a href="{{ route('donor.certificates.download', $reservation->certificate) }}"
                           class="btn btn-success w-100">
                            Download Certificate
                        </a>
                    @else
                        <span class="badge bg-success">Certificate Available</span>
                    @endif
                @elseif($reservation->status === 'completed')
                    <p class="text-muted small mb-0">
                        Your donation has been confirmed as completed. Your certificate will appear here once uploaded by the Blood Bank Center.
                    </p>
                @else
                    <p class="text-muted small mb-0">
                        Certificates become available after the Blood Bank Center confirms donation completion.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
