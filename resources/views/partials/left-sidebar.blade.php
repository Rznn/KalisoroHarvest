<!-- ========== Left Sidebar Start ========== -->
<div class="leftside-menu">

    <!-- Brand Logo Light -->
    <a href="/admin/dashboard" class="logo logo-light">
        <span class="logo-lg">
            <img src="{{asset('img/logo1-new.png')}}" alt="logo">
        </span>
        <span class="logo-sm">
            <img src="{{asset('assets/images/logo-sm1.png')}}" alt="small logo">
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="/admin/dashboard" class="logo logo-dark">
        <span class="logo-lg">
            <img src="{{asset('img/logo2-new.png')}}" alt="dark logo">
        </span>
        <span class="logo-sm">
            <img src="{{asset('assets/images/logo-sm1.png')}}" alt="small logo">
        </span>
    </a>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <!--- Sidemenu -->
        <ul class="side-nav">

            <li class="side-nav-title">Halaman Utama</li>

            <li class="side-nav-item">
                <a href="/admin/dashboard" class="side-nav-link">
                    <i class="ri-home-4-line"></i>
                    <span> Dashboard </span>

                </a>
            </li>

            <li class="side-nav-title">Formulir Pendukung</li>

            <li class="side-nav-item">
                <a href="/admin/buah-buahan" class="side-nav-link">
                    <i class="ri-plant-line"></i>
                    <span> Buah - Buahan </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="/admin/sayuran" class="side-nav-link">
                    <i class="ri-seedling-line"></i>
                    <span> Sayuran </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="/admin/kelompok-tani" class="side-nav-link">
                    <i class="ri-group-2-line"></i>
                    <span> Kelompok Tani </span>
                </a>
            </li>

            <li class="side-nav-title">Navigasi Keluar</li>

            <li class="side-nav-item">
                <a href="{{route('logout')}}" class="side-nav-link">
                    <i class="ri-logout-circle-r-line"></i>
                    <span> Log out </span>
                </a>
            </li>

        </ul>
        <!--- End Sidemenu -->

        <div class="clearfix"></div>
    </div>
</div>
<!-- ========== Left Sidebar End ========== -->
