@extends('admin.index')

@section('title', 'Dashboard')

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">

            <!-- Start::page-header -->

            <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb" hidden>
                <div>
                    <p class="fw-semibold fs-18 mb-0">Welcome To Dashboard Admin !</p>
                    <span class="fs-semibold text-muted">Show all details about trips and risks</span>
                </div>
                {{-- <div class="btn-list mt-md-0 mt-2">
                    <button type="button" class="btn btn-primary btn-wave">
                        <i class="ri-filter-3-fill me-2 align-middle d-inline-block"></i>Filters
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-wave">
                        <i class="ri-upload-cloud-line me-2 align-middle d-inline-block"></i>Export
                    </button>
                </div> --}}
            </div>

            <!-- End::page-header -->

            <!-- Start::row-1 -->
            <div class="row">
                <div class="col-xxl-12 col-xl-12">
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="row">
                                <div id="crm-main" hidden></div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header  justify-content-between">
                                            <div class="card-title">
                                               Latest Trips
                                            </div>

                                        </div>
                                        <div class="card-body">
                                            <ul class="list-unstyled crm-top-deals mb-0">
                                                @foreach ($tripsPag as $trip)
                                                    <li>
                                                        <div class="d-flex align-items-top flex-wrap">
                                                            <div class="me-2">
                                                            </div>
                                                            <div class="flex-fill">
                                                                <p class="fw-semibold mb-0">{{ $trip->number }}</p>
                                                                <span
                                                                    class="text-muted fs-12">{{ $trip->driver->name }}</span>
                                                            </div>
                                                            <div class="fw-semibold fs-15">
                                                                {{ $trip->created_at->format('d-m-Y') }}</div>
                                                        </div>
                                                    </li>
                                                @endforeach

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="card custom-card">
                                    <div class="card-header justify-content-between">
                                        <div class="card-title">Risks Chart</div>

                                    </div>
                                    <div class="card-body py-0 ps-0">

                                        <div id="crm-profits-earnedcolumn"></div>

                                        {{-- ==================================================================================================================== --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-8">
                            <div class="row">
                                <div class="col-xxl-6 col-lg-6 col-md-6">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex align-items-top justify-content-between">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-primary">
                                                        <i class="las la-bug side-menu__icon"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-fill ms-3">
                                                    <div
                                                        class="d-flex align-items-center justify-content-between flex-wrap">
                                                        <div>
                                                            <p class="text-muted mb-0">Total Risks</p>
                                                            <h4 class="fw-semibold mt-1">{{ count($risks) }}</h4>
                                                        </div>
                                                        <div id="crm-total-customers"></div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                                        <div>
                                                            <a class="text-primary"
                                                                href="{{ route('admin.risks.index') }}">View All<i
                                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6 col-md-6">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex align-items-top justify-content-between">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-secondary">
                                                        <i class="las la-car-side side-menu__icon"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-fill ms-3">
                                                    <div
                                                        class="d-flex align-items-center justify-content-between flex-wrap">
                                                        <div>
                                                            <p class="text-muted mb-0">Total Cars</p>
                                                            <h4 class="fw-semibold mt-1">{{ count($cars) }}</h4>
                                                        </div>
                                                        <div id="crm-total-revenue"></div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                                        <div>
                                                            <a class="text-secondary"
                                                                href="{{ route('admin.cars.index') }}">View All<i
                                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6 col-md-6">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex align-items-top justify-content-between">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-success">
                                                        <i class="las la-skiing-nordic side-menu__icon"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-fill ms-3">
                                                    <div
                                                        class="d-flex align-items-center justify-content-between flex-wrap">
                                                        <div>
                                                            <p class="text-muted mb-0">Total Drivers</p>
                                                            <h4 class="fw-semibold mt-1">{{ count($drivers) }}</h4>
                                                        </div>
                                                        <div id="crm-conversion-ratio"></div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                                        <div>
                                                            <a class="text-success"
                                                                href="{{ route('admin.drivers.index') }}">View All<i
                                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6 col-md-6">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex align-items-top justify-content-between">
                                                <div>
                                                    <span class="avatar avatar-md avatar-rounded bg-warning">
                                                        <i class="las la-plane-arrival side-menu__icon"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-fill ms-3">
                                                    <div
                                                        class="d-flex align-items-center justify-content-between flex-wrap">
                                                        <div>
                                                            <p class="text-muted mb-0">Total Trips</p>
                                                            <h4 class="fw-semibold mt-1">{{ count($trips) }}</h4>
                                                        </div>
                                                        <div id="crm-total-deals"></div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                                        <div>
                                                            <a class="text-warning"
                                                                href="{{ route('admin.trips.index') }}">View All<i
                                                                    class="ti ti-arrow-narrow-right ms-2 fw-semibold d-inline-block"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header justify-content-between">
                                            <div class="card-title">
                                                Revenue Analytics
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            {{-- <div id="crm-profits-earnedcolumn"></div> --}}

                                            <div id="crm-revenue-analytics-coloumn"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header justify-content-between">
                                    <div class="card-title">
                                       Latest Risks
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table data-table text-nowrap table-hover border table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Risk Name</th>
                                                    <th scope="col">Car Number</th>
                                                    <th scope="col">Driver Name</th>
                                                    <th scope="col">Tripe Number</th>
                                                    <th scope="col">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($risksPag as $risk)
                                                    <tr>
                                                        <td>{{ $risk->risk }}</td>
                                                        <td>{{ $risk->car->name }}</td>
                                                        <td>{{ $risk->driver->name }}</td>
                                                        <td>{{ $risk->trip->number }}</td>
                                                        <td>{{ $risk->created_at }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
      
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- End::row-1 -->

        </div>
    </div>
@endsection

@push('js')
    <script>
        var options = {
            chart: {
                type: 'line'
            },
            series: [{
                name: 'sales',
                data: @json($risk_values)
            }],
            xaxis: {
                categories: @json($riskKeys)
            }
        }

        var chart = new ApexCharts(document.querySelector("#crm-profits-earnedcolumn"), options);

        chart.render();
    </script>

{{-- @dd($cars_values) --}}
    <script>
        /* Revenue Analytics Chart */
        var options = {
            series: [{
                    type: 'line',
                    name: 'Cars',
                    data:[{{implode(', ', $cars_values)}}] ,
                },
                {
                    type: 'line',
                    name: 'Drivers',
                    chart: {
                        dropShadow: {
                            enabled: true,
                            enabledOnSeries: undefined,
                            top: 5,
                            left: 0,
                            blur: 3,
                            color: '#000',
                            opacity: 0.1
                        }
                    },
                    data: [{{implode(', ', $drivers_values)}} ]
                },
                {
                    type: 'area',
                    name: 'Trips',
                    chart: {
                        dropShadow: {
                            enabled: true,
                            enabledOnSeries: undefined,
                            top: 5,
                            left: 0,
                            blur: 3,
                            color: '#000',
                            opacity: 0.1
                        }
                    },
                    data: [{{implode(', ', $trips_values)}}]
                },
            ],
            chart: {
                height: 350,
                animations: {
                    speed: 500
                },
                dropShadow: {
                    enabled: true,
                    enabledOnSeries: undefined,
                    top: 8,
                    left: 0,
                    blur: 3,
                    color: '#000',
                    opacity: 0.1
                },
            },
            colors: ["rgb(132, 90, 223)", "rgba(35, 183, 229, 0.85)", "rgba(119, 119, 142, 0.05)"],
            dataLabels: {
                enabled: true
            },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 3
            },
            stroke: {
                curve: 'smooth',
                width: [2, 2, 0],
                dashArray: [0, 5, 0],
            },
            xaxis: {
                axisTicks: {
                    show: false,
                },
            },
            yaxis: {
                labels: {
                    formatter: function(value) {
                        return "$" + value;
                    }
                },
            },
            tooltip: {
                y: [{
                    formatter: function(e) {
                        return void 0 !== e ? "$" + e.toFixed(0) : e
                    }
                }, {
                    formatter: function(e) {
                        return void 0 !== e ? "$" + e.toFixed(0) : e
                    }
                }, {
                    formatter: function(e) {
                        return void 0 !== e ? e.toFixed(0) : e
                    }
                }]
            },
            legend: {
                show: true,
                customLegendItems: ['Cars', 'Drivers', 'Trips'],
                inverseOrder: true
            },
            title: {
                text: 'Revenue Analytics with sales & profit (USD)',
                align: 'left',
                style: {
                    fontSize: '.8125rem',
                    fontWeight: 'semibold',
                    color: '#8c9097'
                },
            },
            markers: {
                hover: {
                    sizeOffset: 5
                }
            }
        };
        // document.getElementById('crm-revenue-analytics').innerHTML = '';
        var chart = new ApexCharts(document.querySelector("#crm-revenue-analytics-coloumn"), options);
        chart.render();
    </script>
@endpush
