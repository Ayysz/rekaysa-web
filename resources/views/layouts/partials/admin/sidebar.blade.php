<div class="sidebar shadow-sm">
    <h5 class="text-center text-white py-3">Admin Menu</h5>
    <a class="text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="text-white {{ request()->routeIs('admin.project.index') ? 'active' : '' }}" href="{{ route('admin.project.index') }}">Project</a>
    <a class="text-white {{ request()->routeIs('admin.user.index') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">User</a>
</div>
