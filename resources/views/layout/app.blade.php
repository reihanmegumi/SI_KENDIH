<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title', 'SIKENDIH')</title>

    {{-- CSS --}}
    
    <link rel="stylesheet" href="/css/tailwind-table.css">

<!-- DataTables CSS -->
    <link rel="stylesheet"href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

{{-- <style>
.bg-blue-200 {
    background-color: #4a90e2 !important; /* biru sedang */
    
}

/* Warna penanda seluruh baris berbeda */
.bg-yellow-100 {
    background-color: #fff7c2 !important; /* kuning lembut */
}

.tw-bg-red-100 {
    background-color: #f86969fa !important; 
}
/* Efek halus saat hover */
table.dataTable tbody tr:hover {
    background-color: #f2f2f2 !important;
}

/* Biar tidak ditimpa DataTables default */
table.dataTable tbody tr.bg-yellow-100 td,
table.dataTable tbody tr.bg-blue-200 td,
table.dataTable tbody tr.bg-blue-200 td {
    transition: background-color 0.3s ease-in-out;
}

/* Supaya teks tetap terbaca di warna gelap */
table.dataTable td {
    color: #333;
</style> --}}
</head>

<body id="page-top">
<div id="wrapper">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            {{-- Topbar --}}
            @include('partials.topbar')

            {{-- Content --}}
            <div class="container-fluid">
                @yield('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">

                </div>
            </div>

        </div>

        {{-- Footer --}}
        @include('partials.footer')
    </div>

</div>

{{-- JS --}}
<script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

@stack('scripts')
</body>
</html>
