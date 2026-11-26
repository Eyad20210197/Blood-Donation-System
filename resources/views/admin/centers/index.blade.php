@extends('layouts.app')

@section('title', 'Manage Blood Bank Centers — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Blood Bank Centers</h1>
        <p class="text-muted mb-0">Manage registered blood bank centers and their linked BBC login accounts.</p>
    </div>
    <a href="{{ route('admin.centers.create') }}" class="btn btn-blood">+ Add Blood Bank Center</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.centers.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="city_id" class="form-label fw-semibold mb-1">Filter by City</label>
                <select name="city_id" id="city_id" class="form-select">
                    <option value="">All Cities</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected($selectedCityId === $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="search" class="form-label fw-semibold mb-1">Center Name</label>
                <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Search center name...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Filter</button>
            </div>
            @if($selectedCityId !== null || $search !== '')
                <div class="col-auto">
                    <a href="{{ route('admin.centers.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th>BBC Login Email</th>
                        <th>Contact</th>
                        <th>Reservations</th>
                        <th class="text-end">Actions</th>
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
                            <td><code>{{ $center->user?->email }}</code></td>
                            <td>{{ $center->contact_number }}</td>
                            <td>{{ $center->reservations_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.centers.show', $center) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('admin.centers.edit', $center) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST"
                                      action="{{ route('admin.centers.destroy', $center) }}"
                                      class="d-inline"
                                      data-confirm="Delete center '{{ $center->name }}'? Centers with historical reservations cannot be deleted.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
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
