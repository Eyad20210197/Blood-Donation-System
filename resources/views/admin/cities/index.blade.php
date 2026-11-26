@extends('layouts.app')

@section('title', 'Manage Cities — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">City Management</h1>
        <p class="text-muted mb-0">Add, search, edit, or remove unreferenced cities.</p>
    </div>
    <a href="{{ route('admin.cities.create') }}" class="btn btn-blood">+ Add City</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.cities.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label for="search" class="form-label fw-semibold mb-1">Search City Name</label>
                <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="e.g., Cairo">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Search</button>
            </div>
            @if($search !== '')
                <div class="col-auto">
                    <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    @if($cities->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            No cities found.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>City Name</th>
                        <th>Linked Donors</th>
                        <th>Linked Centers</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cities as $city)
                        <tr>
                            <td class="fw-semibold">{{ $city->name }}</td>
                            <td>{{ $city->users_count }}</td>
                            <td>{{ $city->blood_bank_centers_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST"
                                      action="{{ route('admin.cities.destroy', $city) }}"
                                      class="d-inline"
                                      data-confirm="Are you sure you want to delete '{{ $city->name }}'?">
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
        @if($cities->hasPages())
            <div class="card-footer bg-white">
                {{ $cities->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
