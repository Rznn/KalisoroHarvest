<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="keywords" content="html5, garden, landscape, corporate, responsive, clean" />
        <meta name="description" content="Foundstrap Studio Zengarden Template" />
        <meta name="author" content="foundstrap.com" />

        <title>Kalisoro Harvest - Kacang Koro Sayur</title>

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
                                        <a href="#" class="active">Galeri</a>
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
                                    <li>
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
                        <h1 class="page-title">Kacang Koro</h1>
                        <hr class="separator small-separator" />
                        <div class="heading-caption">Kenali Lebih Lanjut Pertanian Kacang Koro di Kelurahan Kalisoro</div>
                    </div>
                </div>
            </div>
            <div class="breadcrumb-container">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <nav class="breadcrumb">
                                <a class="breadcrumb-item" href="/">Beranda</a>
                                <a class="breadcrumb-item" href="/sayuran">Sayuran</a>
                                <span class="breadcrumb-item active">Kacang Koro</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-3">
                        <aside class="sidebar">
                            <div class="widget">
                                <div class="heading-title widget-title">
                                    <h5>Sayuran</h5>
                                </div>

                                <div class="list-group sidebar-list">
                                    <a class="list-group-item" href="/sayuran/bawang-putih">Bawang Putih</a>
                                    <a class="list-group-item" href="/sayuran/bawang-merah">Bawang Merah</a>
                                    <a class="list-group-item" href="/sayuran/daun-bawang">Daun Bawang</a>
                                    <a class="list-group-item" href="/sayuran/sawi-hijau">Sawi Hijau</a>
                                    <a class="list-group-item" href="/sayuran/kol">Kol</a>
                                    <a class="list-group-item" href="/sayuran/wortel">Wortel</a>
                                    <a class="list-group-item" href="/sayuran/buncis">Buncis</a>
                                    <a class="list-group-item active" href="/sayuran/kacang-koro">Kacang Koro</a>
                                    @foreach ($vegetables as $v)
                                    <a class="list-group-item" href="/sayuran/{{$v->id}}">{{$v->name}}</a>
                                    @endforeach
                                </div>
                            </div>
                        </aside>
                    </div>

                    <div class="col-md-12 col-lg-9">
                        <div class="service-carousel">
                            <ul class="slides">
                                <li data-thumb="{{asset('img/kacang-koro/1.png')}}">
                                    <img src="{{asset('img/kacang-koro/1.png')}}" alt="image text" />
                                </li>
                                <li data-thumb="{{asset('img/kacang-koro/2.png')}}">
                                    <img src="{{asset('img/kacang-koro/2.png')}}" alt="image text" />
                                </li>
                                <li data-thumb="{{asset('img/kacang-koro/3.png')}}">
                                    <img src="{{asset('img/kacang-koro/3.png')}}" alt="image text" />
                                </li>
                                <li data-thumb="{{asset('img/kacang-koro/4.png')}}">
                                    <img src="{{asset('img/kacang-koro/4.png')}}" alt="image text" />
                                </li>
                            </ul>
                        </div>

                        <hr class="separator" />

                        <div class="heading-title">
                            <h3>Pertanian <strong class="text-color">Kacang Koro</strong></h3>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <p>
                                    Hasil pertanian sayur kacang koro yang dihasilkan di Kelurahan Kalisoro dikenal memiliki ukuran sayur kacang koro umumnya panjang dan pipih, dengan ukuran yang bervariasi.Tekstur kacang polong yang dihasilkan memiliki tekstur yang keras. Sayur kacang polong yang berada di kelurahan kalisoro ini mayoritas memiliki warna hijau tua, dan menghasilkan rasa yang khas, sedikit pahit, dan bertepung.. Petani di kalisoro umumnya menanam sayur kacang koro menggunakan metode pertanian yang ramah lingkungan dengan memanfaatkan kesuburan alami tanah di lereng. Sayur koro ini biasanya dapat dipanen sekitar 5-6 bulan setelah penanaman bibit tergantung pada kondisi pertumbuhannya.
                                </p>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <ul class="me-list check-list">
                                    <li>Penggunaan pupuk organik</li>
                                    <li>Pestisida yang terjadwal</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <ul class="me-list check-list">
                                    <li>Irigasi yang optimal</li>
                                    <li>Pertanian berkelanjutan</li>
                                </ul>
                            </div>
                            <div class="col-md-12">
                                <p class="no-margin-bottom">
                                    Produksi sayur kacang koro di Kelurahan Kalisoro sangat bermanfaat bagi sektor ekonomi Masyarakat sekitar, selain itu juga sangat berkontribusi untuk ketahanan pangan dan pelestarian lingkungan yang merupakan praktik dalam menjaga keseimbangan ekosistem wilayah mereka.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
                // your javascript here
            });
        </script>
    </body>
</html>
