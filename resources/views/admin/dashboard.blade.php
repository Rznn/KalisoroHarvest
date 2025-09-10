@section('title', 'Dashboard')
@section('subtitle', 'Admin')
@include('/partials/html')

    <head>
        @include("/partials/title-meta")

        <!-- Daterangepicker css -->
        <link rel="stylesheet" href="{{asset('assets/vendor/daterangepicker/daterangepicker.css')}}">

        <!-- Vector Map css -->
        <link rel="stylesheet" href="{{asset('assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css')}}">

        @include('/partials/head-css')
    </head>

    <body>
        <!-- Begin page -->
        <div class="wrapper">

            @include('/partials/menu')

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">

                        @include("/partials/page-title")

                        <div class="row">
                            <div class="col-xxl-4 col-sm-6">
                                <div class="card widget-flat text-bg-pink">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <i class="ri-plant-line widget-icon"></i>
                                        </div>
                                        <h6 class="text-uppercase mt-0" title="Customers">Total Buah - Buahan</h6>
                                        <h2 class="my-2">{{ $fruits }}</h2>
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-xxl-4 col-sm-6">
                                <div class="card widget-flat text-bg-purple">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <i class="ri-seedling-line widget-icon"></i>
                                        </div>
                                        <h6 class="text-uppercase mt-0" title="Customers">Total Sayuran</h6>
                                        <h2 class="my-2">{{ $vegetables }}</h2>
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-xxl-4 col-sm-6">
                                <div class="card widget-flat text-bg-info">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <i class="ri-group-line widget-icon"></i>
                                        </div>
                                        <h6 class="text-uppercase mt-0" title="Customers">Total Kelompok Tani</h6>
                                        <h2 class="my-2">{{ $groups }}</h2>
                                    </div>
                                </div>
                            </div> <!-- end col-->
                        </div>

                        <div class="row">
                            <div class="col-xl-8">
                                <!-- Kelompok Tani-->
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="p-3">
                                            <div class="card-widgets">
                                                <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                                                <a data-bs-toggle="collapse" href="#yearly-sales-collapse" role="button" aria-expanded="false" aria-controls="yearly-sales-collapse"><i class="ri-subtract-line"></i></a>
                                                <a href="#" data-bs-toggle="remove"><i class="ri-close-line"></i></a>
                                            </div>
                                            <h5 class="header-title mb-0">Kelompok Tani</h5>
                                        </div>

                                        <div id="yearly-sales-collapse" class="collapse show">

                                            <div class="table-responsive">
                                                <table class="table table-nowrap table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama</th>
                                                            <th>Ketua</th>
                                                            <th>Alamat</th>
                                                            <th>No. Telp</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($groupsall as $g)
                                                        <tr>
                                                            <td>{{ $loop->iteration}}</td>
                                                            <td>{{ $g->name }}</td>
                                                            <td>{{ $g->leader }}</td>
                                                            <td>{{ $g->address }}</td>
                                                            <td>{{ $g->phone }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- end card-->
                            </div> <!-- end col-->

                            <div class="col-xl-4">
                                <!-- Todo-->
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="p-3">
                                            <div class="card-widgets">
                                                <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                                                <a data-bs-toggle="collapse" href="#yearly-sales-collapse" role="button" aria-expanded="false" aria-controls="yearly-sales-collapse"><i class="ri-subtract-line"></i></a>
                                                <a href="#" data-bs-toggle="remove"><i class="ri-close-line"></i></a>
                                            </div>
                                            <h5 class="header-title mb-0">Tanaman Pertanian</h5>
                                        </div>

                                        <div id="yearly-sales-collapse" class="collapse show">

                                            <div class="table-responsive">
                                                <table class="table table-nowrap table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama</th>
                                                            <th>Kategori</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Strawberry</td>
                                                            <td>Buah - Buahan</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Kopi</td>
                                                            <td>Buah - Buahan</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Bawang Putih</td>
                                                            <td>Sayuran</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>Bawang Merah</td>
                                                            <td>Sayuran</td>
                                                        </tr>
                                                        <tr>
                                                            <td>5</td>
                                                            <td>Daun Bawang</td>
                                                            <td>Sayuran</td>
                                                        </tr>
                                                        @foreach ($plants as $p)
                                                        <tr>
                                                            <td>{{ $loop->iteration + 5 }}</td>
                                                            <td>{{ $p->name }}</td>
                                                            <td>{{ $p->categories->name }}</td>
                                                        </tr>
                                                        @endforeach
                                                        <tr>
                                                            <td></td>
                                                            <td class="text-end pe-3"><i class="ri-arrow-down-line"></i></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- end card-->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row -->

                    </div>
                    <!-- container -->

                </div>
                <!-- content -->

                @include('/partials/footer')

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->

        </div>
        <!-- END wrapper -->

        @include('/partials/right-sidebar')

        @include('/partials/footer-scripts')

        <!-- Daterangepicker js -->
        <script src="{{asset('assets/vendor/daterangepicker/moment.min.js')}}"></script>
        <script src="{{asset('assets/vendor/daterangepicker/daterangepicker.js')}}"></script>

        <!-- Apex Charts js -->
        <script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>

        <!-- Vector Map js -->
        <script src="{{asset('assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js')}}"></script>
        <script src="{{asset('assets/vendor/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js')}}"></script>

        <!-- Dashboard App js -->
        <script src="{{asset('assets/js/pages/dashboard.js')}}"></script>


        <!-- App js -->
        <script src="{{asset('assets/js/app.min.js')}}"></script>

    </body>
</html>
