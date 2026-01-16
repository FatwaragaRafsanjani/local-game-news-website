<div class="col-lg-4" data-aos="fade-left">
    
    {{-- SEARCH WIDGET --}}
    <div class="card mb-4 shadow">
        <div class="card-header">Search</div>
        <div class="card-body">
            <form action="{{ route('search') }}" method="GET">
                <div class="input-group">
                    <input class="form-control" type="text" name="keyword" placeholder="Search Articles..." />
                    <button class="btn btn-primary" id="button-search" type="submit">Search</button>
                </div>
            </form>
        </div>
    </div>

    {{-- CATEGORIES WIDGET --}}
    <div class="card mb-4 shadow">
        <div class="card-header">Categories</div>
        <div class="card-body">
            <div>
                @foreach ($categories as $item)
                    <span>
                        <a href="{{ url('category/' . $item->slug) }}"
                            class="bg-primary badge text-white unstyle-category">
                            {{ $item->name }}
                        </a>
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- POPULAR POSTS WIDGET --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-bold">Popular Post</div>
        <div class="card-body">
            @foreach ($popular_post as $item)
                <div class="card mb-3 shadow-sm border">
                    <div class="row g-0">

                        {{-- Thumbnail --}}
                        <div class="col-md-4">
                            <img src="{{ asset('storage/back/' . $item->img) }}" alt="{{ $item->title }}"
                                class="img-fluid rounded-start" style="height: 90px; width: 100%; object-fit: cover;">
                        </div>

                        {{-- Judul --}}
                        <div class="col-md-8 d-flex align-items-center">
                            <div class="card-body py-2">
                                <p class="card-title mb-0">
                                    <a href="{{ url('p/' . $item->slug) }}"
                                        class="text-decoration-none text-dark fw-semibold">
                                        {{ $item->title }}
                                    </a>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
