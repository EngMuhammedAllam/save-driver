@extends('admin.index')

@section('title', 'Create User')


@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Add New User
                            </div>
                        </div>
                        @if (Session::has('error'))
                        <div class="col-xl-12 p-2">
                            <div class="card custom-card">
                            {{-- <div class="alert alert-danger d-flex align-items-center" role="alert"> --}}
                                <div class="col-xl-12 alert alert-danger rounded-pill alert-dismissible fade show">
                                      {{ Session::get('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="bi bi-x"></i></button>
                                </div>
                            {{-- </div> --}}
                            </div>
                        </div>
                        @endif

                        <div class="card-body">
                            <form action="{{ route('admin.users.store') }}" class="row gx-3" enctype="multipart/form-data"
                                method="POST">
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
                                            value="{{ old('name') ? old('name') : '' }}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Email:
                                            @error('email')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email') ? old('email') : '' }}">
                                    </div>
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Type:
                                            @error('type')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <select class="js-example-basic-single form-control" name="type">
                                            <option disabled selected>Select Type</option>
                                            <option value="admin" {{ old('type') == 'admin' ? 'selected' : '' }}>Admin
                                            </option>
                                            <option value="user" {{ old('type') == 'user' ? 'selected' : '' }}>User</option>
                                        </select>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Password:
                                            @error('password')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="password" name="password"
                                            value="{{ old('password') ? old('password') : '' }}">
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Confirm Password:
                                            @error('confirm_password')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="confirm_password"
                                            name="confirm_password"
                                            value="{{ old('confirm_password') ? old('confirm_password') : '' }}">
                                    </div>
                                    <div class="col-12">
                                        <input type="submit" class="btn btn-primary" value="Submit">
                                    </div>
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
