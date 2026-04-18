<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::get('/home', function () {
    return redirect('/admin');
});
// Panel admin
Route::get('/home', [AdminController::class, 'index'])
    ->name('admin.index.home')
    ->middleware('auth');

Route::get('/admin', [AdminController::class, 'index'])
    ->name('admin.index')
    ->middleware('auth');

// CRUD Películas (protegido)
Route::resource('peliculas', PeliculaController::class)
    ->middleware('auth');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
