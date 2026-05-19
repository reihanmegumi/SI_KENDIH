<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title', 'SIKENDIH')</title>

    {{-- Font Awesome & Google Fonts --}}
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    {{-- SB Admin 2 CSS --}}
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="/css/tailwind-table.css">

    {{-- Per-page styles (dari @push('styles') di masing-masing blade) --}}
    @stack('styles')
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
            </div>

        </div>

        {{-- Footer --}}
        @include('partials.footer')
    </div>

</div>

{{-- JS: jQuery satu kali saja, dari SB Admin vendor --}}
<script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

{{-- SB Admin 2 JS (sidebar toggle ada di sini) --}}
<script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

{{-- DataTables JS satu kali saja --}}
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

@stack('scripts')
</body>
</html>