@extends('layouts.app')

@section('title', $center->name . ' — ' . config('app.name'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $center->name }}</h1>
        <p class="text-muted mb-0">Blood Bank Center Details &amp; Linked BBC Account</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.centers.edit', $center) }}" class="btn btn-blood">Edit Center</a>
        <a href="{{ route('admin.centers.index') }}" class="btn btn-outline-secondary">Back to List</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0">Center Details</h2>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Name</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $center->name }}</dd>

                    <dt class="col-sm-4 text-muted">City</dt>
                    <dd class="col-sm-8">{{ $center->city?->name }}</dd>

                    <dt class="col-sm-4 text-muted">Type</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ $center->type === 'government' ? 'bg-primary' : 'bg-info text-dark' }}">
                            {{ ucfirst($center->type) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Contact Number</dt>
                    <dd class="col-sm-8">{{ $center->contact_number }}</dd>

                    <dt class="col-sm-4 text-muted">Address</dt>
                    <dd class="col-sm-8">{{ $center->address }}</dd>

                    <dt class="col-sm-4 text-muted">Total Reservations</dt>
                    <dd class="col-sm-8 mb-0">{{ $center->reservations_count }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 mb-0">Linked BBC Login Account</h2>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Login Email</dt>
                    <dd class="col-sm-8"><code>{{ $center->user?->email }}</code></dd>

                    <dt class="col-sm-4 text-muted">Role</dt>
                    <dd class="col-sm-8"><span class="badge bg-secondary text-uppercase">BBC</span></dd>

                    <dt class="col-sm-4 text-muted">Created</dt>
                    <dd class="col-sm-8 mb-0">{{ $center->user?->created_at?->format('Y-m-d H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
