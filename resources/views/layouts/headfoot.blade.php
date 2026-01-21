@php
    $userLevel = auth()->user()->level ?? null;

    $isInstructor = false;
    if ($userLevel == 2 && auth()->user()->guru) {
        $isInstructor = \App\Models\Ekskul::where(
            'instruktur_id',
            auth()->user()->guru->id
        )->exists();
    }
@endphp

<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <!-- Menu -->
    @auth
        <aside class="layout-menu menu-vertical menu bg-menu-theme">
                <!-- Logo -->
                <div class="menu-logo">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2">
                        <span class="app-logo-demo">
                            <img src="{{ asset('/uploads/fotos/logo.jpg') }}" alt="Logo" style="width: 32px; height: 32px;">
                        </span>
                        <span class="app-logo-text demo menu-text text-body fw-bold ms-2">Pengaduan</span>
                    </a>
                </div>

                <!-- Menu items -->
                <ul class="menu-inner py-1">
                    <!-- Dashboard -->
                    <li class="menu-item">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-home-2"></i>
                            <div data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>

                    <!-- Pengaduan -->
                    @if(auth()->user()->isSiswa() || auth()->user()->isAdmin())
                    <li class="menu-item">
                        <a href="{{ route('pengaduan.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-file-text"></i>
                            <div data-i18n="Pengaduan">Pengaduan</div>
                        </a>
                    </li>
                    @endif

                    <!-- Tindak Lanjut -->
                    @if(auth()->user()->isAdmin())
                    <li class="menu-item">
                        <a href="{{ route('pengaduan.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-clipboard-check"></i>
                            <div data-i18n="Tindak Lanjut">Tindak Lanjut</div>
                        </a>
                    </li>
                    @endif

                    <!-- Laporan -->
                    @if(auth()->user()->isAdmin())
                    <li class="menu-item">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                            <div data-i18n="Laporan">Laporan</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item">
                                <a href="{{ route('laporan.bulanan') }}" class="menu-link">
                                    <div data-i18n="Laporan Bulanan">Laporan Bulanan</div>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('laporan.histori') }}" class="menu-link">
                                    <div data-i18n="Histori">Histori</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif

                    <!-- Management Menu -->
                    @if(auth()->user()->isAdmin())
                    <li class="menu-header small text-uppercase">
                        <span class="menu-header-text">Manajemen</span>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('siswa.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-users"></i>
                            <div data-i18n="Siswa">Siswa</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('guru.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-user-check"></i>
                            <div data-i18n="Guru">Guru</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('rombel.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-building-community"></i>
                            <div data-i18n="Rombel">Rombel</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('users.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-user-plus"></i>
                            <div data-i18n="Users">Users</div>
                        </a>
                    </li>
                    @endif

                    <!-- Data Master -->
                    @if(in_array($userLevel, [1,2]))
                    <li class="menu-item {{ request()->routeIs(
                        'users.*','guru.*','siswa.*','jurusan.*','rombel.*','kelas.*',
                        'ekskul.*','jadwal.*'
                    ) ? 'active open' : '' }}">

                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon ri ri-layout-2-line"></i>
                            <div>Data Master</div>
                        </a>
                        <ul class="menu-sub">
                            {{-- ADMIN (LEVEL 1) --}}
                            @if($userLevel == 1)
                                <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                    <a href="{{ route('users.index') }}" class="menu-link">User</a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                                    <a href="{{ route('guru.index') }}" class="menu-link">Guru</a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                                    <a href="{{ route('siswa.index') }}" class="menu-link">Siswa</a>
                                </li>
                            @endif

                    <!-- Profile -->
                    <li class="nav-item navbar-dropdown dropdown-user dropdown">
                        <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="alt"
                                            class="rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile') }}">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="alt"
                                                            class="w-px-40 h-auto rounded-circle" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                                    <small class="text-body-secondary">{{ auth()->user()->role_label }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider my-1"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="icon-base ri ri-user-line icon-md me-3"></i>
                                            <span>My Profile</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider my-1"></div>
                                    </li>
                                    <li>
                                        <div class="d-grid px-4 pt-2 pb-1">
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                            <small class="text-body-secondary">{{ auth()->user()->role_label }}</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider my-1"></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="icon-base ri ri-user-line icon-md me-3"></i>
                                    <span>My Profile</span>
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider my-1"></div>
                            </li>
                            <li>
                                <div class="d-grid px-4 pt-2 pb-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="btn btn-danger"><i class="ri ri-logout-box-r-line ms-2 ri-xs"></i>Logout</button>
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </li>

            </div>
        </aside>
    @endauth

    <!-- Page content -->
    <div class="page-content">
        <!-- Navbar -->
        @auth
            <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached navbar navbar-blur">
                    <div class="navbar-content">
                        <div class="navbar-brand">
                            <a href="{{ route('dashboard') }}">
                                <span class="app-logo-text demo menu-text text-body fw-bold">Sistem Pengaduan Bullying</span>
                            </a>
                        </div>

                        <div class="navbar-nav">
                            <div class="dropdown">
                                <button class="btn dropdown-toggle hide-arrow" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-user me-2"></i>
                                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                                    <span class="badge bg-label-primary rounded-pill">{{ auth()->user()->role_label }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile') }}">
                                            <i class="ti ti-user me-2"></i> Profile
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                                            <i class="ti ti-logout me-2"></i> Logout
                                        </a>
                                        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            @endauth

            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
