@extends('layouts.app')

@section('title', 'My Reservations — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">My Reservation History</h1>
        <p class="text-muted mb-0">Track your scheduled, completed, and cancelled donation appointments.</p>
    </div>
    <a href="{{ route('donor.reservations.create') }}" class="btn btn-blood">+ Book New Appointment</a>
</div>

<div class="card shadow-sm border-0">
    @if($reservations->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            <p class="fw-semibold mb-1">You have no reservations yet.</p>
            <p class="small mb-3">Schedule your first blood donation appointment at any registered center.</p>
            <a href="{{ route('donor.reservations.create') }}" class="btn btn-blood btn-sm">Book Appointment</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Reservation #</th>
                        <th>Center</th>
                        <th>Donation Type</th>
                        <th>Scheduled Date</th>
                        <th>Status</th>
                        <th>Certificate</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td><code>{{ $reservation->reservation_number }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $reservation->center?->name }}</div>
                                <div class="small text-muted">{{ $reservation->center?->city?->name }}</div>
                            </td>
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
                                @if($reservation->certificate && Route::has('donor.certificates.download'))
                                    <a href="{{ route('donor.certificates.download', $reservation->certificate) }}"
                                       class="btn btn-sm btn-outline-success">
                                        Download
                                    </a>
                                @elseif($reservation->certificate)
                                    <span class="badge bg-success">Uploaded</span>
                                @else
                                    <span class="text-muted small">&mdash;</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('donor.reservations.show', $reservation) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Details
                                </a>

                                @if($reservation->status === 'pending')
                                    <form method="POST"
                                          action="{{ route('donor.reservations.cancel', $reservation) }}"
                                          class="d-inline"
                                          data-confirm="Are you sure you want to cancel reservation {{ $reservation->reservation_number }}?">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </form>
                                @endif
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
