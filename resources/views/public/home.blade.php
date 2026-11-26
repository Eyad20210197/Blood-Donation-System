@extends('layouts.app')

@section('title', 'Blood Bank Centers — ' . config('app.name'))

@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 border shadow-sm">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-danger mb-2">Blood Donation Scheduling &amp; Management System</span>
            <h1 class="display-6 fw-bold text-dark">Find a Blood Bank Center &amp; Schedule Your Donation</h1>
            <p class="lead text-secondary mb-0">
                Browse registered government and private blood bank centers by city, register as a donor,
                book appointments with automatic donation-gap eligibility checks, and download verified completion certificates.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            @guest
                <a href="{{ route('register') }}" class="btn btn-blood btn-lg me-2">Register as Donor</a>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Login</a>
            @else
                @if(auth()->user()->isDonor() && Route::has('donor.reservations.create'))
                    <a href="{{ route('donor.reservations.create') }}" class="btn btn-blood btn-lg">Book Donation</a>
                @endif
            @endguest
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('public.home') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label for="city_id" class="form-label fw-semibold mb-1">Search Centers by City</label>
                <select name="city_id" id="city_id" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected($selectedCityId === $city->id)>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Filter</button>
            </div>
            @if($selectedCityId !== null)
                <div class="col-auto">
                    <a href="{{ route('public.home') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Registered Blood Bank Centers</h2>
        <span class="badge bg-secondary">{{ $centers->total() }} {{ Str::plural('Center', $centers->total()) }}</span>
    </div>

    @if($centers->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            <p class="mb-1 fw-semibold">No blood bank centers found.</p>
            <p class="small mb-0">
                @if($selectedCityId !== null)
                    Try clearing the city filter to view centers in all cities.
                @else
                    Registered centers added by the administrator will appear here.
                @endif
            </p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Center Name</th>
                        <th>City</th>
                        <th>Type</th>
                        <th>Address</th>
                        <th>Contact Number</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($centers as $center)
                        <tr>
                            <td class="fw-semibold">{{ $center->name }}</td>
                            <td>{{ $center->city?->name }}</td>
                            <td>
                                @if($center->type === 'government')
                                    <span class="badge bg-primary">Government</span>
                                @else
                                    <span class="badge bg-info text-dark">Private</span>
                                @endif
                            </td>
                            <td>{{ $center->address }}</td>
                            <td>{{ $center->contact_number }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($centers->hasPages())
            <div class="card-footer bg-white">
                {{ $centers->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
