@extends('layouts.app')

@section('content')

<div class="row gy-6">
    <div class="col-12 pb-3">
        <div class="card h-100">
            <h5 class="card-header"><a href="{{ route('rooms.index') }}" class="">Rooms</a> | Edit</h5>
        </div>
    </div>
</div>
<div class="row gy-6">
    <div class="col-xl">
        <div class="card  h-100">
            <div class="col-xl">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Room Details</h5>
                    </div>
                    @include('includes.message')
                    <div class="card-body">
                        <form action="{{ route('rooms.update', $room->id)  }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input 
                                        type="text" 
                                        class="form-control @error('name') is-invalid @enderror" 
                                        id="basic-default-fullname" 
                                        name="name" 
                                        placeholder="Room Name" 
                                        value="{{ old('name', $room->name) }}"
                                    />
                                    <label for="basic-default-fullname">Room Name</label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input 
                                        type="text" 
                                        class="form-control @error('price') is-invalid @enderror" 
                                        id="basic-default-company" 
                                        name="price" 
                                        placeholder="2000" 
                                        pattern="^\d+(\.\d{1,2})?$"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                        value="{{ old('price', $room->price) }}"
                                    />
                                    <label for="basic-default-company">Price</label>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning" name="create">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection