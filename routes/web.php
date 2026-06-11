<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD

Route::get('/', function () {
    return view('welcome');
});
=======
use App\Http\Controllers\StaffController;

Route::get('/', function () {
    return view('layouts.home');
});

Route::get('/home', function () {
    return view('layouts.home');
});

Route::get('/about', function () {
    return view('layouts.about');
});

Route::get('/login', function () {
    return view('layouts.login');
})->name('login');

Route::resource('staff', StaffController::class);
>>>>>>> d1bf440c3fb55a2377bf6e682006a3f58219c7e2
