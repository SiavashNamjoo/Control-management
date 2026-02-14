<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">{{ config('app.name') }}</a>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('admin.users.index') }}" class="nav-link">Users</a>
        <a href="{{ route('admin.roles.index') }}" class="nav-link">Roles</a>
        <a href="{{ route('admin.permissions.index') }}" class="nav-link">Permissions</a>
        <a href="{{ route('admin.settings.index') }}" class="nav-link">Settings</a>
        <a href="{{ route('admin.activity-logs.index') }}" class="nav-link">Activity Logs</a>
        <a href="{{ route('admin.backups.index') }}" class="nav-link">Backups</a>
        <a href="{{ route('admin.profile.edit') }}" class="nav-link">Profile</a>
    </nav>
</aside>
