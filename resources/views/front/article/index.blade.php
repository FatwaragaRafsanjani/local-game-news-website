@extends('front.layout.template')

@php
    use Illuminate\Support\Str;
@endphp

{{-- ===================================================== --}}
{{-- META SEO --}}
{{-- ===================================================== --}}
@push('meta-seo')
    <meta name="description" content="Kumpulan artikel terbaru di Website Berita Game Lokal">
    <meta name="keywords" content="mainid, berita game, game lokal, review game">
    <meta property="og:title" content="Website Berita Game Lokal - MainID">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Website Berita Game Lokal">
    <meta property="og:description" content="Website Berita Game Yang Membahas Seputar Game Buatan Anak Bangsa">
    <meta property="og:image" content="{{ asset('front/img/logo.png') }}">
@endpush

{{-- ===================================================== --}}
{{-- TITLE PAGE --}}
{{-- ===================================================== --}}
@section('title', 'Artikel Website Berita - MainID')

{{-- ===================================================== --}}
{{-- CONTENT --}}
{{-- ===================================================== --}}
@section('content')
    <div class="container">

        {{-- ===================== --}}
        {{-- FORM SEARCH --}}
        {{-- ===================== --}}
        <div>
            <form action="{{ route('search') }}" method="GET">
                <div class="input-group mb-3">
                    <input class="form-control" type="text" name="keyword" placeholder="Search Articles..." />
                    <button class="btn btn-primary" id="button-search" type="submit">Search</button>
                </div>
            </form>
        </div>

        {{-- ===================== --}}
        {{-- INFO KEYWORD JIKA SEARCH --}}
        {{-- ===================== --}}
        @if ($keyword)
            <p>Showing articles with keyword : <b>{{ $keyword }}</b></p>
        @endif

        {{-- ===================== --}}
        {{-- LIST ARTICLES --}}
        {{-- ===================== --}}
        <div class="row">
            @forelse ($articles as $item)
                <div class="col-12 col-md-4 mb-4" data-aos="fade-up">
                    <div class="card shadow d-flex flex-column h-100">

                        {{-- Gambar Artikel --}}
                        <a href="{{ url('p/' . $item->slug) }}">
                            <img class="card-img-top post-img" src="{{ asset('storage/back/' . $item->img) }}"
                                alt="{{ $item->title }}" />
                        </a>

                        <div class="card-body d-flex flex-column">

                            {{-- Info meta artikel --}}
                            <div class="small text-muted">
                                {{ $item->created_at->format('d M Y') }} |
                                {{ $item->User->name }} |
                                <a href="{{ url('category/' . $item->Category->slug) }}">
                                    {{ $item->Category->name }}
                                </a>
                            </div>

                            {{-- Judul Artikel --}}
                            <h2 class="card-title h4">
                                {{ Str::limit($item->title, 30, '...') }}
                            </h2>

                            {{-- Deskripsi Artikel (dibersihkan dari tag HTML) --}}
                            <p class="card-text" style="text-align: justify;">
                                @php
                                    $cleanDesc = html_entity_decode(strip_tags($item->desc));
                                    $cleanDesc = str_replace(['&nbsp;', '&amp;'], ' ', $cleanDesc);
                                    $cleanDesc = preg_replace('/\s+/', ' ', $cleanDesc);
                                @endphp
                                {{ Str::limit($cleanDesc, 185, '...') }}
                            </p>

                            {{-- Tombol Read More --}}
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <a class="btn btn-primary" href="{{ url('p/' . $item->slug) }}">
                                    Read more →
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <h3>Not Found</h3>
            @endforelse
        </div>

        {{-- ===================== --}}
        {{-- PAGINATION --}}
        {{-- ===================== --}}
        {{ $articles->onEachSide(0)->links() }}
    </div>
@endsection
