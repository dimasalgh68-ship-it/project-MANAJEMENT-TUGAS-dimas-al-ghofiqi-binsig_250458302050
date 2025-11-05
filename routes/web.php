<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProses'])->name('loginProses');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['isLogin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware(['auth', 'role:admin'])
        ->name('dashboard.admin');

    Route::get('/dashboard/karyawan', [DashboardController::class, 'karyawan'])
        ->middleware(['auth', 'role:karyawan'])
        ->name('dashboard.karyawan');

    Route::middleware(['isAdmin'])->group(function () {
        
        // User
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
        Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/user/{id}/update', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/{id}/destroy', [UserController::class, 'destroy'])->name('user.destroy');
        Route::get('/user/excel', [UserController::class, 'excel'])->name('user.excel');
        Route::get('/user/pdf', [UserController::class, 'pdf'])->name('user.pdf');

        // Tugas
        Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/create', [TugasController::class, 'create'])->name('tugas.create');
        Route::post('/tugas/store', [TugasController::class, 'store'])->name('tugas.store');
        Route::get('/tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
        Route::put('/tugas/{id}/update', [TugasController::class, 'update'])->name('tugas.update');
        Route::delete('/tugas/{id}/destroy', [TugasController::class, 'destroy'])->name('tugas.destroy');
        Route::get('/tugas/excel', [TugasController::class, 'excel'])->name('tugas.excel');
        Route::get('/tugas/pdf', [TugasController::class, 'pdf'])->name('tugas.pdf');
        Route::get('/tugas/{id}', [TugasController::class, 'show'])->name('tugas.show'); 
        // <- taro paling akhir biar gak bentrok
    });
});
