<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/pcr', function () {
//     return 'Selamat Datang di Website Kampus PCR!';
// });

// Route::get('/mahasiswa', function () {
//     return 'Halo Mahasiswa';
// })->name('mahasiswa.show');

// Route::get('/nama/{andrew}', function ($param1) {
//     return 'Nama saya: '.$param1;
// });

// Route::get('/nim/{param1?}', function ($param1 = 2455301026) {
//     return 'NIM saya: '.$param1;
// });

// Route::get('/about', function () {
//     return view('halaman-about');
// });

// Route::get('/mahasiswa/{param1}',[MahasiswaController::class,'show']);
// Route::get('/profile',[PegawaiController::class,'index']);






Route::get('/home', [HomeController::class, 'index'])->name('home.index');
Route::post('/home/signup', [HomeController::class, 'signup'])->name('home.signup');
Route::get('/auth', [AuthController::class, 'index'])->name('auth.index');;
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('auth.register.show');
Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');

Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/go/{tujuan}', [HomeController::class, 'redirectTo'])->name('go');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
