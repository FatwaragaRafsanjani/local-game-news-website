<!doctype html>
<html lang="en">

<head>
    {{-- META & KONFIGURASI UMUM --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.104.2">
    <meta name="robots" content="noindex, nofollow" />

    {{-- Judul halaman, dinamis dari @section('title') --}}
    <title>@yield('title')</title>

    {{-- Bootstrap canonical link --}}
    <link rel="canonical" href="https://getbootstrap.com/docs/5.2/examples/dashboard/">

    {{-- CSS GLOBAL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('back/css/custom.css') }}">

    {{-- ICONS & FAVICON --}}
    <link rel="apple-touch-icon" href="/docs/5.2/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="/docs/5.2/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="/docs/5.2/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
    <link rel="manifest" href="/docs/5.2/assets/img/favicons/manifest.json">
    <link rel="mask-icon" href="/docs/5.2/assets/img/favicons/safari-pinned-tab.svg" color="#712cf9">
    <link rel="icon" href="/docs/5.2/assets/img/favicons/favicon.ico">
    <meta name="theme-color" content="#712cf9">

    {{-- CSS DASHBOARD & DINAMIS --}}
    <link href="{{ asset('back/css/dashboard.css') }}" rel="stylesheet">

    {{-- CSS tambahan per halaman (stack css) --}}
    @stack('css')
</head>

<body>

    {{-- NAVBAR (TOP HEADER) --}}
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6" href="#">
            <small>Welcome {{ auth()->user()->name }}</small>
        </a>

        {{-- Button toggle sidebar (untuk tampilan mobile) --}}
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Right side menu --}}
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <a class="nav-link px-3" href="#"></a> {{-- Bisa diganti dengan route logout --}}
            </div>
        </div>
    </header>

    {{-- MAIN LAYOUT: SIDEBAR + BODY --}}
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar (include dari file terpisah) --}}
            @include('back.layout.sidebar')

            {{-- Body konten utama --}}
            @yield('body')

            {{-- Footer bisa ditambahkan di sini --}}
        </div>
    </div>

    {{-- JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>

    {{-- Feather Icons --}}
    <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"
        integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous">
    </script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"
        integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous">
    </script>

    {{-- Custom JS untuk dashboard --}}
    <script src="{{ asset('back/js/dashboard.js') }}"></script>

    {{-- JS tambahan per halaman (stack js) --}}
    @stack('js')
</body>

</html>
