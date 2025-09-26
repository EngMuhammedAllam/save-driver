@extends('admin.index')

@section('title', 'Crete Trip')

@push('style')
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <style>
        #map {
            height: 600px !important;
            width: 100%;
        }
    </style>
@endpush

@section('content')


    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Create Trip
                            </div>
                        </div>
                        <div class="card-body" id="myForm">
                            <form action="{{ route('admin.trips.store') }}" class="row gx-3" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="row gy-3">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Trip Number:
                                            @error('number')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="number" name="number"
                                            value='{{ old('number') ? old('number') : '' }}'>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Destance:
                                            @error('destance')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="distance" name="destance"
                                            value='{{ old('destance') ? old('destance') : '' }}'>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Date:
                                            @error('date')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="date" class="form-control" id="date" name="date"
                                            value='{{ old('date') ? old('date') : '' }}'>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Time:
                                            @error('time')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="time" class="form-control" id="time" name="time"
                                            value='{{ old('time') ? old('time') : '' }}'>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Car:
                                            @error('car_id')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="car_id" name="car_id">
                                            <option selected disabled>Slect Car</option>
                                            @foreach ($cars as $car)
                                                <option value="{{ $car->id }}">{{ $car->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">
                                            Driver:
                                            @error('driver_id')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" id="driver_id"
                                            name="driver_id">
                                            <option selected disabled>Slect Driver</option>
                                            @foreach ($drivers as $driver)
                                                <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="projectinput1"> Start Address </label>
                                            <input type="text" id="startAddress" class="form-control" placeholder=" "
                                                name="start_address">
                                            @error('address')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label for="projectinput1"> End Address </label>
                                            <input type="text" id="endAddress" class="form-control" placeholder="" name="end_address">
                                            @error('address')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>



                                    <div id="map"></div>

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

    </div>

@endsection


@push('js')
<script>
    var map;
    var markers = {};
    var geocoder;
    var startAutocomplete;
    var endAutocomplete;
    var directionsService;

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 26.8206, lng: 30.8025 }, // Egypt's approximate center
            zoom: 6
        });

        geocoder = new google.maps.Geocoder();
        directionsService = new google.maps.DirectionsService();

        // Create markers labeled A and B
        markers.A = createMarker({ lat: 26.8206, lng: 30.8025 }, 'A');
        markers.B = createMarker({ lat: 27.2579, lng: 33.8116 }, 'B');

        startAutocomplete = new google.maps.places.Autocomplete(document.getElementById('startAddress'), {
            componentRestrictions: { country: 'eg' },
            fields: ['address_components', 'geometry', 'name'],
            types: ['geocode']
        });

        endAutocomplete = new google.maps.places.Autocomplete(document.getElementById('endAddress'), {
            componentRestrictions: { country: 'eg' },
            fields: ['address_components', 'geometry', 'name'],
            types: ['geocode']
        });

        markers.A.addListener('dragend', function () {
            updateAddressAndCalculateDistance(markers.A, 'startAddress', markers.B);
        });

        markers.B.addListener('dragend', function () {
            updateAddressAndCalculateDistance(markers.B, 'endAddress', markers.A);
        });

        startAutocomplete.addListener('place_changed', function () {
            var place = startAutocomplete.getPlace();
            if (place.geometry) {
                markers.A.setPosition(place.geometry.location);
                updateAddressAndCalculateDistance(markers.A, 'startAddress', markers.B);
            }
        });

        endAutocomplete.addListener('place_changed', function () {
            var place = endAutocomplete.getPlace();
            if (place.geometry) {
                markers.B.setPosition(place.geometry.location);
                updateAddressAndCalculateDistance(markers.B, 'endAddress', markers.A);
            }
        });
    }

    function createMarker(position, label) {
        return new google.maps.Marker({
            map: map,
            position: position,
            draggable: true,
            label: label
        });
    }

    function updateAddressAndCalculateDistance(marker, addressInputId, otherMarker) {
        geocoder.geocode({ 'location': marker.getPosition(), 'language': 'en' }, function (results, status) {
            if (status === 'OK') {
                if (results[0]) {
                    document.getElementById(addressInputId).value = results[0].formatted_address;
                    calculateDistance(markers.A.getPosition(), markers.B.getPosition());
                } else {
                    console.error('No results found');
                }
            } else {
                console.error('Geocoder failed due to: ' + status);
            }
        });
    }

    function calculateDistance(start, end) {
        var request = {
            origin: start,
            destination: end,
            travelMode: 'DRIVING'
        };

        directionsService.route(request, function (result, status) {
            if (status == 'OK') {
                var distance = result.routes[0].legs[0].distance.text;
                document.getElementById('distance').value = distance;
            }
        });
    }
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCNeP4vlmQ8y_Sq7EtKk8_mEN47PapWIuI&libraries=places&callback=initMap&language=en"></script>




@endpush


{{-- 
    
    https://maps.googleapis.com/maps/api/geocode/json?latlng=44.4647452,7.3553838&key=YOUR_API_KEY
    
    --}}