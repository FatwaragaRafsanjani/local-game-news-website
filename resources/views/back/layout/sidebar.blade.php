{{-- ============================ --}}
{{-- SIDEBAR MENU (ADMIN DASHBOARD) --}}
{{-- ============================ --}}

<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3 sidebar-sticky">
        <ul class="nav flex-column">

            {{-- Link Dashboard --}}
            <li class="nav-item">
                <a class="nav-link {{ (request()->is('dashboard')) ? 'active' : '' }}" aria-current="page" href="{{ url('dashboard') }}">
                    <span data-feather="home" class="align-text-bottom"></span>
                    Dashboard
                </a>
            </li>

            {{-- Link Articles --}}
            <li class="nav-item">
                <a class="nav-link {{ (request()->is('article')) ? 'active' : '' }}" href="{{ url('article') }}">
                    <span data-feather="file" class="align-text-bottom"></span>
                    Articles
                </a>
            </li>

            {{-- Link Categories (khusus admin role=1) --}}
            @if (auth()->user()->role == 1)
                <li class="nav-item">
                    <a class="nav-link {{ (request()->is('categories')) ? 'active' : '' }}" href="{{ url('categories') }}">
                        <span data-feather="grid" class="align-text-bottom"></span>
                        Categories
                    </a>
                </li>
            @endif

            {{-- Link Users --}}
            <li class="nav-item">
                <a class="nav-link {{ (request()->is('users')) ? 'active' : '' }}" href="{{ url('users') }}">
                    <span data-feather="users" class="align-text-bottom"></span>
                    Users
                </a>
            </li>

            {{-- Logout Button --}}
            <li class="nav-item">
                {{-- Form hidden untuk proses logout --}}
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

                {{-- Trigger Logout --}}
                <a class="nav-link" href="{{ route('logout') }}"
                   onclick="event.preventDefault();
                                 document.getElementById('logout-form').submit();">
                    <span data-feather="log-out" class="align-text-bottom"></span>
                    Logout
                </a>
            </li>

        </ul>
    </div>
</nav>
