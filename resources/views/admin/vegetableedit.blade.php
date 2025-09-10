@section('title', 'Edit Sayuran')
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

                    <!-- Form row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="header-title">Form Edit Tanaman Sayuran</h4>
                                    <p class="text-muted mb-0">
                                        Inputkan setiap kolom dengan format dan isi yang sesuai untuk mengedit tanaman sayuran pada database.
                                    </p>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('vegetableedit', $vegetables->id) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('put')
                                        <div class="row g-2">
                                            <div class="mb-3 col-md-6">
                                                <label for="name" class="form-label">Nama Tanaman</label>
                                                <input type="text" class="form-control" id="name" name="name" value="{{ $vegetables->name }}"
                                                    placeholder="Masukkan nama tanaman">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="description_first" class="form-label">Deskripsi Utama</label>
                                            <textarea type="text" class="form-control" id="description_first" name="description_first"
                                                placeholder="Masukkan deskripsi utama">{{ $vegetables->description_first }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="description_second" class="form-label">Deskripsi Pendukung</label>
                                            <textarea type="text" class="form-control" id="description_second" name="description_second"
                                                placeholder="Masukkan deskripsi pendukung">{{ $vegetables->description_second }}</textarea>
                                        </div>

                                        <div class="row g-2">
                                            <div class="mb-3 col-md-6">
                                                <label for="image_first" class="form-label">Gambar Pertama</label>
                                                <input type="file" id="image_first" name="image_first" class="form-control">
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label for="image_second" class="form-label">Gambar Kedua</label>
                                                <input type="file" id="image_second" name="image_second" class="form-control">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </form>

                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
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

    <!-- App js -->
    <script src="{{asset('assets/js/app.min.js')}}"></script>

</body>

</html>
