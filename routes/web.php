<?php

use App\Http\Controllers\AdminPrestasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\TingkatController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

// Halaman guest
Route::get('/', [LaporanController::class, 'beranda'])->name('home');
Route::get('/qr/{id}', [LaporanController::class, 'qr'])->name('qr');

// Laravel 10 mengirim pengguna yang sudah login ke /home
Route::redirect('/home', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/bukti/{id}', [PrestasiController::class, 'lihatBukti'])->name('bukti.lihat');

    // Arahkan ke dashboard sesuai peran
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role.'.dashboard'))->name('dashboard');

    foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
        Route::view("/$role", 'dashboard')->middleware("role:$role")->name("$role.dashboard");
    }

    Route::get('/rekap', [LaporanController::class, 'rekap'])->middleware('role:admin,dosen')->name('rekap');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/publikasi', [LaporanController::class, 'publikasi'])->name('publikasi.index');
    Route::put('/publikasi/{id}', [LaporanController::class, 'ubahPublikasi'])->name('publikasi.update');

    Route::resource('prestasi', AdminPrestasiController::class)
        ->except('show')
        ->parameters(['prestasi' => 'id']);

    foreach (['kategori' => KategoriController::class, 'tingkat' => TingkatController::class] as $url => $controller) {
        Route::get("/$url", [$controller, 'index'])->name("$url.index");
        Route::post("/$url", [$controller, 'store'])->name("$url.store");
        Route::put("/$url/{id}", [$controller, 'update'])->name("$url.update");
        Route::delete("/$url/{id}", [$controller, 'destroy'])->name("$url.destroy");
    }

    Route::controller(PenggunaController::class)
        ->prefix('pengguna/{role}')
        ->name('pengguna.')
        ->whereIn('role', ['admin', 'dosen', 'mahasiswa'])
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tambah', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/ubah', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
});

// Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::resource('prestasi', PrestasiController::class)->except('show')->parameters(['prestasi' => 'id']);
    Route::delete('/bukti/{id}', [PrestasiController::class, 'hapusBukti'])->name('bukti.destroy');
});

// Dosen
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::controller(VerifikasiController::class)->name('verifikasi.')->group(function () {
        Route::get('/verifikasi', 'index')->name('index');
        Route::get('/verifikasi/{id}', 'show')->name('show');
        Route::post('/verifikasi/{id}', 'store')->name('store');
        Route::put('/riwayat/{id}', 'update')->name('update');
        Route::delete('/riwayat/{id}', 'destroy')->name('destroy');
    });
});
// Pendaftaran mahasiswa
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [\App\Http\Controllers\DaftarController::class, 'form'])->name('daftar');
    Route::post('/daftar', [\App\Http\Controllers\DaftarController::class, 'store'])->middleware('throttle:5,1');
});
Route::put('/admin/akun/{id}/setujui', [\App\Http\Controllers\DaftarController::class, 'setujui'])
    ->middleware(['auth', 'role:admin'])->name('admin.akun.setujui');