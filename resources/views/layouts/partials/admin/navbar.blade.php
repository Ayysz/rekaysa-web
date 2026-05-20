<nav class="navbar navbar-expand-lg navbar-dark bg-warning fixed-top shadow-sm px-3">
    {{-- <div class="container"> --}}
        <a href="{{ route('admin.index') }}" class="navbar-brand">
            <img src="{{ asset('img/logo.png') }}" height="50" alt="Logo SI Unpam"/>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target='#navbarNav'>
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.index') }}" class="nav-link {{ request()->is('admin/project') ? 'active' : '' }}">Projects</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">Logout</a>
                </li>
            </ul>
        </div>
    {{-- </div> --}}
</nav>
