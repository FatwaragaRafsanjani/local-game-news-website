{{-- ===================================================== --}}
{{-- NAVBAR --}}
{{-- ===================================================== --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">

        {{-- ========================= --}}
        {{-- Logo / Brand --}}
        {{-- ========================= --}}
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('front/img/logo.png') }}" alt="Logo" class="logo-navbar">
            MainID
        </a>

        {{-- ========================= --}}
        {{-- Button Toggle (Mobile View) --}}
        {{-- ========================= --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- ========================= --}}
        {{-- Menu Navigasi --}}
        {{-- ========================= --}}
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0"> {{-- ms-auto = menu ke kanan --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/articles') }}">Articles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a> {{-- scroll ke section contact --}}
                </li>
            </ul>
        </div>

    </div>
</nav>
