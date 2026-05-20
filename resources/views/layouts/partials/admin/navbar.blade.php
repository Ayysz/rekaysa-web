<nav class="navbar navbar-expand-lg navbar-dark bg-warning fixed-top shadow-sm px-3">
    {{-- <div class="container"> --}}
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            <img src="{{ asset('img/logo.png') }}" height="50" alt="Logo SI Unpam"/>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target='#navbarNav'>
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboards</a>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li class="dropdown-item-text text-muted">
                            <small>{{ Auth::user()->email }}</small>
                        </li>
                        <li><a href="{{ route('admin.auth.logout') }}" class="dropdown-item">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    {{-- </div> --}}
</nav>
