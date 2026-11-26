@extends('layouts.app')

@section('title', 'Donor Dashboard — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Welcome, {{ $donor->name }}</h1>
        <p class="text-muted mb-0">
            City: <strong>{{ $donor->city?->name ?? 'N/A' }}</strong> &middot;
            National ID: <code>{{ $donor->national_id }}</code>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('donor.profile.edit') }}" class="btn btn-outline-secondary">Edit Profile</a>
        <a href="{{ route('donor.reservations.create') }}" class="btn btn-blood">Book New Appointment</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Pending Reservations</div>
                <div class="display-6 fw-bold my-1">{{ $pendingCount }}</div>
                <a href="{{ route('donor.reservations.index') }}" class="small text-danger fw-semibold text-decoration-none">View Reservations &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Completed Donations</div>
                <div class="display-6 fw-bold my-1">{{ $completedCount }}</div>
                <a href="{{ route('donor.donation-types.index') }}" class="small text-danger fw-semibold text-decoration-none">Donation Types &amp; Gaps &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Certificates Available</div>
                <div class="display-6 fw-bold my-1">{{ $certificatesCount }}</div>
                <a href="{{ route('donor.certificates.index') }}" class="small text-danger fw-semibold text-decoration-none">My Certificates &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
