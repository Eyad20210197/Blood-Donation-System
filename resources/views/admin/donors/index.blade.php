@extends('layouts.app')

@section('title', 'Registered Donors — ' . config('app.name'))

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Registered Donors</h1>
    <p class="text-muted mb-0">Search and review registered donor accounts across cities.</p>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.donors.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label fw-semibold mb-1">Search Name, Email, Phone, or National ID</label>
                <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Search donor...">
            </div>
            <div class="col-md-4">
                <label for="city_id" class="form-label fw-semibold mb-1">City</label>
                <select name="city_id" id="city_id" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected($selectedCityId === $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Search</button>
            </div>
            @if($search !== '' || $selectedCityId !== null)
                <div class="col-auto">
                    <a href="{{ route('admin.donors.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    @if($donors->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            No registered donors match your search criteria.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Donor Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>National ID</th>
                        <th>City</th>
                        <th>Reservations</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donors as $donor)
                        <tr>
                            <td class="fw-semibold">{{ $donor->name }}</td>
                            <td>{{ $donor->email }}</td>
                            <td>{{ $donor->phone }}</td>
                            <td><code>{{ $donor->national_id }}</code></td>
                            <td>{{ $donor->city?->name ?? 'N/A' }}</td>
                            <td>{{ $donor->reservations_count }}</td>
                            <td class="text-muted small">{{ $donor->created_at?->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($donors->hasPages())
            <div class="card-footer bg-white">
                {{ $donors->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
