<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/' . config('admin.path', 'admin'));
});

// Laravel's auth middleware expects a route named 'login' for unauthenticated redirects
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
