@extends('layouts.app')

@section('title', 'Manage Donation Types — ' . config('app.name'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 mb-1">Donation Types</h1>
        <p class="text-muted mb-0">Configure donation categories, minimum gap days, and medical precautions.</p>
    </div>
    <a href="{{ route('admin.donation-types.create') }}" class="btn btn-blood">+ Add Donation Type</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.donation-types.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label for="search" class="form-label fw-semibold mb-1">Search Donation Type</label>
                <input type="text" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="e.g., Whole Blood">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-blood">Search</button>
            </div>
            @if($search !== '')
                <div class="col-auto">
                    <a href="{{ route('admin.donation-types.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    @if($donationTypes->isEmpty())
        <div class="card-body text-center py-5 text-muted">
            No donation types found.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Type Name</th>
                        <th>Minimum Gap</th>
                        <th>Medical Precautions</th>
                        <th>Reservations</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donationTypes as $type)
                        <tr>
                            <td class="fw-semibold">{{ $type->name }}</td>
                            <td><span class="badge bg-dark">{{ $type->minimum_gap_days }} days</span></td>
                            <td class="small text-secondary" style="max-width: 420px;">{{ $type->medical_precautions }}</td>
                            <td>{{ $type->reservations_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.donation-types.edit', $type) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST"
                                      action="{{ route('admin.donation-types.destroy', $type) }}"
                                      class="d-inline"
                                      data-confirm="Delete donation type '{{ $type->name }}'? Types referenced by reservations cannot be deleted.">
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
        @if($donationTypes->hasPages())
            <div class="card-footer bg-white">
                {{ $donationTypes->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
