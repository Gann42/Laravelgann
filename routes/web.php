<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\KbmController;

// Landing page
Route::get('/', [KontenController::class, 'landing'])->name('landing');

// Konten detail page (accessible to guests)
Route::get('/detil/{id}', [KontenController::class, 'detil'])->name('detil');

// Register
Route::get('/register', [AdminController::class, 'formRegister'])->name('formRegister');
Route::post('/register', [AdminController::class, 'prosesRegister'])->name('prosesRegister');

// Login
Route::get('/login', [AdminController::class, 'formLogin'])->name('formLogin');
Route::post('/login', [AdminController::class, 'prosesLogin'])->name('prosesLogin');

// Protected routes with ceklogin middleware
Route::middleware(['ceklogin'])->group(function () {
    // Home
    Route::get('/home', [AdminController::class, 'home'])->name('home');
    

    
    // Logout
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
    
    // CRUD Siswa - Create & Store hanya untuk admin
    Route::middleware(['admin'])->group(function () {
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
        
        // CRUD Walas - Hanya untuk admin
        Route::get('/walas', [\App\Http\Controllers\WalasController::class, 'index'])->name('walas.index');
        Route::get('/walas/create', [\App\Http\Controllers\WalasController::class, 'create'])->name('walas.create');
        Route::post('/walas/store', [\App\Http\Controllers\WalasController::class, 'store'])->name('walas.store');
        Route::get('/walas/{idwalas}/edit', [\App\Http\Controllers\WalasController::class, 'edit'])->name('walas.edit');
        Route::post('/walas/{idwalas}/update', [\App\Http\Controllers\WalasController::class, 'update'])->name('walas.update');
        Route::get('/walas/{idwalas}/delete', [\App\Http\Controllers\WalasController::class, 'destroy'])->name('walas.delete');
    });
    
    // Ajax routes untuk data siswa
    Route::get('/siswa/data', [SiswaController::class, 'getData'])->name('siswa.data');
    Route::get('/siswa/search', [SiswaController::class, 'search'])->name('siswa.search');
    
    // Edit, Update, Delete siswa untuk semua user yang login
    Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::post('/siswa/{id}/update', [SiswaController::class, 'update'])->name('siswa.update');
    Route::get('/siswa/{id}/delete', [SiswaController::class, 'destroy'])->name('siswa.delete');
    
    // KBM (Jadwal Pelajaran)
    Route::get('/kbm', [KbmController::class, 'index'])->name('kbm.index');
    Route::get('/kbm/data', [KbmController::class, 'getData'])->name('kbm.data');
    Route::get('/kbm/guru/{idguru}', [KbmController::class, 'showByGuru'])->name('kbm.by-guru');
    Route::get('/kbm/kelas/{idwalas}', [KbmController::class, 'showByKelas'])->name('kbm.by-kelas');
});