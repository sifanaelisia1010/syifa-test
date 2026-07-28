<?php

use App\Http\Controllers\KontenController;
use Illuminate\Support\Facades\Route;

// 1. Rute utama mengarah ke KontenController
Route::get('/', [KontenController::class, 'index'])->name('konten');

// 2. Rute /hello mengarah ke view konten.hello
Route::get('/hello', function () {
    return view('konten.hello');
})->name('hello');

// 3. Rute /greet dengan 3 parameter
Route::get('/greet/{nama}/{kelas}/{umur}', function ($nama, $kelas, $umur) {
    return "Helo $nama dari kelas $kelas, saya berumur $umur tahun";
})->name('greet');

// 4. Rute Fallback (Sudah diperbaiki)
Route::fallback(function () {
    return redirect()->route('konten');
});
