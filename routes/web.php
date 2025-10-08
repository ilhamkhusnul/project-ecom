<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});
route::get('/login', [LoginController::class, 'index'])->name('login');
route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
route::get('/user', [LoginController::class, 'user'])->name('user');
route::get('/product', [LoginController::class, 'product'])->name('product');
route::get('/login2', function() {
    return view('login2');
});
route::get('/login3', function() {
    return view('login3');
});