<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KelolaAdminController;
use App\Http\Controllers\KelolaUserController;
use App\Http\Controllers\RegistrasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::guard('user')->check()) {
        return redirect()->route('user.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest.pengguna')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
    Route::get('/register', [RegistrasiController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegistrasiController::class, 'register'])->middleware('throttle:10,1')->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AuthController::class, 'dashboardAdmin'])->name('dashboard');

    Route::prefix('users')->name('users.')->group(function (): void {
        Route::get('/', [KelolaUserController::class, 'index'])->name('index');
        Route::get('/create', [KelolaUserController::class, 'create'])->name('create');
        Route::post('/', [KelolaUserController::class, 'store'])->name('store');
        Route::get('/{idUser}/edit', [KelolaUserController::class, 'edit'])->whereNumber('idUser')->name('edit');
        Route::put('/{idUser}', [KelolaUserController::class, 'update'])->whereNumber('idUser')->name('update');
        Route::delete('/{idUser}', [KelolaUserController::class, 'destroy'])->whereNumber('idUser')->name('destroy');
    });

    Route::prefix('admins')->name('admins.')->group(function (): void {
        Route::get('/', [KelolaAdminController::class, 'index'])->name('index');
        Route::get('/create', [KelolaAdminController::class, 'create'])->name('create');
        Route::post('/', [KelolaAdminController::class, 'store'])->name('store');
        Route::get('/{idAdmin}/edit', [KelolaAdminController::class, 'edit'])->whereNumber('idAdmin')->name('edit');
        Route::put('/{idAdmin}', [KelolaAdminController::class, 'update'])->whereNumber('idAdmin')->name('update');
        Route::delete('/{idAdmin}', [KelolaAdminController::class, 'destroy'])->whereNumber('idAdmin')->name('destroy');
    });

    Route::prefix('kategori')->name('kategori.')->group(function (): void {
        Route::get('/', [KategoriController::class, 'index'])->name('index');
        Route::get('/create', [KategoriController::class, 'create'])->name('create');
        Route::post('/', [KategoriController::class, 'store'])->name('store');
        Route::get('/{idKategori}/edit', [KategoriController::class, 'edit'])->whereNumber('idKategori')->name('edit');
        Route::put('/{idKategori}', [KategoriController::class, 'update'])->whereNumber('idKategori')->name('update');
        Route::delete('/{idKategori}', [KategoriController::class, 'destroy'])->whereNumber('idKategori')->name('destroy');
    });

    Route::prefix('buku')->name('buku.')->group(function (): void {
        Route::get('/', [BukuController::class, 'index'])->name('index');
        Route::get('/create', [BukuController::class, 'create'])->name('create');
        Route::post('/', [BukuController::class, 'store'])->name('store');
        Route::get('/{idBuku}/edit', [BukuController::class, 'edit'])->whereNumber('idBuku')->name('edit');
        Route::put('/{idBuku}', [BukuController::class, 'update'])->whereNumber('idBuku')->name('update');
        Route::delete('/{idBuku}', [BukuController::class, 'destroy'])->whereNumber('idBuku')->name('destroy');
    });
});

Route::middleware('user.auth')->name('user.')->group(function (): void {
    Route::get('/dashboard', [AuthController::class, 'dashboardUser'])->name('dashboard');
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{idBuku}', [BukuController::class, 'show'])->whereNumber('idBuku')->name('katalog.show');
    Route::get('/katalog/{idBuku}/download', [DownloadController::class, 'download'])->whereNumber('idBuku')->name('katalog.download');
});