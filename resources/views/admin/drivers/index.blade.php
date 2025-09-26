
@extends('admin.index')

@section('title', 'Drivers')

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                List Of Drivers
                            </div>
                            <div class="prism-toggle">
                                <a class="btn btn-sm btn-primary" href="{{ route('admin.drivers.create') }}">Add New Driver</a>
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
                                <table class="table data-table text-nowrap table-striped-columns">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">name</th>
                                            <th scope="col">gender</th>
                                            <th scope="col">birth_date</th>
                                            <th scope="col">national_id</th>
                                            <th scope="col">passport</th>
                                            <th scope="col">address</th>
                                            <th scope="col">phone</th>
                                            <th scope="col">email</th>
                                            <th scope="col">license</th>
                                            <th scope="col">nationality</th>
                                            <th scope="col">family_phone</th>
                                            <th scope="col">family_address</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Lencese Image</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($drivers as $driver)
                                            <tr>
                                                <th scope="row">{{ $driver->id }}</th>
                                                <td>{{ $driver->name }}</td>
                                                <td>{{ $driver->gender }}</td>
                                                <td>{{ $driver->birth_date }}</td>
                                                <td>{{ $driver->national_id }}</td>
                                                <td>{{ $driver->passport }}</td>
                                                <td>{{ $driver->address }}</td>
                                                <td>{{ $driver->phone }}</td>
                                                <td>{{ $driver->email }}</td>
                                                <td>{{ $driver->license }}</td>
                                                <td>{{ $driver->nationality }}</td>
                                                <td>{{ $driver->family_phone }}</td>
                                                <td>{{ $driver->family_address }}</td>
                                                <td>
                                                    <img width="100px" height="100px" src="{{ asset('images/drivers/' . $driver->image) }}">
                                                </td>
                                                <td>
                                                    <img width="100px" height="100px" src="{{ asset('images/drivers/' . $driver->lencese_image) }}">
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.drivers.edite', $driver->id) }}"
                                                        class="btn btn-sm btn-info btn-wave">
                                                        <i class="ri-pencil-fill align-middle me-2 d-inline-block"></i>
                                                    </a>
                                                   <a href="{{ route('admin.drivers.delete', $driver->id) }}"
                                                        class="btn btn-sm btn-danger btn-wave">
                                                        <i class="ri-delete-bin-line align-middle me-2 d-inline-block"></i>
                                                    </a>

{{--                                                    <a class="dropdown-item" href="javascript:void(0);"--}}
{{--                                                       onclick="delete_row('classes/delete', {{ $driver->id }})">--}}
{{--                                                        <span class="icon mr-8"><i class="fa-solid fa-trash-can"></i></span>--}}
{{--                                                        <span>Delete</span>--}}
{{--                                                    </a>--}}
                                                </td>

                                                <div class="modal fade" id="delete{{ $driver->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                                <form action="{{ route('admin.drivers.delete', $driver->id) }}" method="POST">
                                                                    @csrf
                                                                    {{ method_field('Delete') }}
                                                                    <input id="id" type="hidden" name="id" class="form-control"
                                                                    value="{{ $driver->id }}">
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
