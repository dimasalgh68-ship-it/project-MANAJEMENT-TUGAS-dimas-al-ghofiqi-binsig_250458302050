<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('login') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="sidebar-brand-text mx-3">M-TUGAS <sup></sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ $menuDashboard ?? '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

   


    <!-- Divider -->
    <hr class="sidebar-divider">

    @if(strtolower(Auth::user()->jabatan) == 'admin')
        <!-- Heading -->
        <div class="sidebar-heading">
            MENU ADMIN
        </div>

        <!-- Nav Item - Users -->
        <li class="nav-item {{ isset($menuAdminUser) ? $menuAdminUser : '' }}">
            <a class="nav-link" href="{{ route('user.index') }}">
                <i class="fas fa-user"></i>
                <span>Data User</span>
            </a>
        </li>

        <!-- Nav Item - Tugas -->
        <li class="nav-item {{ isset($menuAdminTugas) ? $menuAdminTugas : '' }}">
            <a class="nav-link" href="{{ route('tugas.index') }}">
                <i class="fas fa-tasks"></i>
                <span>Data Tugas</span>
            </a>
        </li>
    @else
        <!-- Heading -->
        <div class="sidebar-heading">
            MENU KARYAWAN
        </div>

        <!-- Nav Item - My Tugas -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="fas fa-tasks"></i>
                <span>Tugas Saya</span>
            </a>
        </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider">




    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
