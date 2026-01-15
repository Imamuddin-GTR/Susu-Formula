<?php

use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HitungController; 
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SusuController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login']);

Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [UserController::class, 'register']);

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Fitur Lupa Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'verifyEmail'])->name('password.email.verify');
Route::get('/reset-password-custom', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
Route::put('/reset-password-custom', [ForgotPasswordController::class, 'updatePassword'])->name('password.update.custom');


// --- PROTECTED ROUTES (HARUS LOGIN) ---
Route::middleware('auth')->group(function () {
    
    // 1. DASHBOARD
    Route::get('/dashboard', function () {
        $users = User::orderBy('id', 'asc')->get();
        return view('dashboard', compact('users')); 
    })->name('dashboard');

    // 2. DATA SUSU (URUTAN DIPERBAIKI)
    
    // A. Route Resource (WAJIB Ditaruh Paling Atas di kelompok Data Susu)
    // Ini menangani: /datasusu/create, /datasusu/store, /datasusu/{id}/edit
    // Harus di atas agar 'create' tidak dianggap sebagai '{id}'
    Route::resource('datasusu', SusuController::class)->names([
        'index' => 'datasusu', // Tetap pakai nama index lama 'datasusu'
        'create' => 'susu.create',
        'store' => 'susu.store',
        'edit' => 'susu.edit',
        'update' => 'susu.update',
        'destroy' => 'susu.destroy',
    ])->except(['show']); // Show kita buat manual di bawah

    // B. Route Manual (Detail & Nilai) - Ditaruh SETELAH Resource
    Route::get('/datasusu/{id}', [SusuController::class, 'show'])->name('susu.show');
    Route::post('/datasusu/{id}/nilai', [SusuController::class, 'updateNilai'])->name('susu.updateNilai');
    
    // 3. DATA KRITERIA
    Route::resource('datakriteria', KriteriaController::class)->names([
        'index' => 'datakriteria',
        'create' => 'kriteria.create',
        'store' => 'kriteria.store',
        'edit' => 'kriteria.edit',
        'update' => 'kriteria.update',
        'destroy' => 'kriteria.destroy',
    ])->except(['show']);

    // 4. PERHITUNGAN MOORA & PERBANDINGAN
    Route::get('/perhitungan-moora', [HitungController::class, 'index'])->name('perhitungan.index');
    Route::get('/perhitungan-moora/cetak', [HitungController::class, 'cetak'])->name('perhitungan.cetak');
    
    // Perbandingan Produk
    Route::get('/perbandingan', [HitungController::class, 'bandingIndex'])->name('perbandingan.index');
    Route::post('/perbandingan/proses', [HitungController::class, 'bandingProses'])->name('perbandingan.proses');
    Route::get('/perbandingan/cetak', [HitungController::class, 'bandingCetak'])->name('perbandingan.cetak');

    // 5. PENGATURAN PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});