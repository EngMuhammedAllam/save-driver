@extends('admin.index')

@section('title', 'Edit Trip')


@section('content')


    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                 Edit Trip  
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{route('admin.trips.update', $trip->id)}}" class="row gx-3" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-3">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Trip Number:
                                            @error('number')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="number" name="number"  value='{{ old('number') ? old('number'):$trip->number}}' >
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Destance:
                                            @error('destance')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="destance" name="destance" value='{{ old('destance') ? old('destance'):$trip->destance}}' >
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Date:
                                            @error('date')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="date" class="form-control" id="date" name="date" value='{{ old('date') ? old('date'):$trip->date}}' >
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Time:
                                            @error('time')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="time" class="form-control" id="time" name="time" value='{{ old('time') ? old('time'):$trip->time}}' >
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Car:
                                            @error('car_id')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="car_id" name="car_id">
                                            <option value="{{$trip->car->id}}" selected>{{$trip->car->name}}</option>
                                            @foreach($cars as $car)
                                                @if($car->name != $trip->car->name)
                                                  <option value="{{$car->id}}">{{$car->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Driver:
                                            @error('driver_id')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="driver_id" name="driver_id">
                                            <option value="{{$trip->driver->id}}" selected >{{ $trip->driver->name }}</option>
                                            @foreach($drivers as $driver)
                                                @if($driver->name != $trip->driver->name)
                                                   <option value="{{$driver->id}}">{{$driver->name}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Start Address:
                                            @error('start_address')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="start_address" name="start_address" value='{{ old('start_address') ? old('start_address'):$trip->start_address}}' >
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            End Address:
                                            @error('end_address')
                                                <span class="text-danger" style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="end_address" name="end_address" value='{{ old('end_address') ? old('end_address'):$trip->end_address}}' >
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
