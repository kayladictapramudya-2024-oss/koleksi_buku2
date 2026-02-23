<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PdfController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

// Auth routes
Auth::routes();
Route::get('auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirect']);
Route::get('auth/google/callback', [App\Http\Controllers\Auth\GoogleController::class, 'callback']);

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Home
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Route yang harus login
Route::middleware(['auth'])->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('buku', BukuController::class);
});

// Route khusus admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Jika ada route khusus admin bisa ditaruh di sini
});
Route::get('/verifikasi-otp', [App\Http\Controllers\Auth\OtpController::class, 'index']);
Route::post('/verifikasi-otp', [App\Http\Controllers\Auth\OtpController::class, 'verify']);
Route::get('/pdf/sertifikat', [PdfController::class, 'sertifikat']);
Route::get('/pdf/surat', [PdfController::class, 'surat']);
