
@extends('admin.index')

@section('title', 'Trip')


@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                List Of Trips
                            </div>
                            <div class="prism-toggle">
                                <a class="btn btn-sm btn-primary" href="{{ route('admin.trips.create') }}">Add New Trip</a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if (Session::has('success'))
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <svg class="flex-shrink-0 me-2 svg-success" xmlns="http://www.w3.org/2000/svg"
                                        height="1.5rem" viewBox="0 0 24 24" width="1.5rem" fill="#000000">
                                        <path d="M0 0h24v24H0V0zm0 0h24v24H0V0z" fill="none"></path>
                                        <path
                                            d="M16.59 7.58L10 14.17l-3.59-3.58L5 12l5 5 8-8zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z">
                                        </path>
                                    </svg>
                                    <div>
                                        {{ Session::get('success') }}
                                    </div>
                                </div>
                            @endif


                            <div class="table-responsive">
                                @if(Session::has('error'))
                                    <div class="alert alert-danger" role="alert">
                                        {{ Session::get('error') }}
                                    </div>
                                @endif
                                <table class="table data-table text-nowrap table-striped-columns">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Number</th>
                                            <th scope="col">Destance</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Time</th>
                                            <th scope="col">Car Name</th>
                                            <th scope="col">Driver Name</th>
                                            <th scope="col">Start Address</th>
                                            <th scope="col">End Address</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($trips as $trip)
                                            <tr>
                                                <th scope="row">{{ $trip->id }}</th>
                                                <td>{{ $trip->number }}</td>
                                                <td>{{ $trip->destance }}</td>
                                                <td>{{ $trip->date }}</td>
                                                <td>{{ $trip->time }}</td>
                                                <td>{{ $trip->car->name }}</td>
                                                <td>{{ $trip->driver->name }}</td>
                                                <td>{{ $trip->start_address }}</td>
                                                <td>{{ $trip->end_address }}</td>
                                                <td>
                                                    <a href="{{ route('admin.trips.edite', $trip->id) }}"
                                                        class="btn btn-sm btn-info btn-wave">
                                                        <i class="ri-pencil-fill align-middle me-2 d-inline-block"></i>
                                                    </a>
                                                    <button data-href="" data-bs-toggle="modal" data-bs-target="#delete{{ $trip->id }}" class="btn btn-sm btn-outline-danger btn-wave">
                                                        <i class="ri-delete-bin-line align-middle me-2 d-inline-block"></i>
                                                    </button>
                                                </td>


                                                <div class="modal fade" id="delete{{ $trip->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Delete User</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                Are you sure you want to delete this user?
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <form action="{{ route('admin.trips.delete', $trip->id) }}" method="POST">
                                                                    @csrf
                                                                    {{ method_field('Delete') }}
                                                                    <input id="id" type="hidden" name="id" class="form-control"
                                                                    value="{{ $trip->id }}">
                                                                    <button type="submit" class="btn btn-primary">Delete</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer d-none border-top-0">

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
