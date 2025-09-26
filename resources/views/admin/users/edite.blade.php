@extends('admin.index')

@section('title', 'Edit User')


@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                Edite User : {{$user->name}}
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.users.update', $user->id) }}" class="row gx-3"
                                enctype="multipart/form-data" method="POST">
                                @csrf
                                <div class="row gy-3">
                                    <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Name:
                                            @error('name')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') ? old('name'):$user->name }}">
                                    </div>
                                    <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Email:
                                            @error('email')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email') ? old('email'):$user->email }}">
                                    </div>
                                    @if($user->id !== 1 && $user->id !== auth()->user()->id)
                                        <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12">
                                            <p class="mb-2 text-muted">Type:
                                                @error('type')
                                                    <span class="text-danger"
                                                        style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                                @enderror
                                            </p>
                                                <select class="js-example-basic-single form-control" name="type">
                                                    <option value="{{ $user->type }}" {{ old('type') == 'user' ? 'selected':'' }}> {{ $user->type }} </option>
                                                    @if ($user->type == 'admin')
                                                        <option value="user" {{ old('type') == 'user' ? 'selected':'' }}>User</option>
                                                    @else
                                                        <option value="admin" {{ old('type') == 'female' ? 'selected':'' }}>Admin</option>
                                                    @endif

                                                </select>
                                        </div>
                                    @endif

                                    <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12">
                                        <p class="mb-2 text-muted">Password:
                                            @error('password')
                                                <span class="text-danger"
                                                    style="display: inline-block;margin-right:30px;">{{ $message }}</span>
                                            @enderror
                                        </p>
                                        <input type="text" class="form-control" id="password" name="password"
                                            placeholder='******'>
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
