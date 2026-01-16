@extends('front.layout.template')

@php
    use Illuminate\Support\Str;
@endphp

{{-- ===================================================== --}}
{{-- META SEO --}}
{{-- ===================================================== --}}
@push('meta-seo')
    <meta name="description" content="Website Berita Game Yang Membahas Seputar Game Buatan Anak Bangsa">
    <meta name="keywords" content="mainid, main id, id main, idmain">
    <meta property="og:title" content="Website Berita Game Lokal - MainID">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Website Berita Game Lokal">
    <meta property="og:description" content="Website Berita Game Yang Membahas Seputar Game Buatan Anak Bangsa">
    <meta property="og:image" content="{{ asset('front/img/logo.png') }}">
@endpush

{{-- ===================================================== --}}
{{-- TITLE --}}
{{-- ===================================================== --}}
@section('title', 'Website Berita Game Indonesia - MainID')

{{-- ===================================================== --}}
{{-- CONTENT --}}
{{-- ===================================================== --}}
@section('content')
    <div class="container">
        <div class="row">

            {{-- ===================================================== --}}
            {{-- MAIN CONTENT (POSTINGAN TERBARU + LIST ARTIKEL) --}}
            {{-- ===================================================== --}}
            <div class="col-lg-8">

                {{-- ===================================================== --}}
                {{-- POSTINGAN TERBARU (FEATURED POST) --}}
                {{-- ===================================================== --}}
                <div class="card mb-4 shadow" data-aos="fade-in">
                    {{-- Thumbnail --}}
                    <a href="{{ url('p/' . $latest_post->slug) }}">
                        <img class="card-img-top featured-img" src="{{ asset('storage/back/' . $latest_post->img) }}"
                            alt="{{ $latest_post->title }}" />
                    </a>

                    {{-- Konten --}}
                    <div class="card-body">
                        {{-- Info penulis & kategori --}}
                        <div class="small text-muted">
                            {{ $latest_post->created_at->format('d M Y') }}
                            | {{ $latest_post->User->name }} |
                            <a href="{{ url('category/' . $latest_post->Category->slug) }}">
                                {{ $latest_post->Category->name }}
                            </a>
                        </div>

                        {{-- Judul --}}
                        <h2 class="card-title" title="{{ $latest_post->title }}">
                            {{ Str::limit($latest_post->title, 100, '...') }}
                        </h2>

                        {{-- Deskripsi singkat --}}
                        <p class="card-text" style="text-align: justify;">
                            @php
                                $cleanDesc = html_entity_decode(strip_tags($latest_post->desc));
                                $cleanDesc = str_replace(['&nbsp;', '&amp;'], ' ', $cleanDesc);
                            @endphp
                            {{ Str::limit($cleanDesc, 200, '...') }}
                        </p>

                        {{-- Tombol --}}
                        <a class="btn btn-primary" href="{{ url('p/' . $latest_post->slug) }}">
                            Read more →
                        </a>
                    </div>
                </div>

                {{-- ===================================================== --}}
                {{-- LIST ARTIKEL LAINNYA --}}
                {{-- ===================================================== --}}
                <div class="row">
                    @foreach ($articles as $item)
                    {{-- contoh responsif --}}
                        <div class="col-lg-6 mb-4">
                            <div class="card mb-4 shadow d-flex flex-column h-100" data-aos="fade-up">

                                {{-- Thumbnail --}}
                                <a href="{{ url('p/' . $item->slug) }}">
                                    <img class="card-img-top post-img" src="{{ asset('storage/back/' . $item->img) }}"
                                        alt="{{ $item->title }}" />
                                </a>

                                {{-- Konten --}}
                                <div class="card-body d-flex flex-column">
                                    {{-- Info penulis & kategori --}}
                                    <div class="small text-muted">
                                        {{ $item->created_at->format('d M Y') }} | {{ $item->User->name }} |
                                        <a href="{{ url('category/' . $item->Category->slug) }}">
                                            {{ $item->Category->name }}
                                        </a>
                                    </div>

                                    {{-- Judul --}}
                                    <h2 class="card-title h4" title="{{ $item->title }}">
                                        {{ Str::limit($item->title, 100, '...') }}
                                    </h2>

                                    {{-- Deskripsi singkat --}}
                                    <p class="card-text" style="text-align: justify;">
                                        @php
                                            $cleanDesc = html_entity_decode(strip_tags($item->desc));
                                            $cleanDesc = str_replace(['&nbsp;', '&amp;'], ' ', $cleanDesc);
                                            $cleanDesc = preg_replace('/\s+/', ' ', $cleanDesc);
                                        @endphp
                                        {{ Str::limit($cleanDesc, 185, '...') }}
                                    </p>

                                    {{-- Tombol --}}
                                    <a class="btn btn-primary mt-auto" href="{{ url('p/' . $item->slug) }}">
                                        Read more →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ===================================================== --}}
                {{-- PAGINATION --}}
                {{-- ===================================================== --}}
                <div class="pagination justify-content-center my-4">
                    {{ $articles->onEachSide(0)->links() }}
                </div>
            </div>

            {{-- ===================================================== --}}
            {{-- SIDE WIDGET --}}
            {{-- ===================================================== --}}
            @include('front.layout.side-widget')

        </div>
    </div>
@endsection
