@extends('front.layout.template')

{{-- ===================================================== --}}
{{-- META SEO --}}
{{-- ===================================================== --}}
@push('meta-seo')
    <meta name="description" content="About Website Berita Game Yang Membahas Seputar Game Buatan Anak Bangsa">
    <meta name="keywords" content="about mainid, tentang main id, apa mainid">
    <meta property="og:title" content="About Website Berita Game Lokal - MainID">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Website Berita Game Lokal">
    <meta property="og:description" content="About Website Berita Game Yang Membahas Seputar Game Buatan Anak Bangsa">
    <meta property="og:image" content="{{ asset('front/img/logo.png') }}">
@endpush

{{-- ===================================================== --}}
{{-- TITLE --}}
{{-- ===================================================== --}}
@section('title', 'About Website Berita - MainID')

{{-- ===================================================== --}}
{{-- CONTENT --}}
{{-- ===================================================== --}}
@section('content')
    <div class="container">
        <div class="row">

            {{-- ===================================================== --}}
            {{-- MAIN CONTENT (ABOUT PAGE) --}}
            {{-- ===================================================== --}}
            <div class="col-lg-8" data-aos="fade-in">
                <div class="card mb-4 shadow">

                    {{-- IMAGE --}}
                    <a href="{{ asset('front/img/favicon.ico') }}">
                        <img class="card-img-top featured-img" src="{{ asset('front/img/about.png') }}"
                            alt="About Website Berita Game Lokal" />
                    </a>

                    {{-- BODY --}}
                    <div class="card-body" style="text-align: justify;">
                        {{-- META DATE --}}
                        <div class="small text-muted">{{ date('d/m/Y') }}</div>

                        {{-- TITLE --}}
                        <h2 class="card-title">About Website Berita Game Lokal</h2>

                        {{-- PARAGRAPHS --}}
                        <p>
                            MainID adalah website berita yang fokus membahas game buatan anak bangsa. Kami percaya setiap
                            game lokal lahir dari semangat, kreativitas, dan kerja keras yang tak kalah dengan karya
                            internasional. Sayangnya, masih banyak karya yang belum mendapat sorotan luas. Karena itu,
                            MainID hadir untuk memberi ruang bagi para kreator agar lebih dikenal sekaligus menjadi jembatan
                            antara gamer, pembaca, dan developer.
                        </p>

                        <p>
                            Di sini Anda bisa menemukan berita terbaru, ulasan pengalaman bermain, hingga kisah inspiratif
                            di balik layar para developer Indonesia. Nama MainID diambil dari kata berMAIN dan singkatan ID
                            (Indonesia). Dalam bahasa Inggris, MainID juga bisa dimaknai sebagai "akun utama" — mencerminkan
                            misi kami menjadikan game lokal sebagai pilihan utama yang layak dimainkan dan didukung.
                        </p>

                        <p>
                            Lebih dari sekadar portal berita, MainID ingin memperkuat ekosistem game Indonesia dan
                            mendekatkan gamer dengan karya lokal. Harapan kami sederhana: semakin banyak yang mengenal
                            potensi besar industri game Indonesia, semakin besar pula dukungan yang akan lahir. Ikuti MainID
                            di media sosial untuk kabar terbaru dan bergabunglah bersama komunitas yang bangga dengan karya
                            anak bangsa.
                        </p>

                        {{-- SOCIAL MEDIA LIST --}}
                        <h4>Ikuti Akun Sosial Media MainID :</h4>
                        <ul class="list-unstyled">
                            <li>
                                <a href="https://youtube.com" target="_blank">
                                    <i class="fab fa-youtube"></i> Youtube
                                </a>
                            </li>
                            <li>
                                <a href="https://facebook.com" target="_blank">
                                    <i class="fab fa-facebook"></i> Facebook
                                </a>
                            </li>
                            <li>
                                <a href="https://instagram.com" target="_blank">
                                    <i class="fab fa-instagram"></i> Instagram
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- ===================================================== --}}
            {{-- SIDE WIDGET --}}
            {{-- ===================================================== --}}
            @include('front.layout.side-widget')

        </div>
    </div>
@endsection
