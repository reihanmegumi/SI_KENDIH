<ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home.index') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('assets/img/logo-kpu.png') }}" alt="Logo KPU" style="width:38px;height:auto;">
        </div>
        <div class="sidebar-brand-text mx-3">SIKENDIH</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">PERUBAHAN</div>

    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('alldpa.index') }}">
            <i class="fas fa-fw fa-caret-right"></i>
            <span>ALLDPA</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('dpa.index') }}">
            <i class="fas fa-fw fa-caret-right"></i>
            <span>DPA</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('ubh.index') }}">
            <i class="fas fa-fw fa-caret-right"></i>
            <span>UBH</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">PEMILIH BARU</div>

    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('pemilihbaru.index') }}">
            <i class="fas fa-fw fa-user-plus"></i>
            <span>DATA PEMILIH BARU</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('pemilihvalidasi.index') }}">
            <i class="fas fa-fw fa-check-circle"></i>
            <span>DATA VALIDASI</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">SPLIT DATA</div>

    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('gandanik.index') }}">
            <i class="fas fa-fw fa-id-card"></i>
            <span>GANDA NIK</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('gandankknm.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>GANDA NKKNM</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link py-2" href="{{ route('gandankktgl.index') }}">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>GANDA NKKTGL</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

</ul>