<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="keywords" content="html5, garden, landscape, corporate, responsive, clean" />
        <meta name="description" content="Foundstrap Studio Zengarden Template" />
        <meta name="author" content="foundstrap.com" />

        <title>Kalisoro Harvest - Wilayah</title>

        <!-- retina bookmark icon -->
        <link rel="apple-touch-icon" href="{{asset('apple-touch-icon.png')}}" />

        <!-- css -->
        <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}" />
        <link rel="stylesheet" href="{{asset('css/foundstrap.css')}}" />
        <link rel="stylesheet" href="{{asset('css/font-awesome.min.css')}}" />
        <link rel="stylesheet" href="{{asset('css/iconcrafts.css')}}" />

        <!-- css plugin -->
        <link rel="stylesheet" href="{{asset('css/flexslider.css')}}" />
        <link rel="stylesheet" href="{{asset('css/animate.min.css')}}" />
        <link rel="stylesheet" href="{{asset('css/owl-carousel.css')}}" />
        <link rel="stylesheet" href="{{asset('css/smartmenu.min.css')}}" />

        <!-- theme stylesheet -->
        <link rel="stylesheet" href="{{asset('css/style.css')}}" />
        <link rel="stylesheet" href="{{asset('css/responsive.css')}}" />

        <!-- favicon -->
       <link rel="shortcut icon" href="{{asset('assets/images/logo-sm1.png')}}" />
    </head>

    <body>
        <header id="header">
            <!-- header-top -->
            <div class="header-top">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <ul class="header-info pull-right">
                                <li>
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=kalisoroharvest@gmail.com" target="blank"><i class="fa fa-envelope" aria-hidden="true"></i> kalisoroharvest@gmail.com</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header-top end here -->

            <div class="header-main">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="header-logo">
                                <a href="/">
                                    <img src="{{asset('img/logo1-new.png')}}" alt="logo" />
                                    <img class="logo-responsive" src="{{asset('img/logo1-new.png')}}" alt="logo" />
                                    <img class="logo-sticky" src="{{asset('img/logo2-new.png')}}" alt="logo" />
                                </a>
                            </div>
                            <nav class="menu-container">
                                <ul id="menu" class="sm me-menu">
                                    <li>
                                        <a href="/">Beranda</a>
                                    </li>
                                    <li>
                                        <a href="/kategori">Kategori</a>
                                        <ul>
                                            <li><a href="/buah-buahan">Buah - Buahan</a></li>
                                            <li><a href="/sayuran">Tanaman Sayuran</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#">Galeri</a>
                                        <ul>
                                            <li><a href="/buah-buahan/strawberry">Strawberry</a></li>
                                            <li><a href="/buah-buahan/kopi">Kopi</a></li>
                                            <li><a href="/sayuran/bawang-putih">Bawang Putih</a></li>
                                            <li><a href="/sayuran/bawang-merah">Bawang Merah</a></li>
                                            <li><a href="/sayuran/daun-bawang">Daun Bawang</a></li>
                                            <li><a href="/sayuran/sawi-hijau">Sawi Hijau</a></li>
                                            <li><a href="/sayuran/kol">Kol</a></li>
                                            <li><a href="/sayuran/wortel">Wortel</a></li>
                                            <li><a href="/sayuran/buncis">Buncis</a></li>
                                            <li><a href="/sayuran/kacang-koro">Kacang Koro Sayur</a></li>
                                            @foreach ($fruits as $f)
                                                <li><a href="/buah-buahan/{{ $f->id }}">{{ $f->name }}</a></li>
                                            @endforeach
                                            @foreach ($vegetables as $v)
                                                <li><a href="/sayuran/{{ $v->id }}">{{ $v->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li class="active">
                                        <a href="/wilayah">Wilayah</a>
                                    </li>
                                    <li>
                                        <a href="/kontak">Kontak</a>
                                    </li>
                                    <li>
                                        <div class="additional-menu">
                                            <a href="/login">Login</a>
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div id="page-header" class="content-contrast">
            <div class="page-title-container">
                <div class="background-overlay"></div>
                <div class="container centered-container">
                    <div class="centered-inner-container">
                        <h1 class="page-title">Wilayah dan Teritorial</h1>
                        <hr class="separator small-separator" />
                        <div class="heading-caption">Jelajahi Wilayah Pertanian di Kelurahan Kalisoro</div>
                    </div>
                </div>
            </div>
            <div class="breadcrumb-container">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <nav class="breadcrumb">
                                <a class="breadcrumb-item" href="/">Beranda</a>
                                <span class="breadcrumb-item active">Wilayah</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading-title">
                            <h3>Wilayah Pertanian <strong class="text-color">Kalisoro</strong></h3>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12">
                        <img class="img-radius img-border img-shadow img-margin no-margin-lg" src="{{asset('img/view.png')}}" alt="image alt" />
                    </div>

                    <div class="col-lg-6 col-md-12">
                        <p>
                            <b>Kelurahan Kalisoro</b> merupakan salah satu kelurahan di Kecamatan Tawangmangu, Kabupaten Karanganyar, Provinsi Jawa Tengah dengan luas wilayah 1.057.515 Ha. Kelurahan ini merupakan daerah dataran tinggi yang mempunyai iklim sejuk dengan suhu udara rata-rata 20°C dengan curah hujan 1.400/tahun.
                            Ketinggian rata-rata Kelurahan Kalisoro berada pada ketinggian 1.300 mdpl. Luas wilayah Kelurahan Kalisoro, Kecamatan Tawangmangu, Kabupaten Karanganyar terdiri dari luas tanah sawah 140,0331 Ha dan luas sawah kering 300,4789 Ha. Sementara itu, luas tanah untuk sawah kering terdiri
                            dari air pekarangan atau bangunan seluas 289,1364 Ha dan tegalan atau kebun seluas 11,3425 Ha.
                        </p>
                        <a href="https://kelurahankalisoro.id/" class="btn btn-default btn-outline" target="blank">Profil Kalisoro</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section gray-bg border-section">
            <div class="container">
                <div class="row">
                    <div class="offset-md-1 col-md-10">
                        <div class="heading-title text-center gap" data-gap-bottom="40">
                            <h3>Teritorial <strong class="text-color">Kelurahan Kalisoro</strong></h3>
                            <p>Dalam batas teritorial, Kelurahan Kalisoro terbagi menjadi 3 lingkungan bagian dengan keunggulannya masing - masing</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4">
                        <div class="feature mb-3 text-center">
                            <h4>Kalisoro</h4>
                            <p>Lingkungan Kalisoro terkenal sebagai pusat wisata dan pertanian buah - buahan, seperti strawberry dan kopi. Oleh karena itu, daerah ini menjadi tujuan favorit wisatawan yang ingin berekreasi bersama keluarga.</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4">
                        <div class="feature mb-3 text-center">
                            <h4>Pancor Lor</h4>
                            <p>Pancot Lor adalah lingkungan yang didominasi dengan pertanian sayuran seperti bawang, kol, dan masih banyak lagi. Hal tersebut membuat kawasan ini menjadi pusat produksi sayuran segar yang dipasok ke pasar lokal.</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4">
                        <div class="feature mb-3 text-center">
                            <h4>Pancot Kidul</h4>
                            <p>Pancot Kidul juga berfokus pada pertanian sayuran dengan tambahan daya tarik wisata yang indah. Hal ini membuatnya menjadi destinasi wisata yang menarik bagi pengunjung baik dari sektor wisata maupun pertanian.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <div class="section section-parallax content-contrast">
            <div class="overlay-background"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12" style="text-align: center">
                        <h2 class="mb-4">Kenal Lebih Dekat Terkait Pertanian Kalisoro</h2>
                        <a href="#" class="btn btn-sm btn-outline white">Tonton Video</a>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="section section-parallax content-contrast">
            <div class="overlay-background"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12" style="text-align: center">
                        <h2 class="mb-4">Kenal Lebih Dekat Terkait Pertanian Kalisoro</h2>
                        <!-- Trigger Button for Modal -->
                        <a href="#" class="btn btn-sm btn-outline white" id="openModalBtn">Tonton Video</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Structure -->
        <div id="videoModal" class="modal">
            <div class="modal-content">
                <span class="close" id="closeModalBtn">&times;</span>
                <!-- YouTube Video Embed -->
                <div class="video-container">
                    <iframe src="https://www.youtube.com/embed/52ztbQB8tzs?si=Kv_4wopcVEnwLSAW" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="heading-title">
                            <h3>Kehidupan <strong class="text-color">Masyarakat</strong></h3>
                        </div>

                        <div class="accordion" id="accordionExample">
                            <div class="card">
                                <div class="card-header" id="headingOne">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Mata Pencaharian
                                        </button>
                                    </h2>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                    <div class="card-body">Masyarakat Kalisoro dan Pancot mayoritas bekerja sebagai petani, menanam buah dan sayuran. Selain itu, pariwisata juga menjadi penghasilan utama melalui andong, jeep wisata, serta penyewaan villa dan homestay.</div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="headingTwo">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Kegiatan Sosial
                                        </button>
                                    </h2>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                    <div class="card-body">Masyarakat aktif dalam kegiatan sosial seperti Karang Taruna, PKK, Relawan Pancot Resik, Kelompok Tani, dan masih banyak lagi. Melalui kegiatan ini mampu memperkuat ikatan komunitas dan organisasi, serta menjaga kesejahteraan antar masyarakat.</div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="headingThree">
                                    <h2 class="mb-0">
                                        <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                            Keterampilan Pertanian
                                        </button>
                                    </h2>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                                    <div class="card-body">Melalui Kelompok Tani yang berada di Lingkungan Pancot dan Kalisoro mampu menjaga kerukunan dan berbagi pengetahuan bertani, memastikan praktik pertanian yang berkelanjutan dan kesejahteraan para petani.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12">
                        <div class="heading-title">
                            <h3>Peta <strong class="text-color">Lokasi</strong></h3>
                        </div>
                        <div class="map-wrapper no-margin-lg">
                            <div id="map">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31632.813036142248!2d111.12208784120857!3d-7.6722225600383664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e798bd5208da6b7%3A0x304cf82328c78397!2sKalisoro%2C%20Kec.%20Tawangmangu%2C%20Kabupaten%20Karanganyar%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1723916505113!5m2!1sid!2sid" width="100%" height="100%" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer id="footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-5 col-lg-3">
                        <div class="footer-logo">
                            <a href="/">
                                <img src="{{asset('img/logo1-new.png')}}" alt="Footer Logo" />
                            </a>
                        </div>
                        <p>Kalisoro Harvest didedikasikan untuk mengenalkan hasil pertanian khas dari lingkungan Kalisoro dan Pancot, daerah dataran tinggi di Tawangmangu</p>
                    </div>

                    <div class="col-md-3 col-lg-2">
                        <h5 class="footer-title">Navigasi</h5>
                        <ul class="me-list">
                            <li><a href="/wilayah">Tentang Kami</a></li>
                            <li><a href="/kontak">Kontak</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <h5 class="footer-title">Narahubung</h5>
                        <p>
                            <strong>Email :</strong> <br />
                            <a class="text-color" href="https://mail.google.com/mail/?view=cm&fs=1&to=kalisoroharvest@gmail.com">kalisoroharvest@gmail.com</a> <br />
                        </p>
                    </div>

                    <div class="col-md-12 col-lg-5">
                        <h5 class="footer-title">Keutamaan Pertanian</h5>
                        <p>Dari ladang-ladang hijau di lereng Tawangmangu,<br />Kami hadirkan hasil pertanian terbaik langsung ke meja Anda. <br /> <br>
                           Made by | KKN 330 UNS Tahun 2024
                        </p>
                    </div>
                </div>
            </div>

        </footer>

        <!-- javascript here -->
        <script src="{{asset('js/jquery-3.6.0.min.js')}}"></script>
        <script src="{{asset('https://maps.google.com/maps/api/js?key=AIzaSyBJ7vR7u5Tw1Ii8qA0mAsKVUvSnoidOkhE')}}"></script>
        <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('js/jquery.smartmenus.min.js')}}"></script>
        <script src="{{asset('js/jquery.waypoints.min.js')}}"></script>
        <script src="{{asset('js/jquery.scrollUp.min.js')}}"></script>

        <!-- javascript plugin -->
        <script src="{{asset('js/jquery.flexslider-min.js')}}"></script>
        <script src="{{asset('js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('js/jquery.countTo.js')}}"></script>
        <script src="{{asset('js/jquery.parallax.js')}}"></script>
        <script src="{{asset('js/isotope.pkgd.min.js')}}"></script>
        <script src="{{asset('js/jquery.easypiechart.min.js')}}"></script>
        <script src="{{asset('js/jquery.maps.js')}}"></script>

        <!-- javascript configuration -->
        <script src="{{asset('js/config.js')}}"></script>
        <script>
            $(document).ready(function () {
                // Get the modal element
                                // Get the modal element
                var modal = document.getElementById("videoModal");

                // Get the button that opens the modal
                var btn = document.getElementById("openModalBtn");

                // Get the <span> element that closes the modal
                var span = document.getElementById("closeModalBtn");

                // When the user clicks on the button, open the modal with animation
                btn.onclick = function() {
                    modal.classList.add("show");
                    modal.style.display = "block";
                    setTimeout(function() {
                        modal.querySelector('.modal-content').classList.add("show");
                    }, 5); // Slight delay to trigger animation
                }

                // When the user clicks on <span> (x), close the modal with animation
                span.onclick = function() {
                    modal.classList.remove("show");
                    modal.querySelector('.modal-content').classList.remove("show");
                    setTimeout(function() {
                        modal.style.display = "none";
                    }, 100); // Wait for animation to finish before hiding
                }

                // When the user clicks anywhere outside of the modal, close it with animation
                window.onclick = function(event) {
                    if (event.target == modal) {
                        modal.classList.remove("show");
                        modal.querySelector('.modal-content').classList.remove("show");
                        setTimeout(function() {
                            modal.style.display = "none";
                        }, 100); // Wait for animation to finish before hiding
                    }
                }
            });
        </script>
    </body>
</html>
