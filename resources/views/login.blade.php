@include('./partials/html')

<head>
    @include("./partials/title-meta")

    @include('./partials/head-css')
</head>

<body class="position-relative">
    <div class="account-pages pt-2 pt-sm-5 pb-2 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-lg-10">
                    <div class="card overflow-hidden">
                        <div class="row g-0">
                            <div class="col-lg-6 d-none d-lg-block p-4">
                                <img src="{{ asset('assets/images/auth-img4.png') }}" alt="" class="img-fluid rounded h-100">
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex flex-column">
                                    <div class="auth-brand pt-5 ps-3">
                                        <a href="/" class="logo-dark">
                                            <img src="{{ asset('img/logo2-new.png') }}" alt="dark logo" height="45">
                                        </a>
                                    </div>
                                    <div class="p-4 my-auto">
                                        <h4 class="fs-18 mb-3">Selamat Datang</h4>
                                        <p class="text-muted mb-3">Masukkan email dan password untuk mengakses halaman admin portal kalisoro harvest.
                                        </p>

                                        <!-- form -->
                                        <form action="{{ route('login') }}" method="POST">
                                        @csrf
                                            <div class="mb-2">
                                                <label for="emailaddress" class="form-label">Email</label>
                                                <input class="form-control" type="email" id="emailaddress" required="" name="email"
                                                    placeholder="Enter your email">
                                            </div>
                                            <div class="mb-3">
                                                <label for="password" class="form-label">Password</label>
                                                <input class="form-control" type="password" required="" id="password" name="password"
                                                    placeholder="Enter your password">
                                            </div>
                                            <div class="mb-4">
                                                <div class="row">
                                                    <div class="col-12 text-center">
                                                        <p class="form-label">Pastikan anda memiliki akses login sebagai administrator</a>
                                                        </p>
                                                    </div> <!-- end col -->
                                                </div>
                                            </div>
                                            <div class="mb-0 text-start">
                                                <button class="btn btn-soft-primary w-100" type="submit">
                                                    <span class="fw-bold">Log In</span> </button>
                                            </div>
                                        </form>
                                        <!-- end form-->
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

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
