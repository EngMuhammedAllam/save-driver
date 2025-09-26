@extends('admin.index')

@section('title', 'Edit Drivers')

@section('content')


    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                 Edite Driver 
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{route('admin.drivers.update' , $driver->id)}}" class="row gx-3" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-3">
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Name:
                                            @error('name')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') ? old('name'):$driver->name }}">
                                    </div>
                                    {{-- <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Type:
                                            @error('type')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="type" name="type" value="{{ old('type') ? old('type'):$driver->type}}">
                                    </div> --}}
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Gender:
                                            @error('gender')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="gender" name="gender">
                                            <option value="{{$driver->gender}}" {{ old('gender') ? old('gender'):$driver->gender}}" selected >{{$driver->gender}}</option>
                                            @if($driver->gender == 'male')
                                                <option value="female" {{ old('gender') == 'female' ? 'selected':'' }}>Female</option>
                                            @elseif($driver->gender == 'female')
                                                <option value="male" {{ old('gender') == 'male' ? 'selected':'' }}>Male</option>
                                            @endif
                                            
                                        </select>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Birth Date:
                                            @error('birth_date')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="date" class="form-control" id="birth_date" name="birth_date"  value="{{ old('birth_date') ? old('birth_date'):$driver->birth_date}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            National ID:
                                            @error('national_id')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="national_id" name="national_id" value="{{ old('national_id') ? old('national_id'):$driver->national_id}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Passport:
                                            @error('passport')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="passport" name="passport" value="{{ old('passport') ? old('passport'):$driver->passport}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Address:
                                            @error('address')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="address" name="address"  value="{{ old('address') ? old('address'):$driver->address}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Phone:
                                            @error('phone')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') ? old('phone'):$driver->phone}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Email:
                                            @error('email')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') ? old('email'):$driver->email}}">
                                    </div>
                                    {{-- <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Status :
                                            @error('status')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="status" name="status" value="{{ old('status') ? old('status'):$driver->status}}">
                                    </div> --}}
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            License:
                                            @error('license')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="license" name="license" value="{{ old('license') ? old('license'):$driver->license}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Nationality:
                                            @error('nationality')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="nationality" name="nationality" value="{{ old('nationality') ? old('nationality'):$driver->nationality}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Family Phone:
                                            @error('family_phone')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="family_phone" name="family_phone" value="{{ old('family_phone') ? old('family_phone'):$driver->family_phone}}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Family Address:
                                            @error('family_address')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="family_address" name="family_address" value="{{ old('family_address') ? old('family_address'):$driver->family_address}}">
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                                        <label for="image" class="form-label">
                                             Image
                                            @error('image')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" type="file" id="image" name='image'>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                                        <label for="lencese_image" class="form-label">
                                            Lencese Image
                                            @error('lencese_image')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" type="file" id="lencese_image" name='lencese_image'>
                                    </div>
                                    <input type="submit" class="btn btn-primary" value="Submit">
                                </div>                 <!-- Prism Code -->
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
