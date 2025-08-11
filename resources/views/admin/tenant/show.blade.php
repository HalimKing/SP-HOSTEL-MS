@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">
                    <span class="text-muted fw-light">Tenants /</span> {{ $tenant->name }}
                    
                </h4>
                <div>
                    <div class="btn-group">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-cog me-1"></i> Actions
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown">
                            <li><a class="dropdown-item" href="{{ route('tenants.edit', $tenant->id) }}"><i class="bx bx-edit-alt me-1"></i> Edit</a></li>
                            
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('tenants.pdf-download', $tenant->id) }}"><i class="bx bx-file-pdf me-1"></i> Download PDF</a></li>
                            <li>
                                {{-- <form action="{{ route('tenants.status', $tenant->id) }}" method="POST"> --}}
                                <form action="" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="dropdown-item" name="status" value="{{ $tenant->status === 'active' ? 'inactive' : 'active' }}">
                                        <i class="bx bx-{{ $tenant->status === 'active' ? 'pause-circle' : 'play-circle' }} me-1"></i>
                                        Mark as {{ $tenant->status === 'active' ? 'Inactive' : 'Active' }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <!-- Tenant Profile Header -->
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded-circle bg-label-primary" style="font-size: 1.5rem;">
                                {{ strtoupper(substr($tenant->name, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $tenant->name }}</h5>
                            <small class="text-muted">Tenant ID: {{ $tenant->id }} • Joined {{ $tenant->created_at->format('M d, Y') }}</small>
                        </div>
                    </div>
                    <div class="d-flex">
                        <span class="badge bg-label-{{ $tenant->room->status === 'occupied' ? 'success' : 'warning' }} me-2">
                            Room {{ $tenant->room->name }} ({{ ucfirst($tenant->room->status) }})
                        </span>
                    </div>
                </div>

                <!-- Tenant Details -->
                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="section-label mb-3">Basic Information</h6>
                            <div class="info-container">
                                <div class="info-item">
                                    <span class="info-label">Status:</span>
                                    <span class="info-value">
                                        <span class="badge bg-{{ $tenant->status === 'active' ? 'success' : ($tenant->status === 'inactive' ? 'secondary' : 'warning') }}">
                                            {{ ucfirst($tenant->status) }}
                                        </span>
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Nickname:</span>
                                    <span class="info-value">{{ $tenant->nickname ?? 'Not specified' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Gender:</span>
                                    <span class="info-value text-capitalize">{{ $tenant->gender }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Assigned Room:</span>
                                    <span class="info-value">
                                        <a href="{{ route('rooms.show', $tenant->room_id) }}" class="text-primary">
                                            {{ $tenant->room->name }}
                                        </a>
                                        <span class="badge bg-label-{{ $tenant->room->status === 'occupied' ? 'success' : 'warning' }} ms-2">
                                            {{ ucfirst($tenant->room->status) }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="section-label mb-3">Contact Information</h6>
                            <div class="info-container">
                                <div class="info-item">
                                    <span class="info-label">Phone:</span>
                                    <span class="info-value">
                                        <a href="tel:{{ $tenant->phone }}" class="text-primary">{{ $tenant->phone }}</a>
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Alt. Phone:</span>
                                    <span class="info-value">
                                        @if($tenant->alt_phone)
                                            <a href="tel:{{ $tenant->alt_phone }}" class="text-primary">{{ $tenant->alt_phone }}</a>
                                        @else
                                            Not specified
                                        @endif
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Email:</span>
                                    <span class="info-value">
                                        @if($tenant->email)
                                            <a href="mailto:{{ $tenant->email }}" class="text-primary">{{ $tenant->email }}</a>
                                        @else
                                            Not specified
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <!-- Address Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="section-label mb-3">Address Information</h6>
                            <div class="info-container">
                                <div class="info-item">
                                    <span class="info-label">Country:</span>
                                    <span class="info-value">{{ $tenant->country }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Region:</span>
                                    <span class="info-value">{{ $tenant->region }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">City/Town:</span>
                                    <span class="info-value">{{ $tenant->city }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">GPS Address:</span>
                                    <span class="info-value">
                                        @if($tenant->gps_address)
                                            <a href="https://maps.google.com/?q={{ urlencode($tenant->gps_address) }}" target="_blank" class="text-primary">
                                                {{ $tenant->gps_address }}
                                            </a>
                                        @else
                                            Not specified
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Guardian Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="section-label mb-3">Guardian Information</h6>
                            <div class="info-container">
                                <div class="info-item">
                                    <span class="info-label">Full Name:</span>
                                    <span class="info-value">{{ $tenant->guardian_name }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Relationship:</span>
                                    <span class="info-value">{{ $tenant->guardian_relation }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Gender:</span>
                                    <span class="info-value text-capitalize">{{ $tenant->guardian_gender }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Phone:</span>
                                    <span class="info-value">
                                        <a href="tel:{{ $tenant->guardian_phone }}" class="text-primary">{{ $tenant->guardian_phone }}</a>
                                    </span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Alt. Phone:</span>
                                    <span class="info-value">
                                        @if($tenant->guardian_alt_phone)
                                            <a href="tel:{{ $tenant->guardian_alt_phone }}" class="text-primary">{{ $tenant->guardian_alt_phone }}</a>
                                        @else
                                            Not specified
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-chevron-left me-1"></i> Back to Tenants
                    </a>
                    <div class="text-muted">
                        <small>
                            Created: {{ $tenant->created_at->format('M d, Y h:i A') }} • 
                            Last updated: {{ $tenant->updated_at->format('M d, Y h:i A') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .section-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #566a7f;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-container {
        background-color: #f8f9fa;
        border-radius: 0.375rem;
        padding: 1rem;
    }

    .info-item {
        display: flex;
        margin-bottom: 0.75rem;
        align-items: center;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 500;
        color: #566a7f;
        width: 140px;
        flex-shrink: 0;
    }

    .info-value {
        color: #3a4166;
        word-break: break-word;
    }

    .card-header {
        border-bottom: 1px solid #d9dee3;
        background-color: #f8f9fa;
    }

    .card-footer {
        border-top: 1px solid #d9dee3;
        background-color: #f8f9fa;
    }

    .badge {
        font-weight: 500;
    }

    .bg-label-primary {
        background-color: rgba(105, 108, 255, 0.16);
        color: #696cff;
    }

    .bg-label-success {
        background-color: rgba(40, 199, 111, 0.16);
        color: #28c76f;
    }

    .bg-label-warning {
        background-color: rgba(255, 159, 67, 0.16);
        color: #ff9f43;
    }

    .bg-label-secondary {
        background-color: rgba(130, 134, 139, 0.16);
        color: #82868b;
    }
</style>
@endsection