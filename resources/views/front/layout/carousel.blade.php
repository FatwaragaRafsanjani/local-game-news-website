{{-- ===================================================== --}}
{{-- CAROUSEL HOME (KHUSUS HALAMAN BERANDA) --}}
{{-- ===================================================== --}}
@if (isset($carouselArticles) && $carouselArticles->count() > 0 && Route::is('home'))
    @once
        <div class="container-fluid p-0 mt-0 mb-4 carousel-wrapper">
            <div id="carouselHome" class="carousel slide carousel-home" data-bs-ride="carousel">

                {{-- Indicator --}}
                <div class="carousel-indicators">
                    @foreach ($carouselArticles as $key => $article)
                        <button type="button" data-bs-target="#carouselHome" data-bs-slide-to="{{ $key }}"
                            class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $key + 1 }}">
                        </button>
                    @endforeach
                </div>

                {{-- Carousel Items --}}
                <div class="carousel-inner">
                    @foreach ($carouselArticles as $index => $article)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <a href="{{ url('p/' . $article->slug) }}">
                                <img src="{{ asset('storage/back/' . $article->img) }}"
                                     class="d-block w-100 carousel-img"
                                     alt="{{ $article->title }}">
                                <div class="carousel-caption">
                                    <h1 title="{{ $article->title }}">
                                        {{ \Illuminate\Support\Str::limit($article->title, 90, '...') }}
                                    </h1>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Navigasi --}}
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselHome" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselHome" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

            </div>
        </div>
    @endonce
@endif

{{-- ===================================================== --}}
{{-- CAROUSEL HALAMAN LAINNYA --}}
{{-- ===================================================== --}}
@if (isset($carouselArticles) && $carouselArticles->count() > 0 && !Route::is('home'))
    @once
        <div class="container p-0 my-4 carousel-wrapper">
            <div id="carouselDefault" class="carousel slide carousel-default rounded shadow" data-bs-ride="carousel">

                {{-- Indicator --}}
                <div class="carousel-indicators">
                    @foreach ($carouselArticles as $key => $article)
                        <button type="button" data-bs-target="#carouselDefault" data-bs-slide-to="{{ $key }}"
                            class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $key + 1 }}">
                        </button>
                    @endforeach
                </div>

                {{-- Carousel Items --}}
                <div class="carousel-inner">
                    @foreach ($carouselArticles as $index => $article)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <a href="{{ url('p/' . $article->slug) }}">
                                <img src="{{ asset('storage/back/' . $article->img) }}"
                                     class="d-block w-100 carousel-img"
                                     alt="{{ $article->title }}">
                                <div class="carousel-caption">
                                    <h3 title="{{ $article->title }}">
                                        {{ \Illuminate\Support\Str::limit($article->title, 90, '...') }}
                                    </h3>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Navigasi --}}
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDefault" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselDefault" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

            </div>
        </div>
    @endonce
@endif
