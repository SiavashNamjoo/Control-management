<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-panel">
    <div class="admin-wrapper">
        @include('layouts.components.sidebar')
        <main class="admin-main">
            @include('layouts.components.navbar')
            <div class="admin-content">
                @include('layouts.components.alert')
                @yield('content')
            </div>
            @include('layouts.components.footer')
        </main>
    </div>
    @include('layouts.partials.scripts')
</body>
</html>
