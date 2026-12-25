<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\LanguageTestController as AdminLanguageTestController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageTestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal-tes', [LanguageTestController::class, 'index'])->name('jadwal-tes');
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/program', [PageController::class, 'program'])->name('program');
Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('jadwal-tes', AdminLanguageTestController::class)->except('show');
    Route::resource('berita', AdminPostController::class)->except('show')->parameters(['berita' => 'post']);
    Route::resource('program-studi', AdminStudyProgramController::class)->except('show');
    Route::resource('fasilitas', AdminFacilityController::class)->except('show')->parameters(['fasilitas' => 'fasilita']);
    Route::get('profil', [AdminProfileController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [AdminProfileController::class, 'update'])->name('profil.update');
});
