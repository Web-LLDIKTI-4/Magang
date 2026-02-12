{{-- 
    Unified Menu - Supports all roles: admin, dpl, mahasiswa
    Menu items are conditionally displayed based on Auth::user()->role
--}}
@php
    $role = Auth::user()->role;
    $akses = Auth::user()->akses ?? null;
    $isAdmin = $role === 'admin';
    $isDpl = $role === 'dpl';
    $isMahasiswa = !$isAdmin && !$isDpl;
    $profileRoute = $isMahasiswa ? 'mhsprofile' : 'profile';
    $profilePhotoRoute = $isMahasiswa ? 'mhsprofile.getPoto' : 'profile.getPoto';
@endphp

<!-- Navbar: Start -->
<nav class="layout-navbar container shadow-none py-0">
    <div class="navbar navbar-expand-lg landing-navbar border-top-0 px-4 px-md-8" style="background-color: #211b2c;">
        <!-- Menu logo wrapper: Start -->
        <div class="navbar-brand app-brand demo d-flex py-0 py-lg-2 me-6">
            <!-- Mobile menu toggle: Start-->
            <button
                class="navbar-toggler border-0 px-0 me-2 text-white"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                    <i class="tf-icons ri-menu-fill ri-24px align-middle"></i>
            </button>
            <!-- Mobile menu toggle: End-->
            <a href="{{ url('/home') }}" class="app-brand-link">
                <span class="app-brand-logo">
                    <span style="color: #666cff">
                        <img src="../../assets/images/LLDIKTI-LOGOrev1-1-768x142.png" height="28">
                    </span>
                </span>
            </a>
        </div>
        <!-- Menu logo wrapper: End -->

        <!-- Menu wrapper: Start -->
        <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
            <button
                class="navbar-toggler border-0 text-heading position-absolute end-0 top-0 scaleX-n1-rtl text-white"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                    <i class="tf-icons ri-close-fill"></i>
            </button>

            <ul class="navbar-nav me-auto p-4 p-lg-0">
                <!-- Beranda - All Roles -->
                <li class="nav-item">
                    <a class="nav-link fw-medium text-white" aria-current="page" href="{{ url('/home') }}">Beranda</a>
                </li>

                <!-- Kelola Data Mega Dropdown -->
                <li class="nav-item mega-dropdown">
                    <a
                        href="javascript:void(0);"
                        class="nav-link dropdown-toggle navbar-ex-14-mega-dropdown mega-dropdown fw-medium text-white"
                        aria-expanded="false"
                        data-bs-toggle="mega-dropdown"
                        data-trigger="hover">
                        <span data-i18n="Pages">Kelola Data</span>
                    </a>
                    <div class="dropdown-menu p-4 p-lg-6">
                        <div class="row gy-4">

                            {{-- ========================================
                                ADMIN MENU ITEMS
                            ======================================== --}}
                            @if($isAdmin)
                                <!-- Setting Data - Admin -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary">
                                                <i class="ri-layout-grid-line"></i>
                                            </span>
                                        </div>
                                        <span class="ps-1">Setting Data</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('perguruantinggi') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Perguruan Tinggi</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('mahasiswa') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Data Mahasiswa</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('user') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Kelola User</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('kpi') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Kelola KPI</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('kpitarget') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Kelola Target KPI</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Data Informasi Magang - Admin -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
                                        </div>
                                        <span class="ps-1">Data Informasi Magang</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('kecamatan') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kelola Tim Kerja
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('desa') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kelola Posisi Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('pjdesa') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kelola Ketua Kelompok Magang
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Kelola Laporan - Admin -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-image-fill"></i></span>
                                        </div>
                                        <span class="ps-1">Kelola Laporan</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlogharian') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Harian Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlogbulanan') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Bulanan Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlogkehadiran') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kehadiran Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('lapcapaiankpi') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Capaian KPI
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('laptugasakhir') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Laporan Magang
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Data Lain - Admin -->
                                {{-- <div class="col-lg-4 d-none d-lg-block">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
                                        </div>
                                        <span class="ps-1">Data Lain</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlaporandpl') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Laporan Bulanan Mentor
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admstructureform') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Konversi Nilai Struktur Form
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admfreeform') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Konversi Nilai Free Form
                                            </a>
                                        </li>
                                    </ul>
                                </div> --}}
                            @endif

                            {{-- ========================================
                                MENTOR MENU ITEMS
                            ======================================== --}}
                            @if($isDpl)
                                <!-- Setting Data - Mentor -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-layout-grid-line"></i></span>
                                        </div>
                                        <span class="ps-1">Setting Data</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        {{-- <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('perguruantinggi') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Perguruan Tinggi</span>
                                            </a>
                                        </li> --}}
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('dplmentoring') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Data Mentor / Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('kpi') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Kelola KPI</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('kpitarget') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Kelola Target KPI</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Kelola Laporan Mahasiswa - DPL -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
                                        </div>
                                        <span class="ps-1">Kelola Laporan Mahasiswa</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlogharian') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Harian Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlogbulanan') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Bulanan Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('admlogkehadiran') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Kehadiran Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('lapcapaiankpi') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Capaian KPI
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('dpllaptugasakhir') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Laporan Magang
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Kelola Laporan DPL -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-image-fill"></i></span>
                                        </div>
                                        <span class="ps-1">Kelola Laporan Mentor</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('dpllaporan') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Laporan Bulanan Mentor
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Data Lain - DPL -->
                                {{-- <div class="col-lg-4 d-none d-lg-block">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
                                        </div>
                                        <span class="ps-1">Data Lain</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('dplkonversinilai') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Konversi Nilai Struktur Form
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('dplfreeform') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Konversi Nilai Free Form
                                            </a>
                                        </li>
                                    </ul>
                                </div> --}}
                            @endif

                            {{-- ========================================
                                MAHASISWA MENU ITEMS
                            ======================================== --}}
                            @if($isMahasiswa)
                                <!-- Setting Data - Mahasiswa -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-layout-grid-line"></i></span>
                                        </div>
                                        <span class="ps-1">Setting Data</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('logkehadiran') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i>
                                                <span data-i18n="Pricing">Kehadiran Magang</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Kelola Laporan - Mahasiswa -->
                                <div class="col-12 col-lg">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
                                        </div>
                                        <span class="ps-1">Kelola Laporan</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('logkegiatan') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Harian Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('logbulanan') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Log Bulanan Magang
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('tugasakhir') }}">
                                                <i class="menu-icon tf-icons ri-circle-line me-2"></i> Laporan Magang
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Data Lain - Mahasiswa (conditional for pjdesa) -->
                                <div class="col-lg-4 d-none d-lg-block">
                                    <div class="h6 d-flex align-items-center mb-2 mb-lg-4">
                                        <div class="avatar avatar-sm flex-shrink-0 me-2">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="ri-lock-unlock-line"></i></span>
                                        </div>
                                        <span class="ps-1">Data Lain</span>
                                    </div>
                                    <ul class="nav flex-column">
                                        @if($akses == "pjdesa")
                                            <li class="nav-item">
                                                <a class="nav-link mega-dropdown-link d-flex align-items-center" href="{{ url('kpicapaian') }}">
                                                    <i class="menu-icon tf-icons ri-circle-line me-2"></i> Capaian KPI
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                        </div>
                    </div>
                </li>
            </ul>
        </div>

        <div class="landing-menu-overlay d-lg-none"></div>
        <!-- Menu wrapper: End -->

        <!-- Toolbar: Start -->
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Style Switcher -->
            <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                <a
                    class="nav-link btn btn-text-light rounded-pill btn-icon dropdown-toggle hide-arrow me-sm-4"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <i class="ri-22px text-white"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                            <span class="align-middle"><i class="ri-sun-line ri-22px me-3"></i>Light</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                            <span class="align-middle"><i class="ri-moon-clear-line ri-22px me-3"></i>Dark</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                            <span class="align-middle"><i class="ri-computer-line ri-22px me-3"></i>System</span>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- / Style Switcher-->

            <!-- navbar button: Start -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="true">
                    <div class="avatar avatar-online">
                        <img src="{{ route($profilePhotoRoute) }}?rand={{ time() }}" alt="" class="rounded-circle">
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end mt-3" data-bs-popper="static">
                    <li>
                        <a class="dropdown-item waves-effect" href="{{ url($profileRoute) }}">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-2">
                                    <div class="avatar avatar-online">
                                        <img src="{{ route($profilePhotoRoute) }}?rand={{ time() }}" alt="" class="rounded-circle">
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-medium d-block small">{{ Auth::user()->name }}</span>
                                    <small class="text-muted">{{ Auth::user()->role == 'dpl' ? 'Mentor' : ucfirst(Auth::user()->role) }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item waves-effect" href="{{ url($profileRoute) }}">
                            <i class="ri-user-3-line ri-22px me-3"></i><span class="align-middle">Profil Saya</span>
                        </a>
                    </li>
                    @if($isMahasiswa)
                        <li>
                            <a class="dropdown-item waves-effect" href="{{ url('setting') }}">
                                <i class="ri-settings-4-line ri-22px me-3"></i><span class="align-middle">Kata Sandi</span>
                            </a>
                        </li>
                    @endif
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <div class="d-grid px-4 pt-2 pb-1">
                            <a class="btn btn-sm btn-danger d-flex waves-effect waves-light" href="{{ url('logout') }}">
                                <small class="align-middle">Logout</small>
                                <i class="ri-logout-box-r-line ms-2 ri-16px"></i>
                            </a>
                        </div>
                    </li>
                </ul>
            </li>
            <!-- navbar button: End -->
        </ul>
        <!-- Toolbar: End -->
    </div>
</nav>
<!-- Navbar: End -->