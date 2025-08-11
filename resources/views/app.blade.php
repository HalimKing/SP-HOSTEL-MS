@extends('layouts.app')

@section('content')
  <div class="row gy-6">
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-primary h-100">
                            <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar me-4">
                                    <span class="avatar-initial rounded bg-label-primary"><i class="icon-base ri ri-car-line icon-24px"></i></span>
                                </div>
                                <h4 class="mb-0">42</h4>
                            </div>
                            <h6 class="mb-0 fw-normal">On route vehicles</h6>
                            <p class="mb-0">
                                <span class="me-1 fw-medium">+18.2%</span>
                                <small class="text-body-secondary">than last week</small>
                            </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-warning h-100">
                            <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar me-4">
                                    <span class="avatar-initial rounded bg-label-warning"><i class="icon-base ri ri-alert-line icon-24px"></i></span>
                                </div>
                                <h4 class="mb-0">8</h4>
                            </div>
                            <h6 class="mb-0 fw-normal">Vehicles with errors</h6>
                            <p class="mb-0">
                                <span class="me-1 fw-medium">-8.7%</span>
                                <small class="text-body-secondary">than last week</small>
                            </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-danger h-100">
                            <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar me-4">
                                    <span class="avatar-initial rounded bg-label-danger"><i class="icon-base ri ri-route-line icon-24px"></i></span>
                                </div>
                                <h4 class="mb-0">27</h4>
                            </div>
                            <h6 class="mb-0 fw-normal">Deviated from route</h6>
                            <p class="mb-0">
                                <span class="me-1 fw-medium">+4.3%</span>
                                <small class="text-body-secondary">than last week</small>
                            </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-info h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-info"><i class="icon-base ri ri-time-line icon-24px"></i></span>
                                    </div>
                                    <h4 class="mb-0">13</h4>
                                </div>
                            <h6 class="mb-0 fw-normal">Late vehicles</h6>
                            <p class="mb-0">
                                <span class="me-1 fw-medium">-2.5%</span>
                                <small class="text-body-secondary">than last week</small>
                            </p>
                            </div>
                        </div>
                    </div>
           
                </div>

               @include('components.data-table')

               @include('components.select')
@endsection