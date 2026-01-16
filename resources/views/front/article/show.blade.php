@extends('front.layout.template')

{{-- TITLE PAGE --}}
@section('title', $article->title . ' - Website Berita Game Lokal')

{{-- CONTENT --}}
@section('content')
    <div class="container">
        <div class="row">

            {{-- MAIN CONTENT (Artikel) --}}
            <div class="col-lg-8" data-aos="fade-in">
                <div class="card mb-4 shadow">

                    {{-- Gambar Utama Artikel --}}
                    <a href="{{ url('p/' . $article->slug) }}">
                        <img class="card-img-top single-img" src="{{ asset('storage/back/' . $article->img) }}"
                            alt="{{ $article->title }}" />
                    </a>

                    <div class="card-body">
                        {{-- Info meta artikel --}}
                        <div class="small text-muted">
                            <span class="mt-2">{{ $article->created_at->format('d M Y') }}</span>
                            <span class="mt-2">
                                | {{ $article->User->name }} |
                                <a href="{{ url('category/' . $article->Category->slug) }}">
                                    {{ $article->Category->name }}
                                </a>
                            </span>
                            <span class="mt-2">{{ $article->views }}x</span>
                        </div>

                        {{-- Judul Artikel --}}
                        <h1 class="card-title">{{ $article->title }}</h1>

                        {{-- Konten Artikel (proses supaya img responsive) --}}
                        <div class="card-text" style="text-align: justify;">
                            @php
                                $processedDesc = str_replace(
                                    '<img',
                                    '<img style="max-width:100%; height:auto; display:block; margin:10px 0;"',
                                    $article->desc,
                                );
                                echo $processedDesc;
                            @endphp
                        </div>

                        {{-- TOMBOL SHARE --}}
                        <div class="mt-4 d-flex gap-2">
                            {{-- Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-facebook"></i>
                            </a>

                            {{-- WhatsApp --}}
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
                                target="_blank" class="btn btn-success btn-sm">
                                <i class="bi bi-whatsapp"></i>
                            </a>

                            {{-- Twitter / X --}}
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}"
                                target="_blank" class="btn btn-dark btn-sm">
                                <i class="bi bi-x"></i>
                            </a>

                            {{-- Copy Link --}}
                            <button
                                onclick="navigator.clipboard.writeText('{{ url()->current() }}'); alert('Link copied!');"
                                class="btn btn-secondary btn-sm">
                                <i class="bi bi-link-45deg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SIDE WIDGETS --}}
            @include('front.layout.side-widget')

        </div>
    </div>
@endsection
