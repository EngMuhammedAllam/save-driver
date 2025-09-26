@extends('admin.index')

@section('title', 'Create Risk')


@section('content')


    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                 Add New Risk  
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{route('admin.risks.store')}}" class="row gx-3" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-3">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Risk:
                                            @error('risk')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="risk" name="risk"  value="{{ old('risk') ? old('risk'):'' }}">
                                    </div>
                                    {{-- <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Risk Images:
                                            @error('risk_images')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="file" class="form-control" id="risk_images" name="risk_images">
                                    </div> --}}
                                    <div class="mb-3 col-xl-6">
                                        <label for="images" class="form-label">
                                            Risk Images:
                                        </label>
                                        <input class="form-control" type="file" id="images" name='images[]' multiple="">
                                    </div>                                   
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Car:
                                            @error('car_id')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="car_id" name="car_id">
                                            <option value="" selected disabled>Select Car</option>
                                            @foreach($cars as $car)
                                              <option value="{{$car->id}}" {{$car->id == old('car_id') ? 'selected' : ''}}>{{$car->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Driver:
                                            @error('driver_id')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="driver_id" name="driver_id">
                                            <option value="" selected disabled>Select Driver</option>
                                            @foreach($drivers as $driver)
                                              <option value="{{$driver->id}}" {{$driver->id == old('driver_id') ? 'selected' : ''}}>{{$driver->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Trip:
                                            @error('trip_id')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="trip_id" name="trip_id">
                                            <option value="" selected disabled>Select Trip</option>
                                            @foreach($trips as $trip)
                                              <option value="{{$trip->id}}" {{$trip->id == old('trip_id') ? 'selected' : ''}}>{{$trip->number}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <input type="submit" class="btn btn-primary" value="Submit">
                                    </div>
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
