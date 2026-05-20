<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a href="/" class="navbar-brand">My profile</a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target='#navbarNav'>
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a href="/home" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            </li>
            <li class="nav-item">
                <a href="/project" class="nav-link {{ request()->routeIs('project.index') ? 'active' : '' }}">Projects</a>
            </li>
            <li class="nav-item">
                <a href="/about" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            </li>
            <li class="nav-item">
                <a href="/contact" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </li>
            <li class="nav-item">
                <a href="/auth" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Admin</a>
            </li>
            </ul>
        </div>
    </div>
</nav>
