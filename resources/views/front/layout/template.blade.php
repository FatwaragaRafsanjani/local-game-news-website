<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- ========================= --}}
    {{-- META & SEO --}}
    {{-- ========================= --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Raga" />
    <meta name="robots" content="index, follow" />
    @stack('meta-seo')

    {{-- Title --}}
    <title>@yield('title')</title>

    {{-- ========================= --}}
    {{-- FAVICON & ICONS --}}
    {{-- ========================= --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('front/img/favicon.ico') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    {{-- ========================= --}}
    {{-- CSS --}}
    {{-- ========================= --}}
    <link href="{{ asset('front/css/styles.css') }}" rel="stylesheet" />
    <link href="{{ asset('front/css/custom.css') }}" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @stack('css')
</head>

<body>
    {{-- ========================= --}}
    {{-- NAVBAR --}}
    {{-- ========================= --}}
    @include('front.layout.navbar')

    {{-- ========================= --}}
    {{-- CAROUSEL (opsional, hanya ditampilkan bila ada) --}}
    {{-- ========================= --}}
    @include('front.layout.carousel', ['articles' => $carouselArticles])

    {{-- ========================= --}}
    {{-- MAIN CONTENT --}}
    {{-- ========================= --}}
    @yield('content')

    {{-- ========================= --}}
    {{-- FOOTER --}}
    {{-- ========================= --}}
    <footer id="contact" class="py-5 bg-dark text-light">
        <div class="container">
            <div class="row">
                {{-- Kolom 1: About --}}
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">About Us</h5>
                    <p class="small text-muted">
                        MainID adalah portal berita game lokal Indonesia.
                        Kami menghadirkan berita, ulasan, dan kisah developer untuk mendukung
                        karya anak bangsa agar semakin dikenal luas.
                    </p>
                </div>

                {{-- Kolom 2: Navigation --}}
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="/articles" class="text-light text-decoration-none">Articles</a></li>
                        <li><a href="/about" class="text-light text-decoration-none">About</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Social Media --}}
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Ikuti Kami</h5>
                    <div class="d-flex gap-3">
                        <a href="https://instagram.com/yourpage" target="_blank" class="text-light fs-4">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://facebook.com/yourpage" target="_blank" class="text-light fs-4">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://twitter.com/yourpage" target="_blank" class="text-light fs-4">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="https://youtube.com/yourpage" target="_blank" class="text-light fs-4">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="border-light">
            <p class="text-center small mb-0">
                &copy; {{ date('Y') }} Your Website. All Rights Reserved.
            </p>
        </div>
    </footer>

    {{-- ========================= --}}
    {{-- JAVASCRIPT --}}
    {{-- ========================= --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('front/js/scripts.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    @stack('js')

</body>

</html>
