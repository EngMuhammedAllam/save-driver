
@extends('admin.index')

@section('title', 'Users')


@section('content')

<div class="main-content app-content">
    <div class="container-fluid">
<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header justify-content-between">
                <div class="card-title">
                    List Of Users
                </div>

                <div class="prism-toggle">
                    <a class="btn btn-sm btn-primary" href="{{ route('admin.users.create') }}">Add New User</a>
                </div>
            </div>
            <div class="card-body">
                @if(Session::has('success'))
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <svg class="flex-shrink-0 me-2 svg-success" xmlns="http://www.w3.org/2000/svg" height="1.5rem" viewBox="0 0 24 24" width="1.5rem" fill="#000000"><path d="M0 0h24v24H0V0zm0 0h24v24H0V0z" fill="none"></path><path d="M16.59 7.58L10 14.17l-3.59-3.58L5 12l5 5 8-8zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path></svg>
                        <div>
                            {{ Session::get('success') }}
                        </div>
                </div>
                @endif

                    <div class="header-search tab-none">
                        <div class="search-icon">
                            <i class="las la-search"></i>
                        </div>
                        <input class="search-field ot_input" id="search_field" type="text"
                               placeholder="<?php echo e(___('common.search_page')); ?>" onkeyup="searchMenu()">
                        <div id="autoCompleteData" class="d-none">
                            <ul class="search_suggestion">

                            </ul>
                        </div>
                    </div>

                <div class="table-responsive">
                    <table class="table data-table text-nowrap table-striped-columns">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Type</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($users as  $user)
                                <tr>
                                    <th scope="row">{{ $user->id }}</th>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->type == 'admin' && $user->id != 1)
                                            <a class="btn btn-sm btn-success btn-wave">
                                                Admin
                                            </a>

                                        @elseif($user->id == 1)
                                            <a class="btn btn-sm btn-danger btn-wave">
                                               Super Admin
                                            </a>

                                        @elseif($user->type == 'user')
                                            <a class="btn btn-sm btn-info btn-wave">
                                                User
                                            </a>
                                        @endif
                                    <td>
                                        @if($user->id != 1 || $user->id == auth()->user()->id)
                                            <a href="{{ route('admin.users.edite', $user->id)}}" class="btn btn-sm btn-outline-info btn-wave">
                                                <i class="ri-pencil-fill align-middle me-2 d-inline-block"></i>
                                            </a>
                                        @endif
                                        @if($user->id != auth()->user()->id && $user->id != 1)
                                            <button data-href="" data-bs-toggle="modal" data-bs-target="#delete{{ $user->id }}" class="btn btn-sm btn-outline-danger btn-wave">
                                                <i class="ri-delete-bin-line align-middle me-2 d-inline-block"></i>
                                            </button>

                                        @endif
                                    </td>

                                    <div class="modal fade" id="delete{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST">
                                                        @csrf
                                                        {{ method_field('Delete') }}
                                                        <input id="id" type="hidden" name="id" class="form-control"
                                                        value="{{ $user->id }}">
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
