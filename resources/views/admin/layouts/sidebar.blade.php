<nav class="navbar-vertical navbar">
    <div id="myScrollableElement" class="h-screen" data-simplebar>
        <!-- brand logo -->
        <div class="flex justify-center py-4 mb-2" style="border-bottom: 1px solid gray;">
            <h5 class="text-white text-base font-bold uppercase">
                Wisata {{ $admin->tourist_attraction }}</h5>
        </div>

        <!-- navbar nav -->
        <ul class="navbar-nav flex-col" id="sideNavbar">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i data-feather="home" class="w-4 h-4 mr-2"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <div class="navbar-heading">Menu</div>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.tourist_attraction.index') ? 'active' : '' }}"
                    href="{{ route('admin.tourist_attraction.index') }}">
                    <i class="fa-solid fa-map-location-dot mr-2"></i>
                    Kelola Objek Wisata
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.electronic_ticket.index') ? 'active' : '' }}"
                    href="{{ route('admin.electronic_ticket.index') }}">
                    <i class="fa-solid fa-ticket mr-2"></i>
                    Kelola Tiket
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.electronic_ticket.order_ticket') ? 'active' : '' }}"
                    href="{{ route('admin.electronic_ticket.order_ticket') }}">
                    <i class="fa-solid fa-basket-shopping mr-2"></i>
                    Kelola Pesanan Tiket
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.revenue.index') ? 'active' : '' }}"
                    href="{{ route('admin.revenue.index') }}">
                    <i class="fa-solid fa-dollar-sign mr-2"></i>
                    Pendapatan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.visitor.index') ? 'active' : '' }}"
                    href="{{ route('admin.visitor.index') }}">
                    <i class="fa-solid fa-person mr-2"></i>
                    Pengunjung
                </a>
            </li>

            {{-- <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.manage_admin.index') ? 'active' : '' }}"
                    href="{{ route('admin.manage_admin.index') }}">
                    <i data-feather="users" class="w-4 h-4 mr-2"></i>
                    Profil
                </a>
            </li> --}}
        </ul>
    </div>
</nav>
