@extends('admin.index')

@section('title', 'Edit Car')

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Edite Car : {{ $car->name }}
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.cars.update', $car->id) }}" class="row gx-3" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-3">
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Name:
                                            @error('name')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') ? old('name') :$car->name }}"  >
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Type:
                                            @error('type')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="type" name="type"
                                        value='{{ old('type') ? old('type') :$car->type }}'>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Color:
                                            @error('color')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="color" name="color"
                                        value='{{ old('color') ? old('color') :$car->color }}'>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Plate Number:
                                            @error('plate_number')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="plate_number" name="plate_number"
                                        value='{{ old('plate_number') ? old('plate_number') :$car->plate_number }}'>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Model:
                                            @error('model')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="month" class="form-control" id="model" name="model"
                                        value='{{ old('model') ? old('model') :$car->model }}'>
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Status:
                                            @error('status')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="status" name="status"
                                          value='{{ old('status') ? old('status') :$car->status }}'>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">car image
                                            @error('image')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" type="file" id="image" name='image'
                                           value='{{ old('status') ? old('status') :$car->image }}'>
                                    </div>
                                    <div class="mb-3">
                                        <label for="lencese_image" class="form-label">Lencese Image
                                            @error('lencese_image')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input class="form-control" type="file" id="lencese_image" name='lencese_image'
                                          value='{{ old('status') ? old('status') :$car->lencese_image }}'>
                                    </div>

                                    <input type="submit" class="btn btn-primary" value="Submit">
                                </div> <!-- Prism Code -->
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    </div>
@endsection
