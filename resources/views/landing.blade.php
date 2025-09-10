<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

        <title>Kalisoro Harvest</title>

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
                                    <li class="active">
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

        <div class="slideshow-container" id="hero">
            <div class="slideshow" data-flex-fullscreen="true">
                <ul class="slides">
                    <li>
                        <img src="{{asset('img/slideshow/slide1.jpg')}}" data-position-y="top" alt="Slideshow Image" />
                        <div class="flex-content-overlay"></div>
                        <div class="flex-content-wrapper">
                            <div class="flex-content">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <p class="hero-caption no-margin flex-animate" data-animate="animate__fadeInDown">Potensi dan Keberagaman Pertanian di Kelurahan Kalisoro</p>
                                            <hr class="hero-separator flex-animate" data-animate="animate__fadeInDown" data-animate-delay="500" />
                                            <h1 class="hero-heading flex-animate" data-animate="animate__fadeInDown" data-animate-delay="650">Selamat Datang<br />Sistem Portal Pertanian Kalisoro Harvest</h1>
                                            <a href="#title" class="btn btn-default flex-animate" data-animate="animate__fadeInLeft" data-animate-delay="1000">Pelajari Lanjut</a>
                                            <a href="/wilayah" class="btn btn-white btn-border flex-animate" data-animate="animate__fadeInRight" data-animate-delay="1000">Tentang Kami</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <img src="{{asset('img/slideshow/slide2.jpg')}}" alt="Slideshow Image" />
                        <div class="flex-content-overlay"></div>
                        <div class="flex-content-wrapper">
                            <div class="flex-content">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <p class="hero-caption no-margin flex-animate" data-animate="animate__fadeInDown">Bersinergi dengan Alam untuk Masa Depan yang Lebih Hijau</p>
                                            <hr class="hero-separator flex-animate" data-animate="animate__fadeInDown" data-animate-delay="500" />
                                            <h1 class="hero-heading flex-animate" data-animate="animate__fadeInDown" data-animate-delay="650">Sejahtera Bersama Alam<br />Pertanian Berkelanjutan di Kalisoro</h1>
                                            <a href="#title" class="btn btn-default flex-animate" data-animate="animate__fadeInLeft" data-animate-delay="1000">Pelajari Lanjut</a>
                                            <a href="/wilayah" class="btn btn-white btn-border flex-animate" data-animate="animate__fadeInRight" data-animate-delay="1000">Tentang Kami</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <img src="{{asset('img/slideshow/slide3.jpg')}}" data-position-y="top" alt="Slideshow Image" />
                        <div class="flex-content-overlay"></div>
                        <div class="flex-content-wrapper">
                            <div class="flex-content">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <p class="hero-caption no-margin flex-animate" data-animate="animate__fadeInDown">Di Balik Setiap Tanaman yang Tumbuh Subur di Dataran Tinggi</p>
                                            <hr class="hero-separator flex-animate" data-animate="animate__fadeInDown" data-animate-delay="500" />
                                            <h1 class="hero-heading flex-animate" data-animate="animate__fadeInDown" data-animate-delay="650">Jelajahi Keberagaman Hasil Pertanian<br />Beyond Your Imagination</h1>
                                            <a href="#title" class="btn btn-default flex-animate" data-animate="animate__fadeInLeft" data-animate-delay="1000">Pelajari Lanjut</a>
                                            <a href="/wilayah" class="btn btn-white btn-border flex-animate" data-animate="animate__fadeInRight" data-animate-delay="1000">Tentang Kami</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <section class="section what-we-do-container" id="title">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2 text-center">
                        <div class="heading-title text-center">
                            <h3><b style="margin-right: 0.4rem">Kalisoro</b><strong class="text-color">Harvest</strong></h3>
                        </div>

                        <h2>Pada Ketinggian Wilayah Pertanian<br />Terdapat Berjuta Kekayaan</h2>
                        <p class="gap" data-gap-bottom="30">
                            Di ketinggian Tawangmangu, alam dan iklim bersinergi menciptakan lahan subur yang ideal untuk berbagai jenis buah dan sayuran berkualitas tinggi.
                            Kalisoro Harvest hadir sebagai portal pengenalan hasil tani dari daerah tinggi ini, memperkenalkan Anda pada kekayaan alam yang terdapat di tanah Kalisoro.
                        </p>

                        <a href="/wilayah" class="btn btn-default">Tentang Pertanian Kalisoro</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section no-padding" style="margin-top: 50px;" id="detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="service-item-carousel">
                            <li class="service-item">
                                <div class="service-overlay"></div>
                                <img class="set-image-bg" data-parent="service-item" src="{{asset('img/services/3.png')}}" alt="image" />
                                <div class="service-content content-contrast">
                                    <i class="craftico-spring-grass"></i>
                                    <h4 class="service-title">
                                        <a href="#detail">Keragaman<br />Pertanian</a>
                                    </h4>
                                    <p>Kalisoro menawarkan beragam hasil pertanian berkualitas.
                                        Mulai dari buah-buahan hingga sayuran yang mencerminkan kesuburan tanah daerah ini dan berkontribusi pada peningkatan ekonomi masyarakat setempat </p>
                                </div>
                            </li>
                            <li class="service-item">
                                <div class="service-overlay"></div>
                                <img class="set-image-bg" data-parent="service-item" src="{{asset('img/services/5.png')}}" alt="image" />
                                <div class="service-content content-contrast">
                                    <i class="craftico-planting"></i>
                                    <h4 class="service-title">
                                        <a href="#detail">Kontur<br />Lahan</a>
                                    </h4>
                                    <p>Kondisi tanah yang berbukit di lahan pertanian Kalisoro memberikan karakteristik khusus bagi pertanian.
                                        Para petani setempat telah mengembangkan metode untuk memanfaatkan lahan ini secara optimal menghasilkan beragam produk pertanian. </p>
                                </div>
                            </li>
                            <li class="service-item">
                                <div class="service-overlay"></div>
                                <img class="set-image-bg" data-parent="service-item" src="{{asset('img/services/2.png')}}" alt="image" />
                                <div class="service-content content-contrast">
                                    <i class="craftico-wheelbarrow"></i>
                                    <h4 class="service-title">
                                        <a href="#detail">Area<br />Pemasaran</a>
                                    </h4>
                                    <p>Pemasaran hasil pertanian ke berbagai pasar lokal dan regional untuk dinikmati
                                        oleh lebih banyak orang</p>
                                </div>
                            </li>
                            <li class="service-item">
                                <div class="service-overlay"></div>
                                <img class="set-image-bg" data-parent="service-item" src="{{asset('img/services/4.png')}}" alt="image" />
                                <div class="service-content content-contrast">
                                    <i class="craftico-garden-tools"></i>
                                    <h4 class="service-title">
                                        <a href="#detail">Kelompok<br />Tani</a>
                                    </h4>
                                    <p>
                                        Bersama Kelompok Tani Kalisoro, kita wujudkan pertanian berkelanjutan yang menghasilkan hasil pertanian yang berkualitas
                                    </p>
                                </div>
                            </li>
                            <li class="service-item">
                                <div class="service-overlay"></div>
                                <img class="set-image-bg" data-parent="service-item" src="{{asset('img/services/1.png')}}" alt="image" />
                                <div class="service-content content-contrast">
                                    <i class="craftico-watering-can"></i>
                                    <h4 class="service-title">
                                        <a href="#detail">Pestisida dan<br />Pupuk</a>
                                    </h4>
                                    <p>
                                        Penggunaan pestisida dan pupuk kandang serta urea secara tepat menjadi kunci untuk menjaga kesehatan, kesegaran, dan kualitas tanaman.
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="why-choose-us">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading-title text-center">
                            <h3>Mengapa <strong class="text-color">Hasil Kami?</strong></h3>
                            <p class="lead">Kami memberikan solusi terbaik dalam menyalurkan hasil pertanian berkualitas</p>
                        </div>
                    </div>

                    <div class="col-md-12 col-lg-4">
                        <div class="feature icon-right">
                            <i class="craftico-sustainability"></i>
                            <div class="feature-content">
                                <h5>Kualitas Premium dari Alam yang Subur</h5>
                                <p>Hasil tani Kalisoro tumbuh di tanah subur Tawangmangu, dengan iklim sejuk dan tanah kaya nutrisi menciptakan kondisi ideal bagi pertumbuhan buah dan sayuran berkualitas tinggi. </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 col-lg-4">
                        <div class="feature icon-right">
                            <i class="craftico-atmosphere-on-earth"></i>
                            <div class="feature-content">
                                <h5>Dikelola oleh Petani yang Berpengalaman</h5>
                                <p>Setiap petani memiliki keahlian khusus, berikut dengan kelompok tani yang saling berkolaborasi dalam merawat tanah dan tanaman mereka, memastikan setiap panen berkualitas tertinggi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 col-lg-4">
                        <div class="feature icon-right">
                            <i class="craftico-agriculture"></i>
                            <div class="feature-content">
                                <h5>Keanekaragaman yang Kaya dan Unik</h5>
                                <p>Kalisoro menawarkan berbagai jenis buah dan sayuran dengan hasil pertanian khas-nya yang dijaga kualitas serta kesegaran tanamannya, seperti kopi, daun bawang, bawang putih.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section cta-bottom-container content-contrast">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 text-center">
                        <h2><strong>Jelajahi Hasil Pertanian Kami !</strong></h2>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <a href="/kategori" class="btn btn-default btn-block">Hasil Pertanian</a>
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
                var map = new GMaps({
                    el: "#map",
                    lat: 40.776883,
                    lng: -73.982504,
                    zoom: 17,
                    zoomControl: true,
                    zoomControlOpt: {
                        style: "SMALL",
                        position: "TOP_LEFT",
                    },
                    panControl: false,
                    streetViewControl: false,
                    mapTypeControl: false,
                    overviewMapControl: false,
                    scrollwheel: false,
                });

                map.addMarker({
                    lat: 40.776883,
                    lng: -73.982504,
                    icon: "img/map-marker.png",
                });

                var styles = [
                    {
                        featureType: "road",
                        elementType: "geometry",
                        stylers: [
                            {
                                lightness: 100,
                            },
                            {
                                visibility: "simplified",
                            },
                        ],
                    },
                    {
                        featureType: "road",
                        elementType: "labels",
                        stylers: [
                            {
                                visibility: "off",
                            },
                        ],
                    },
                ];

                map.addStyle({
                    styledMapName: "Styled Map",
                    styles: styles,
                    mapTypeId: "map_style",
                });

                map.setStyle("map_style");
            });
        </script>
        <script>
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();

                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        </script>
    </body>
</html>
