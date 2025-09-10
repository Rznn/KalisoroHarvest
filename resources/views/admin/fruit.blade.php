@section('title', 'Perkebunan Buah - Buahan')
@section('subtitle', 'Admin')
@include('./partials/html')

<head>
    @include("./partials/title-meta")

    @include('./partials/head-css')
</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">

        @include('./partials/menu')

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">

                    @include("./partials/page-title")

                    <div class="mb-3">
                        <a href="/admin/buah-buahan/tambah" class="btn btn-primary">Tambah Tanaman Buah</a>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-4">Tabel Perkebunan Buah - Buahan</h4>
                                    <div class="table-responsive">
                                        <table class="table table-centered mb-0 table-nowrap" id="btn-editable">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Kategori</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Strawberry</td>
                                                    <td>Buah - Buahan</td>
                                                    <td>
                                                        <a href="#" class="btn btn-success btn-sm me-1 tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"> <i class="ri-pencil-fill"></i> </a>
                                                        <a href="#" class="btn btn-danger btn-sm tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"> <i class="ri-close-fill"></i> </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Kopi</td>
                                                    <td>Buah - Buahan</td>
                                                    <td>
                                                        <a href="#" class="btn btn-success btn-sm me-1 tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"> <i class="ri-pencil-fill"></i> </a>
                                                        <a href="#" class="btn btn-danger btn-sm tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"> <i class="ri-close-fill"></i> </a>
                                                    </td>
                                                </tr>
                                                @foreach ($fruits as $f)
                                                <tr>
                                                    <td>{{ $loop->iteration + 2 }}</td>
                                                    <td>{{ $f->name }}</td>
                                                    <td>{{ $f->categories->name }}</td>
                                                    <td>
                                                        <a href="{{ route('fruitedit', $f->id) }}" class="btn btn-success btn-sm me-1 tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"> <i class="ri-pencil-fill"></i> </a>
                                                        <a href="{{ route('fruitdelete', $f->id) }}" class="btn btn-danger btn-sm tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"> <i class="ri-close-fill"></i> </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- end .table-responsive-->
                                </div>
                                <!-- end card-body -->
                            </div>
                            <!-- end card -->
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end row -->

                </div> <!-- container -->

            </div> <!-- content -->

            @include('./partials/footer')

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    @include('./partials/right-sidebar')

    @include('./partials/footer-scripts')

   <!-- Table Editable plugin-->
   <script src="{{asset('assets/vendor/jquery-tabledit/jquery.tabledit.min.js')}}"></script>

   <!-- Table editable init-->
   <script src="{{asset('assets/js/pages/tabledit.init.js')}}"></script>

    <!-- App js -->
    <script src="{{asset('assets/js/app.min.js')}}"></script>

</body>

</html>
