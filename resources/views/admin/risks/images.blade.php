@extends('admin.index')

@section('title', 'Images Of Risk')


@section('content')


    <div class="main-content app-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card p-3">
                        <div class="card-header justify-content-between">
                            <div class="card-title">
                                List Of Images OF Risk
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($images as $image)
                                <div class="col-xl-3">
                                    <div class="card custom-card">
                                        <img width="400" height="350" src="{{ asset('images/cars/' . $image->image) }}" class="card-img-top" alt="...">
                                        <div class="card-body">
                                                <button data-href="" data-bs-toggle="modal" data-bs-target="#delete{{ $image->id }}" class="btn btn-sm btn-danger btn-wave">
                                                    Delete
                                                </button>
                                        </div>
                                    </div>
                                </div>

                                @include('admin.risks.modals.images')
                                @endforeach 
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
