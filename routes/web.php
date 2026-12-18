<?php

use App\Http\Controllers\{AuthController, CrudController, SiteController};
use Illuminate\Support\Facades\Route;

// ===== Guest =====
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profil')->name('profil');
    Route::get('/fasilitas', 'fasilitas')->name('fasilitas');
    Route::get('/prestasi', 'prestasi')->name('prestasi');
    Route::get('/ekstrakurikuler', 'ekskul')->name('ekskul');
    Route::get('/berita', 'berita')->name('berita');
    Route::get('/berita/{berita}', 'beritaShow')->name('berita.show');
    Route::get('/pengumuman', 'pengumuman')->name('pengumuman');
    Route::get('/galeri', 'galeri')->name('galeri');
    Route::get('/alumni', 'alumni')->name('alumni');
    Route::get('/pendaftaran', 'pendaftaran')->name('pendaftaran');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::post('/kontak', 'kontakKirim')->name('kontak.kirim');
});

// ===== Autentikasi =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== Admin =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::controller(CrudController::class)->group(function () {
        Route::get('{r}', 'index')->name('index');
        Route::get('{r}/create', 'create')->name('create');
        Route::post('{r}', 'store')->name('store');
        Route::get('{r}/{id}/edit', 'edit')->name('edit');
        Route::put('{r}/{id}', 'update')->name('update');
        Route::delete('{r}/{id}', 'destroy')->name('destroy');
    });
});
