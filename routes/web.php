<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController; // Tambahkan baris ini untuk memanggil UserController

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Route untuk Home / Dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route Resource untuk fitur CRUD Users (menangani users.index, create, store, dll)
Route::resource('users', UserController::class);