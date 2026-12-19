<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\JadwalAdminController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananTambahanController;
use App\Http\Controllers\Admin\PembayaranAdminController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ReservasiAdminController;
use App\Http\Controllers\Admin\StudioController;
use App\Http\Controllers\Admin\UlasanAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\UlasanController;
use Illuminate\Support\Facades\Route;

// Halaman Awal Saat Pertama Kali Dibuka (127.0.0.1:8000)
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }
    return redirect()->route('register');
});

// Penangkap Redirect Default Laravel (/dashboard)
Route::get('/dashboard', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }
    return redirect()->route('login');
})->name('dashboard');

// Halaman Publik (Otomatis arahkan admin ke Panel Admin jika mencoba mengakses)
Route::get('/beranda', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return app(HomeController::class)->index(request());
})->name('home');

Route::get('/katalog', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return app(HomeController::class)->index(request());
})->name('katalog');

Route::get('/studio/{studio}', function (\App\Models\Studio $studio) {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return app(HomeController::class)->detail(request(), $studio);
})->name('studio.detail');

Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'resetPasswordDirect'])->name('password.direct_reset');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca_semua');
});

// Halaman Pelanggan
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::post('/cek-promo', [ReservasiController::class, 'cekPromo'])->name('promo.cek');
    Route::get('/booking/{studio}', [ReservasiController::class, 'create'])->name('booking.create');
    Route::post('/booking/{studio}', [ReservasiController::class, 'store'])->name('booking.store');

    Route::get('/riwayat', [ReservasiController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{reservasi}', [ReservasiController::class, 'detail'])->name('riwayat.detail');
    Route::post('/riwayat/{reservasi}/upload-bukti', [ReservasiController::class, 'uploadBukti'])->name('riwayat.upload_bukti');
    Route::post('/riwayat/{reservasi}/batal', [ReservasiController::class, 'batal'])->name('riwayat.batal');
    Route::post('/riwayat/{reservasi}/reschedule', [ReservasiController::class, 'reschedule'])->name('riwayat.reschedule');
    Route::get('/riwayat/{reservasi}/invoice', [ReservasiController::class, 'invoice'])->name('riwayat.invoice');

    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/favorit/{studio}/toggle', [FavoritController::class, 'toggle'])->name('favorit.toggle');
    Route::get('/riwayat/{reservasi}/cek-status', [ReservasiController::class, 'cekStatus'])->name('riwayat.cek-status');
    Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
    Route::post('/ulasan/{reservasi}', [UlasanController::class, 'store'])->name('ulasan.store');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

// Halaman Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [JadwalAdminController::class, 'index'])->name('jadwal.index');

    Route::resource('studio', StudioController::class)->except(['show']);
    Route::delete('studio-foto/{foto}', [StudioController::class, 'hapusFoto'])->name('studio.hapus_foto');

    Route::resource('fasilitas', FasilitasController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('layanan', LayananTambahanController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('promo', PromoController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/reservasi', [ReservasiAdminController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/status', [ReservasiAdminController::class, 'updateStatus'])->name('reservasi.status');
    Route::delete('/reservasi/{reservasi}', [ReservasiAdminController::class, 'destroy'])->name('reservasi.destroy');

    Route::get('/pembayaran', [PembayaranAdminController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/{pembayaran}/verifikasi', [PembayaranAdminController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranAdminController::class, 'destroy'])->name('pembayaran.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle_status');

    Route::get('/ulasan', [UlasanAdminController::class, 'index'])->name('ulasan.index');
    Route::delete('/ulasan/{ulasan}', [UlasanAdminController::class, 'destroy'])->name('ulasan.destroy');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});