@extends('layouts.app')

@section('content')
  <div class="row gy-6">
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-primary h-100">
                            <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar me-4">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        <i class="icon-base ri ph--house-thin icon-24px"></i>
                                    </span>
                                </div>
                                <h4 class="mb-0">42</h4>
                            </div>
                            <h6 class="mb-0 fw-normal">Total Rooms</h6>
                            
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-warning h-100">
                            <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar me-4">
                                    <span class="avatar-initial rounded bg-label-warning"><i class="icon-base ri lucide--users icon-24px"></i></span>
                                </div>
                                <h4 class="mb-0">8</h4>
                            </div>
                            <h6 class="mb-0 fw-normal">Tenants</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-danger h-100">
                            <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar me-4">
                                    <span class="avatar-initial rounded bg-label-danger">
                                        <i class="icon-base ri pepicons-pencil--house-off icon-24px"></i>
                                    </span>
                                </div>
                                <h4 class="mb-0">27</h4>
                            </div>
                            <h6 class="mb-0 fw-normal">Rooms Occupied</h6>
                            
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-6">
                        <div class="card card-border-shadow-info h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-info">
                                            <i class="icon-base ri ph--house-thin icon-24px"></i>
                                        </span>
                                    </div>
                                    <h4 class="mb-0">13</h4>
                                </div>
                            <h6 class="mb-0 fw-normal">Rooms Available</h6>
                            
                            </div>
                        </div>
                    </div>
           
                </div>

               {{-- @include('components.data-table') --}}

@endsection