<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::resource('buku', App\Http\Controllers\BukuController::class);
    Route::resource('transaksi', App\Http\Controllers\TransaksiController::class);
    Route::resource('anggota', App\Http\Controllers\UserController::class);
});
