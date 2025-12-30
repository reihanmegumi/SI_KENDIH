<ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SIKENDIH</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('layout') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    {{-- SPLIT DATA --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#splitData">
            <i class="fas fa-fw fa-wrench"></i>
            <span>PERUBAHAN</span>
        </a>
        <div id="splitData" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="#">ALLDPA</a>
                <a class="collapse-item" href="#">DPA</a>
                <a class="collapse-item" href="#">UBH</a>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#splitData">
            <i class="fas fa-fw fa-wrench"></i>
            <span>XLS</span>
        </a>
        <div id="splitData" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="#"></a>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#splitData">
            <i class="fas fa-fw fa-wrench"></i>
            <span>SPLIT DATA</span>
        </a>
        <div id="splitData" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('alldpa.index') }}">GANDA NIK</a>
            </div>
        </div>
    </li>

</ul>
