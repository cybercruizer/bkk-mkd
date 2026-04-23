<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    
    <div class="app-brand demo py-3 mt-5">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bolder ms-2">Job Board</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        @if(auth()->user()->role === 'company')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Manajemen Lowongan</span>
            </li>
            <li class="menu-item {{ request()->routeIs('jobs.create') ? 'active' : '' }}">
                <a href="{{ route('jobs.create') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-plus-circle"></i>
                    <div>Posting Lowongan</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('company.jobs.index') ? 'active' : '' }}">
                <a href="{{ route('company.jobs.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-list-ul"></i>
                    <div>Daftar Lowongan</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('applications.index') ? 'active' : '' }}">
                <a href="{{ route('applications.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-voice"></i>
                    <div>Pelamar</div>
                </a>
            </li>
        @endif

        @if(auth()->user()->role === 'user')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Pencarian Kerja</span>
            </li>
            <li class="menu-item {{ request()->routeIs('jobs.index') ? 'active' : '' }}">
                <a href="{{ route('jobs.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-search"></i>
                    <div>Cari Lowongan</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('my-applications') ? 'active' : '' }}">
                <a href="{{ route('my-applications') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-briefcase"></i>
                    <div>Lamaran Saya</div>
                </a>
            </li>
        @endif

        <!-- Logout -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Akun</span>
        </li>
        <li class="menu-item">
            <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="menu-link text-danger">
                <i class="menu-icon tf-icons bx bx-power-off"></i>
                <div>Keluar</div>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
</aside>
