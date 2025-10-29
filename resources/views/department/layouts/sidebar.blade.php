<nav class="navbar-vertical navbar">
    <div id="myScrollableElement" class="h-screen" data-simplebar>
        <!-- brand logo -->
        <div class="flex items-center space-x-6 px-8 py-4 mb-2" style="border-bottom: 1px solid gray;">
            <a class="" href="{{ route('department.dashboard') }}">
                <img src="{{ asset('assets/images/brand/logo/logo.png') }}" alt="logo dinas" class="h-10 w-10" />
            </a>
            <h5 class="text-white text-sm uppercase">Dinas Pariwisata Toraja Utara</h5>
        </div>

        <!-- navbar nav -->
        <ul class="navbar-nav flex-col" id="sideNavbar">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('department.dashboard') ? 'active' : '' }}"
                    href="{{ route('department.dashboard') }}">
                    <i data-feather="home" class="w-4 h-4 mr-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <div class="navbar-heading">Menu</div>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('department.tourist_attraction_admin.index') ? 'active' : '' }}"
                    href="{{ route('department.tourist_attraction_admin.index') }}">
                    <i class="fa-solid fa-map-location-dot mr-2"></i>
                    Objek Wisata
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('department.visit_report.index') ? 'active' : '' }}"
                    href="{{ route('department.visit_report.index') }}">
                    <i class="fa-solid fa-person mr-2"></i>
                    Laporan Pengunjung
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('department.retribution_report.index') ? 'active' : '' }}"
                    href="{{ route('department.retribution_report.index') }}">
                    <i class="fa-solid fa-dollar-sign mr-2"></i>
                    Laporan Retribusi
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('department.manage_admin.index') ? 'active' : '' }}"
                    href="{{ route('department.manage_admin.index') }}">
                    <i class="fa-solid fa-user-gear mr-2"></i>
                    Kelola Admin
                </a>
            </li>
        </ul>
    </div>
</nav>
