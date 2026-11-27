<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/cadastro', 'register')->name('register');
Route::post('/cadastro', RegistrationController::class)->name('register.store');

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::view('/admin', 'admin.index')->middleware('can:acessar-admin')->name('admin.index');

    Route::get('/sair', fn () => to_route('home'));
    Route::post('/sair', [LoginController::class, 'destroy'])->name('logout');
});
