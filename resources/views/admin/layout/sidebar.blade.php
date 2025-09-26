        <!-- Start::app-sidebar -->
        <aside class="app-sidebar sticky" id="sidebar">

            <!-- Start::main-sidebar-header -->
            <div class="main-sidebar-header">
                <a href="" class="header-logo">
                    <img src=" {{ asset('admin/assets/images/brand-logos/desktop-logo.png')}}" alt="logo" class="desktop-logo">
                    <img src=" {{ asset('admin/assets/images/brand-logos/toggle-logo.png')}}" alt="logo" class="toggle-logo">
                    <img src=" {{ asset('admin/assets/images/brand-logos/logo-06.png')}}" alt="logo" class="desktop-dark">
                    <img src=" {{ asset('admin/assets/images/brand-logos/toggle-dark.png')}}" alt="logo" class="toggle-dark">
                </a>
            </div>
            <!-- End::main-sidebar-header -->

            <!-- Start::main-sidebar -->
            <div class="main-sidebar" id="sidebar-scroll">

                <!-- Start::nav -->
                <nav class="main-menu-container nav nav-pills flex-column sub-open">
                    <div class="slide-left" id="slide-left">
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg> --}}
                    </div>
                    <ul class="main-menu">
                        <!-- Start::slide__category -->
                        <li class="slide__category"><span class="category-name">Main</span></li>
                        <!-- End::slide__category -->

                        <!-- Start::slide -->
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                <i class="bx bx-home side-menu__icon"></i>
                                <span class="side-menu__label">Dashboard<span class="badge bg-warning-transparent ms-2">1</span></span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1">
                                <li class="slide side-menu__label1">
                                    <a href="javascript:void(0)">Dashboards</a>
                                </li>
                                <li class="slide">
                                    <a href="{{ route('admin.dashboard') }}" class="side-menu__item">CRM</a>
                                </li>
                            </ul>
                        </li>
                        <!-- End::slide -->

                        <!-- Start::slide__category -->
                        <li class="slide__category"><span class="category-name">Pages</span></li>
                        <!-- End::slide__category -->

                        <!-- Start::slide -->
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                <i class="las la-users side-menu__icon"></i>                                
                                <span class="side-menu__label">Users</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1">
                                <li class="slide side-menu__label1">
                                    <a href="javascript:void(0)">Pages</a>
                                </li>
                                <li class="slide">
                                    <a href="{{route('admin.users.index')}}" class="side-menu__item">List Of Users</a>
                                </li>
                                <li class="slide has-sub">
                                    <a href="{{route('admin.users.create')}}" class="side-menu__item">Add User</a>
                                </li>
                            </ul>
                        </li>
                        <!-- End::slide -->

                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                <i class="las la-car-side side-menu__icon"></i>
                                {{-- <i class="bx bx-file-blank side-menu__icon"></i> --}}
                                <span class="side-menu__label">Cars</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1">
                                <li class="slide side-menu__label1">
                                    <a href="javascript:void(0)">Pages</a>
                                </li>
                                <li class="slide">
                                    <a href="{{route('admin.cars.index')}}" class="side-menu__item">List Of Cars</a>
                                </li>
                                <li class="slide has-sub">
                                    <a href="{{route('admin.cars.create')}}" class="side-menu__item">Add Car</a>
                                </li>
                            </ul>
                        </li>

                        <!-- Start::slide -->
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                <i class="las la-skiing-nordic side-menu__icon"></i>
                                {{-- <i class="bx bx-file-blank side-menu__icon"></i> --}}
                                <span class="side-menu__label">Drivers</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1">
                                <li class="slide side-menu__label1">
                                    <a href="javascript:void(0)">Pages</a>
                                </li>
                                <li class="slide">
                                    <a href="{{route('admin.drivers.index')}}" class="side-menu__item">List Of Drivers</a>
                                </li>
                                <li class="slide has-sub">
                                    <a href="{{route('admin.drivers.create')}}" class="side-menu__item">Add Driver</a>
                                </li>
                            </ul>
                        </li>


                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                <i class="las la-plane-arrival side-menu__icon"></i>
                                <span class="side-menu__label">Trips</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1">
                                <li class="slide side-menu__label1">
                                    <a href="javascript:void(0)">Pages</a>
                                </li>
                                <li class="slide">
                                    <a href="{{route('admin.trips.index')}}" class="side-menu__item">List Of Trips</a>
                                </li>
                                <li class="slide has-sub">
                                    <a href="{{route('admin.trips.create')}}" class="side-menu__item">Add Trip</a>
                                </li>
                            </ul>
                        </li>


                        <!-- End::slide -->

                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                <i class="las la-bug side-menu__icon"></i>
                                {{-- <i class="bx bx-file-blank side-menu__icon"></i> --}}
                                <span class="side-menu__label">Risks</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>
                            <ul class="slide-menu child1">
                                <li class="slide side-menu__label1">
                                    <a href="javascript:void(0)">Pages</a>
                                </li>
                                <li class="slide">
                                    <a href="{{route('admin.risks.index')}}" class="side-menu__item">List Of Risks</a>
                                </li>
                                <li class="slide has-sub">
                                    <a href="{{route('admin.risks.create')}}" class="side-menu__item">Add Risk</a>
                                </li>
                            </ul>
                        </li>


                        <!-- End::slide -->
                    </ul>
                    <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
                </nav>
                <!-- End::nav -->

            </div>
            <!-- End::main-sidebar -->

        </aside>
        <!-- End::app-sidebar -->
