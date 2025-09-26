@extends('admin.index')

@section('title', 'Cars')

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                List Of Cars
                            </div>
                            <div class="prism-toggle">
                                <a class="btn btn-sm btn-primary" href="{{ route('admin.cars.create') }}">Add New Car</a>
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
                                            <th scope="col">Name</th>
                                            <th scope="col">Type</th>
                                            <th scope="col">Color</th>
                                            <th scope="col">Plate Number</th>
                                            <th scope="col">Model</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Lencese Image</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($cars as $car)
                                            <tr>
                                                <th scope="row">{{ $car->id }}</th>
                                                <td>{{ $car->name }}</td>
                                                <td>{{ $car->type }}</td>
                                                <td>{{ $car->color }}</td>
                                                <td>{{ $car->plate_number }}</td>
                                                <td>{{ $car->model }}</td>
                                                <td>{{ $car->status }}</td>
                                                <td>
                                                    <img width="100px" height="100px" src="{{ asset('images/cars/' . $car->image) }}">
                                                </td>
                                                <td>
                                                    <img width="100px" height="100px" src="{{ asset('images/cars/' . $car->lencese_image) }}">
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.cars.edite', $car->id) }}"
                                                        class="btn btn-sm btn-info btn-wave">
                                                        <i class="ri-pencil-fill align-middle me-2 d-inline-block"></i>
                                                    </a>
                                                    <button data-href="" data-bs-toggle="modal" data-bs-target="#delete{{ $car->id }}" class="btn btn-sm btn-outline-danger btn-wave">
                                                        <i class="ri-delete-bin-line align-middle me-2 d-inline-block"></i>
                                                    </button>
                                                </td>
                                                
                                                <div class="modal fade" id="delete{{ $car->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                                <form action="{{ route('admin.cars.delete', $car->id) }}" method="POST">
                                                                    @csrf
                                                                    {{ method_field('Delete') }}
                                                                    <input id="id" type="hidden" name="id" class="form-control"
                                                                    value="{{ $car->id }}">
                                                                    <button type="submit" id="delete" class="btn btn-primary">Delete</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{-- {{ $cars->links() }} --}}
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


@section('js')
{{-- <script>
    $(document).ready(function() {
        $('#delete').click(function() {
        $(this).prop('disabled', true);
        });
    });
</script> --}}


  @endsection