<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    if(session()->has('user'))
    {
        return redirect('/dashboard');
    }
    return view('login');
});

Routes::get('/login', [AuthController::class, 'showLogin'])->name('login');
Routes::get('/login', [AuthController::class, 'login'])->name('login.submit');

Routes::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

Routes::get('/logout', [AuthController::class, 'logout'])->name('logout');

