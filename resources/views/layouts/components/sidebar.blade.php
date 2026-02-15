@php
    $logo = null;
    try {
        $logo = app(\App\Services\SettingService::class)->get('logo');
    } catch (\Throwable $e) {
        $logo = null;
    }
@endphp
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            @if($logo && \Illuminate\Support\Facades\Storage::exists($logo))
                <img src="{{ \Illuminate\Support\Facades\Storage::url($logo) }}" alt="{{ config('app.name') }}">
            @else
                {{ config('app.name') }}
            @endif
        </a>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section">
            <div class="sidebar-section-title">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Content</div>
            <a href="{{ route('admin.page-text.index') }}" class="nav-link {{ request()->routeIs('admin.page-text.*') ? 'active' : '' }}">
                Page Text
            </a>
            <a href="{{ route('admin.branding.index') }}" class="nav-link {{ request()->routeIs('admin.branding.*') ? 'active' : '' }}">
                Logo & Colors
            </a>
            <a href="{{ route('admin.banner.index') }}" class="nav-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
                Home Banner
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                Products
            </a>
            <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                Contacts
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Site</div>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                Settings
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Users</div>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                Users
            </a>
            <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                Roles
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                Profile
            </a>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">System</div>
            <a href="{{ route('admin.activity-logs.index') }}" class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                Activity Logs
            </a>
            <a href="{{ route('admin.backups.index') }}" class="nav-link {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}">
                Backups
            </a>
        </div>
    </nav>
</aside>
