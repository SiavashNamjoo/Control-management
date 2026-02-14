<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/' . config('admin.path', 'admin'));
});
