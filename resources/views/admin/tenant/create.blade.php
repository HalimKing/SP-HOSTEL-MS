@extends('layouts.app')

@section('content')
<div class="row gy-6">
    <div class="col-12 pb-3">
        <div class="card h-100">
            <h5 class="card-header"><a href="{{ route('tenants.index') }}" class="">Tenants</a> | Create</h5>
        </div>
    </div>
</div>
<div class="row gy-6">
    <div class="col-xl">
        <div class="card h-100">
            <div class="col-xl">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Tenant Information</h5>
                    </div>
                    @include('includes.message')
                    <div class="card-body">
                        <form action="{{ route('tenants.store') }}" method="POST">
                            @csrf
                              
                            <div class="form-floating form-floating-outline mb-6">
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="basic-default-fullname" name="name" placeholder="Full Name" value="{{ old('name') }}" required />
                                    <label for="basic-default-fullname">Full Name</label>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="basic-default-company" name="nickname" placeholder="Nickname" value="{{ old('nickname') }}" />
                                    <label for="basic-default-company">Nickname</label>
                                </div>
                            </div>
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <select name="gender" class="form-select text-capitalize" id="gender" required>
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <label for="gender">Gender</label>
                                    @error('gender')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <select name="room_id" class="form-select text-capitalize" id="room_id" required>
                                        <option value="" disabled selected>Select Room</option>
                                        @foreach($rooms as $room)
                                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                                {{ $room->name }} 
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="room_id">Rooms</label>
                                    @error('room_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" required />
                                    <label for="phone">Phone Number</label>
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="tel" class="form-control" id="alt_phone" name="alt_phone" placeholder="Alternative Phone" value="{{ old('alt_phone') }}" />
                                    <label for="alt_phone">Alternative Phone</label>
                                </div>
                            </div>
                            <div class="form-floating form-floating-outline mb-6">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{ old('email') }}" />
                                <label for="email">Email</label>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <select name="country" class="form-select text-capitalize" id="country" required>
                                        <option value="" disabled selected>Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                                        @endforeach
                                    </select>
                                    <label for="country">Country</label>
                                    @error('country')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="region" name="region" placeholder="Region" value="{{ old('region') }}" required />
                                    <label for="region">Region</label>
                                    @error('region')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="town" name="city" placeholder="Town" value="{{ old('city') }}" required />
                                    <label for="town">Town/City</label>
                                    @error('city')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="gps_address" name="gps_address" placeholder="GPS Address" value="{{ old('gps_address') }}" />
                                    <label for="gps_address">GPS Address</label>
                                </div>
                            </div>

                            <h5 class="mb-3 mt-5">Guardian/Relative Information</h5>
                            
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="guardian_name" name="guardian_name" placeholder="Full Name" value="{{ old('guardian_name') }}" required />
                                    <label for="guardian_name">Full Name</label>
                                    @error('guardian_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="text" class="form-control" id="guardian_relation" name="guardian_relation" placeholder="Relationship" value="{{ old('guardian_relation') }}" required />
                                    <label for="guardian_relation">Relationship</label>
                                    @error('guardian_relation')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex gap-4 ">
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <select name="guardian_gender" class="form-select text-capitalize" id="guardian_gender" required>
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="male" {{ old('guardian_gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('guardian_gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('guardian_gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <label for="guardian_gender">Gender</label>
                                    @error('guardian_gender')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-floating form-floating-outline mb-6 w-100">
                                    <input type="tel" class="form-control" id="guardian_phone" name="guardian_phone" placeholder="Phone Number" value="{{ old('guardian_phone') }}" required />
                                    <label for="guardian_phone">Phone Number</label>
                                    @error('guardian_phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-floating form-floating-outline mb-6">
                                <input type="tel" class="form-control" id="guardian_alt_phone" name="guardian_alt_phone" placeholder="Alternative Phone" value="{{ old('guardian_alt_phone') }}" />
                                <label for="guardian_alt_phone">Alternative Phone</label>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary" name="action" value="save">Save</button>
                                <button type="submit" class="btn btn-outline-primary" name="action" value="save_and_add">Save & Create Another</button>
                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection