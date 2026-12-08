<?php

use App\Http\Controllers\Admin\GuruBkController as AdminGuruBkController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuktiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guru\LaporanController as GuruLaporanController;
use App\Http\Controllers\Guru\PengaduanController as GuruPengaduanController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\PengaduanController as SiswaPengaduanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifikasi.baca-semua');
    Route::post('/notifikasi/{notifikasi}/baca', [NotificationController::class, 'markRead'])->name('notifikasi.baca');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::get('/berkas/{pengaduan}/{bukti}', [BuktiController::class, 'show'])->name('berkas.show');

    Route::get('/pesan', [MessageController::class, 'index'])->name('pesan.index');
    Route::get('/pesan/{pengaduan}', [MessageController::class, 'show'])->name('pesan.show');
    Route::post('/pesan/{pengaduan}', [MessageController::class, 'store'])->name('pesan.store');
});

Route::middleware(['auth', 'role:siswa'])->prefix('')->name('pengaduan.')->group(function () {
    Route::get('/pengaduan', [SiswaPengaduanController::class, 'index'])->name('index');
    Route::get('/pengaduan/buat', [SiswaPengaduanController::class, 'create'])->name('create');
    Route::post('/pengaduan', [SiswaPengaduanController::class, 'store'])->name('store');
    Route::get('/pengaduan/status', [SiswaPengaduanController::class, 'status'])->name('status');
    Route::get('/pengaduan/{pengaduan}', [SiswaPengaduanController::class, 'show'])->name('show');
    Route::get('/pengaduan/{pengaduan}/bukti/{bukti}', [SiswaPengaduanController::class, 'bukti'])->name('bukti');
});

Route::middleware(['auth', 'role:guru_bk'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/pengaduan/masuk', [GuruPengaduanController::class, 'masuk'])->name('pengaduan.masuk');
    Route::get('/pengaduan/pemeriksaan', [GuruPengaduanController::class, 'pemeriksaan'])->name('pengaduan.pemeriksaan');
    Route::get('/pengaduan/penanganan', [GuruPengaduanController::class, 'penanganan'])->name('pengaduan.penanganan');
    Route::get('/pengaduan/riwayat', [GuruPengaduanController::class, 'riwayat'])->name('pengaduan.riwayat');
    Route::get('/pengaduan/{pengaduan}', [GuruPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/klaim', [GuruPengaduanController::class, 'claim'])->name('pengaduan.klaim');
    Route::put('/pengaduan/{pengaduan}/status', [GuruPengaduanController::class, 'updateStatus'])->name('pengaduan.status');
    Route::post('/pengaduan/{pengaduan}/penanganan', [GuruPengaduanController::class, 'storePenanganan'])->name('pengaduan.penanganan.store');
    Route::get('/pengaduan/{pengaduan}/laporan', [GuruPengaduanController::class, 'laporanPenanganan'])->name('pengaduan.laporan');
    Route::get('/pengaduan/{pengaduan}/bukti/{bukti}', [GuruPengaduanController::class, 'bukti'])->name('pengaduan.bukti');

    Route::get('/laporan', [GuruLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [GuruLaporanController::class, 'export'])->name('laporan.export');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/siswa', [AdminSiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/create', [AdminSiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [AdminSiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{siswa}/edit', [AdminSiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{siswa}', [AdminSiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{siswa}', [AdminSiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::post('/siswa/{siswa}/toggle-active', [AdminSiswaController::class, 'toggleActive'])->name('siswa.toggle');

    Route::get('/guru-bk', [AdminGuruBkController::class, 'index'])->name('guru.index');
    Route::get('/guru-bk/create', [AdminGuruBkController::class, 'create'])->name('guru.create');
    Route::post('/guru-bk', [AdminGuruBkController::class, 'store'])->name('guru.store');
    Route::get('/guru-bk/{guru}/edit', [AdminGuruBkController::class, 'edit'])->name('guru.edit');
    Route::put('/guru-bk/{guru}', [AdminGuruBkController::class, 'update'])->name('guru.update');
    Route::delete('/guru-bk/{guru}', [AdminGuruBkController::class, 'destroy'])->name('guru.destroy');

    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/pengguna/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle');

    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::post('/kategori/{kategori}/toggle-active', [AdminKategoriController::class, 'toggleActive'])->name('kategori.toggle');

    Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::put('/pengaduan/{pengaduan}/assign', [AdminPengaduanController::class, 'assign'])->name('pengaduan.assign');
    Route::put('/pengaduan/{pengaduan}/status', [AdminPengaduanController::class, 'updateStatus'])->name('pengaduan.status');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [AdminLaporanController::class, 'export'])->name('laporan.export');

    Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
});
