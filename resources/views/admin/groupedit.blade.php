@section('title', 'Edit Kelompok Tani')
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
                                    <h4 class="header-title">Form Edit Kelompok Tani</h4>
                                    <p class="text-muted mb-0">
                                        Inputkan setiap kolom dengan format dan isi yang sesuai untuk mengedit data kelompok tani pada database.
                                    </p>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('groupedit', $groups->id) }}" method="POST">
                                    @csrf
                                    @method('put')
                                        <div class="row g-2">
                                            <div class="mb-3 col-md-6">
                                                <label for="name" class="form-label">Nama Kelompok Tani</label>
                                                <input type="text" class="form-control" id="name" name="name"
                                                    placeholder="Masukkan nama kelompok tani" value="{{ $groups->name }}">
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label for="leader" class="form-label">Nama Ketua</label>
                                                <input type="text" class="form-control" id="leader" name="leader"
                                                    placeholder="Masukkan nama ketua kelompok tani" value="{{ $groups->leader }}">
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="mb-3 col-md-6">
                                                <label for="phone" class="form-label">Nomor Telepon</label>
                                                <input type="text" class="form-control" id="phone" name="phone"
                                                    placeholder="Masukkan nomor telepon  |  Format : 62XXXXXXXXXX" value="{{ $groups->phone }}">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="address" class="form-label">Lokasi</label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                placeholder="Masukkan alamat kelompok tani" value="{{ $groups->address }}">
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
    @if ($errors->any())
     <script>
         var errorMessage = @json($errors->all());
         alert(errorMessage.join('\n'));
     </script>
    @endif

</body>

</html>
