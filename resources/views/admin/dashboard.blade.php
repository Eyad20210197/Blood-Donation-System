@extends('layouts.app')

@section('title', 'Admin Dashboard — ' . config('app.name'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Administrator Dashboard</h1>
        <p class="text-muted mb-0">Manage system cities, blood bank centers, BBC accounts, donation types, and donor records.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Cities</div>
                <div class="display-6 fw-bold my-1">{{ $citiesCount }}</div>
                @if(Route::has('admin.cities.index'))
                    <a href="{{ route('admin.cities.index') }}" class="small text-danger fw-semibold text-decoration-none">Manage Cities &rarr;</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Blood Bank Centers</div>
                <div class="display-6 fw-bold my-1">{{ $centersCount }}</div>
                @if(Route::has('admin.centers.index'))
                    <a href="{{ route('admin.centers.index') }}" class="small text-danger fw-semibold text-decoration-none">Manage Centers &rarr;</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Donation Types</div>
                <div class="display-6 fw-bold my-1">{{ $donationTypesCount }}</div>
                @if(Route::has('admin.donation-types.index'))
                    <a href="{{ route('admin.donation-types.index') }}" class="small text-danger fw-semibold text-decoration-none">Manage Types &rarr;</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Registered Donors</div>
                <div class="display-6 fw-bold my-1">{{ $donorsCount }}</div>
                @if(Route::has('admin.donors.index'))
                    <a href="{{ route('admin.donors.index') }}" class="small text-danger fw-semibold text-decoration-none">View Donors &rarr;</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
