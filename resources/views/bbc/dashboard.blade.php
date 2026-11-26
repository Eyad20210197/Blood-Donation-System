@extends('layouts.app')

@section('title', 'BBC Operations Dashboard — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Blood Bank Center Portal</h1>
        @if($center)
            <p class="text-muted mb-0">
                <strong>{{ $center->name }}</strong> ({{ ucfirst($center->type) }}) &mdash; {{ $center->city?->name }}
            </p>
        @else
            <p class="text-danger mb-0">No Blood Bank Center is linked to this account yet.</p>
        @endif
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-secondary fs-6">Today: {{ $today }}</span>
        <a href="{{ route('bbc.reservations.index') }}" class="btn btn-blood">View Today's Schedule</a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('bbc.reservations.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label for="reservation_number" class="form-label fw-semibold mb-1">Lookup Reservation Number</label>
                <input type="text"
                       name="reservation_number"
                       id="reservation_number"
                       class="form-control"
                       placeholder="e.g., BD-20261126-XXXXXXXX">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Today's Pending Appointments</div>
                <div class="display-6 fw-bold my-1">{{ $todayPendingCount }}</div>
                <a href="{{ route('bbc.reservations.index') }}" class="small text-danger fw-semibold text-decoration-none">Open Today's Schedule &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Today's Completed Donations</div>
                <div class="display-6 fw-bold my-1">{{ $todayCompletedCount }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
