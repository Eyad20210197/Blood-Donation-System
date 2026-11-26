@extends('layouts.app')

@section('title', 'Browse Centers — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Browse Blood Bank Centers</h1>
        <p class="text-muted mb-0">Filter registered blood bank centers by city and schedule an appointment.</p>
    </div>
    <a href="{{ route('donor.reservations.create') }}" class="btn btn-blood">Book Appointment</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('donor.centers.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="city_id" class="form-label fw-semibold mb-1">Filter by City</label>
                <select name="city_id" id="city_id" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected($selectedCityId === $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Filter</button>
            </div>
            @if($selectedCityId !== null)
                <div class="col-auto">
                    <a href="{{ route('donor.centers.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    @if($centers->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            No blood bank centers found.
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
                        <th>Contact</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($centers as $center)
                        <tr>
                            <td class="fw-semibold">{{ $center->name }}</td>
                            <td>{{ $center->city?->name }}</td>
                            <td>
                                <span class="badge {{ $center->type === 'government' ? 'bg-primary' : 'bg-info text-dark' }}">
                                    {{ ucfirst($center->type) }}
                                </span>
                            </td>
                            <td>{{ $center->address }}</td>
                            <td>{{ $center->contact_number }}</td>
                            <td class="text-end">
                                <a href="{{ route('donor.reservations.create', ['center_id' => $center->id]) }}"
                                   class="btn btn-sm btn-blood">
                                    Book Here
                                </a>
                            </td>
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
