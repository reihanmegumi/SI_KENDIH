<ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">

  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home.index') }}">
    <div class="sidebar-brand-icon">
        <img 
            src="{{ asset('assets/img/logo-kpu.png') }}" 
            alt="Logo KPU"
            style="width:38px;height:auto;"
        >
    </div>
    <div class="sidebar-brand-text mx-3">
        SIKENDIH
    </div>
</a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    {{-- PERUBAHAN --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#Perubahan"
            aria-expanded="true" aria-controls="Perubahan">
            <i class="fas fa-fw fa-wrench"></i>
            <span>PERUBAHAN</span>
        </a>
        <div id="Perubahan" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('alldpa.index') }}">ALLDPA</a>
                <a class="collapse-item" href="{{ route('dpa.index') }}">DPA</a>
                <a class="collapse-item" href="{{ route('ubh.index') }}">UBH</a>
            </div>
        </div>
    </li>
    {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#xls"
             aria-expanded="true" aria-controls="xls">
            <i class="fas fa-fw fa-file-excel"></i>
            <span>XLS</span>
        </a>
        <div id="xls" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="#">REKAP-TPS</a>
                <a class="collapse-item" href="#">REKAP-DESA</a>
                <a class="collapse-item" href="#">RIWAYAT</a>
            </div>
        </div>
    </li> --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#splitData">
            <i class="fas fa-fw fa-columns"></i>
            <span>SPLIT DATA</span>
        </a>
        <div id="splitData" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('gandanik.index') }}">GANDA NIK</a>
                <a class="collapse-item" href="{{ route('gandankknm.index') }}">GANDA NKKNM</a>
                <a class="collapse-item" href="{{ route('gandankktgl.index') }}">GANDA NKKTGL</a>
            </div>
        </div>
    </li>

</ul>
