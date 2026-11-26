@extends('layouts.app')

@section('title', "Today's Schedule — " . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">{{ $center->name }} &mdash; Donor Schedule</h1>
        <p class="text-muted mb-0">
            @if($reservationNumber !== '')
                Search results for reservation number <code>{{ $reservationNumber }}</code> at your center.
            @else
                Showing appointments scheduled for today (<strong>{{ $today }}</strong>) at your center.
            @endif
        </p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('bbc.reservations.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label for="reservation_number" class="form-label fw-semibold mb-1">Search by Reservation Number</label>
                <input type="text"
                       name="reservation_number"
                       id="reservation_number"
                       value="{{ $reservationNumber }}"
                       class="form-control"
                       placeholder="Enter exact reservation number (BD-...)">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Search</button>
            </div>
            @if($reservationNumber !== '')
                <div class="col-auto">
                    <a href="{{ route('bbc.reservations.index') }}" class="btn btn-outline-secondary">Show Today's Schedule</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    @if($reservations->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            @if($reservationNumber !== '')
                No reservation matching <code>{{ $reservationNumber }}</code> was found for your center.
            @else
                No appointments are scheduled for today ({{ $today }}) at your center.
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Reservation #</th>
                        <th>Donor Name</th>
                        <th>National ID</th>
                        <th>Phone</th>
                        <th>Donation Type</th>
                        <th>Scheduled Date</th>
                        <th>Status</th>
                        <th>Certificate</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td><code>{{ $reservation->reservation_number }}</code></td>
                            <td class="fw-semibold">{{ $reservation->donor?->name }}</td>
                            <td><code>{{ $reservation->donor?->national_id }}</code></td>
                            <td>{{ $reservation->donor?->phone }}</td>
                            <td>{{ $reservation->donationType?->name }}</td>
                            <td>{{ $reservation->scheduled_date?->format('Y-m-d') }}</td>
                            <td>
                                @if($reservation->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($reservation->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-secondary">Cancelled</span>
                                @endif
                            </td>
                            <td>
                                @if($reservation->certificate)
                                    <span class="badge bg-success">Uploaded</span>
                                @else
                                    <span class="text-muted small">&mdash;</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('bbc.reservations.show', $reservation) }}" class="btn btn-sm btn-blood">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($reservations->hasPages())
            <div class="card-footer bg-white">
                {{ $reservations->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
