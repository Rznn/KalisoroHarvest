@section('title', 'Kelompok Tani')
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
                        <a href="/admin/kelompok-tani/tambah" class="btn btn-primary">Tambah Kelompok Tani</a>
                    </div>

                    <div class="row">
                        @foreach ($groups as $g)
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="d-flex">
                                            <div class="info">
                                                <h5 class="fs-18 my-1">{{ $g->name }}</h5>
                                                <p class="text-muted fs-13 mb-0">Ketua : {{ $g->leader }}</p>
                                                <p class="text-muted fs-13 mb-0">Alamat : {{ $g->address }}</p>
                                                <p class="text-muted fs-13 mb-0">No. Telp : {{ $g->phone }}</p>
                                            </div>
                                        </div>
                                        <div class="">
                                            <a href="{{ route('groupedit', $g->id) }}" class="btn btn-success btn-sm me-1 tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit"> <i class="ri-pencil-fill"></i> </a>
                                            <a href="{{ route('groupdelete', $g->id) }}" class="btn btn-danger btn-sm tooltips" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"> <i class="ri-close-fill"></i> </a>
                                        </div>
                                    </div>

                                    <hr>
                                    <ul class="social-list list-inline mt-3 mb-0">
                                        <li class="list-inline-item">
                                            <a class="social-list-item bg-dark-subtle text-secondary fs-16 border-0" title="" data-bs-toggle="tooltip" data-bs-placement="top" class="tooltips" href="https://wa.me/{{ $g->phone }}" data-bs-title="Message" target="blank"><i class="ri-whatsapp-line"></i></a>
                                        </li>
                                    </ul>
                                </div>
                                <!-- card-body -->
                            </div>
                            <!-- card -->
                        </div> <!-- end col -->
                        @endforeach

                    </div> <!-- End row -->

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

    <!-- App js -->
    <script src="{{asset('assets/js/app.min.js')}}"></script>

</body>

</html>
