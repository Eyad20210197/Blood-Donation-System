@extends('layouts.app')

@section('title', 'My Certificates — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">My Completion Certificates</h1>
        <p class="text-muted mb-0">Download verified blood donation certificates uploaded by Blood Bank Centers.</p>
    </div>
    <a href="{{ route('donor.reservations.index') }}" class="btn btn-outline-secondary">View All Reservations</a>
</div>

<div class="card shadow-sm border-0">
    @if($certificates->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            <p class="fw-semibold mb-1">No completion certificates available yet.</p>
            <p class="small mb-0">
                Once a Blood Bank Center confirms your donation as completed and uploads your certificate, it will appear here for download.
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Reservation #</th>
                        <th>Blood Bank Center</th>
                        <th>Donation Type</th>
                        <th>Completed Date</th>
                        <th>Certificate File</th>
                        <th>Uploaded At</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($certificates as $certificate)
                        <tr>
                            <td>
                                <a href="{{ route('donor.reservations.show', $certificate->reservation) }}" class="text-decoration-none">
                                    <code>{{ $certificate->reservation?->reservation_number }}</code>
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $certificate->reservation?->center?->name }}</div>
                                <div class="small text-muted">{{ $certificate->reservation?->center?->city?->name }}</div>
                            </td>
                            <td>{{ $certificate->reservation?->donationType?->name }}</td>
                            <td>{{ $certificate->reservation?->completed_at?->format('Y-m-d') }}</td>
                            <td>{{ $certificate->original_filename }}</td>
                            <td class="small text-muted">{{ $certificate->uploaded_at?->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('donor.certificates.download', $certificate) }}"
                                   class="btn btn-sm btn-success">
                                    Download
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($certificates->hasPages())
            <div class="card-footer bg-white">
                {{ $certificates->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
