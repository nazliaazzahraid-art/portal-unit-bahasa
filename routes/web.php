<?php

use App\Http\Controllers\LanguageTestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jadwal-tes', [LanguageTestController::class, 'index'])->name('jadwal-tes');
