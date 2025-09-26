
@extends('admin.index')

@section('title', 'Risks')


@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                List Of risks
                            </div>
                            <div class="prism-toggle">
                                <a class="btn btn-sm btn-primary" href="{{ route('admin.risks.create') }}">Add New risk</a>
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
                                <table class="table data-table text-nowrap table-srisked-columns">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Images</th>
                                            <th scope="col">Risk</th>
                                            <th scope="col">Car Name</th>
                                            <th scope="col">Driver Name</th>
                                            <th scope="col">Trip Number</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($risks as $risk)
                                        <?php $i = 1; ?>
                                            <tr>
                                                <th scope="row">{{ $risk->id }}</th>
                                                <td>
                                                    <button data-href="" data-bs-toggle="modal" data-bs-target="#show{{ $risk->id }}" class="btn btn-sm btn-success btn-wave">
                                                        Images
                                                    </button>    
                                                </td>
                                                <td>{{ $risk->risk }}</td>
                                                <td>{{ $risk->car->name }}</td>
                                                <td>{{ $risk->driver->name }}</td>
                                                <td>{{ $risk->trip->number }}</td>
                                                <td>
                                                    <a href="{{ route('admin.risks.edite', $risk->id) }}"
                                                        class="btn btn-sm btn-info btn-wave">
                                                        <i class="ri-pencil-fill align-middle me-2 d-inline-block"></i>
                                                    </a>
                   
                                                    <button data-href="" data-bs-toggle="modal" data-bs-target="#delete{{ $risk->id }}" class="btn btn-sm btn-outline-danger btn-wave">
                                                        <i class="ri-delete-bin-line align-middle me-2 d-inline-block"></i>
                                                    </button>

                                                </td>
                                                {{-- @include('admin.risks.modals.images') --}}
                                            </tr>
                                            @include('admin.risks.modals.images')

                                            @include('admin.risks.modals.delete')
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
