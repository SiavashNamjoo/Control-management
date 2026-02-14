<header class="admin-navbar">
    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
    <div class="navbar-actions">
        <span class="user-name">{{ auth()->user()?->name }}</span>
        <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>
