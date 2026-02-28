<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;

/*
| LANDING
*/
Route::view('/', 'landing')->name('landing');


/*
| AUTH (GUEST)
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.submit');

    Route::get('/registrasi', 'showRegistrasiForm')->name('registrasi');
    Route::post('/registrasi', 'register')->name('registrasi.submit');
});


/*
| LOGOUT
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
| USER AREA
*/
Route::middleware('auth')->group(function () {

    Route::get('/home', [UserController::class, 'home'])->name('home');

    Route::get('/koleksi-buku', [BukuController::class, 'koleksi'])->name('koleksi.buku');
    Route::get('/buku/{id}', [BukuController::class, 'detail'])->name('detail-buku');
    Route::get('/buku/{id}/ulasan', [BukuController::class, 'ulasan'])->name('ulasan-buku');
    Route::get('/buku/{id}/rating', [BukuController::class, 'formUlasan'])->name('rating-form');

    Route::get('/pinjam/{id}', [PeminjamanController::class, 'formPinjam'])->name('pinjam.form');
    Route::post('/pinjam/{id}', [PeminjamanController::class, 'prosesPinjam'])->name('pinjam.proses');

    Route::get('/buku-dipinjam', [UserController::class, 'bukuDipinjam'])->name('buku.dipinjam');
    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('riwayat');
    Route::get('/bukti-peminjaman/{id}', [PeminjamanController::class, 'buktiPeminjaman'])->name('bukti-peminjaman');
    Route::post('/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('buku.kembalikan');
    Route::post('/batalkan/{id}', [PeminjamanController::class, 'batalkan'])->name('buku.batalkan');
    Route::post('/buku/{id}/ulasan', [BukuController::class, 'storeUlasan'])->name('ulasan.store');

    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');

    Route::get('/notifikasi', [UserController::class, 'notifikasi'])->name('notifikasi');
});


/*
| ADMIN AREA
*/
Route::middleware(['auth', 'App\Http\Middleware\IsAdmin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/laporan/pdf', [AdminController::class, 'laporanPdf'])->name('admin.laporan.pdf');

    // 🔥 CRUD BUKU ADMIN
    Route::resource('/buku', BukuController::class)->except(['show']);
    Route::get('/buku/export/pdf', [BukuController::class, 'exportPdf'])->name('buku.export-pdf');

    // 🔥 CRUD KATEGORI ADMIN
    Route::resource('/kategori', KategoriController::class)->except(['show']);

    // Konfirmasi Admin
    Route::get('/konfirmasi', [PeminjamanController::class, 'adminKonfirmasi'])->name('admin.konfirmasi');
    Route::post('/konfirmasi/{id}/approve', [PeminjamanController::class, 'approveRequest'])->name('admin.peminjaman.approve');
    Route::post('/konfirmasi/{id}/reject', [PeminjamanController::class, 'rejectRequest'])->name('admin.peminjaman.reject');

    // Pengembalian Admin
    Route::get('/pengembalian', [PeminjamanController::class, 'adminPengembalian'])->name('admin.pengembalian');
    Route::post('/pengembalian/{id}/complete', [PeminjamanController::class, 'completeRequest'])->name('admin.peminjaman.complete');
    Route::delete('/pengembalian/{id}/delete', [PeminjamanController::class, 'deletePengembalian'])->name('admin.peminjaman.delete');

    // Peminjaman Admin (untuk report)
    Route::get('/peminjaman', [PeminjamanController::class, 'adminIndex'])->name('admin.peminjaman');
    Route::get('/peminjaman/export/pdf', [PeminjamanController::class, 'exportPdf'])->name('admin.peminjaman.export-pdf');

    // Denda Admin
    Route::get('/denda', [PeminjamanController::class, 'adminDenda'])->name('admin.denda');
    Route::post('/denda/{id}/kurangi', [PeminjamanController::class, 'kurangiDenda'])->name('admin.denda.kurangi');
    Route::post('/denda/{id}/kirim-notifikasi', [PeminjamanController::class, 'kirimNotifikasiDenda'])->name('admin.denda.kirim-notifikasi');

    // Ulasan Admin
    Route::get('/ulasan', [AdminController::class, 'ulasanIndex'])->name('admin.ulasan');
    Route::delete('/ulasan/{id}', [AdminController::class, 'ulasanDestroy'])->name('admin.ulasan.destroy');

    // Manajemen Akun Admin
    Route::get('/manajemen-akun', [UserController::class, 'adminManajemenAkun'])->name('admin.manajemen.akun');
    Route::post('/akun/{id}/delete', [UserController::class, 'deleteUserAkun'])->name('admin.user.delete');
    Route::get('/petugas/create', [UserController::class, 'createPetugasForm'])->name('admin.petugas.create');
    Route::post('/petugas/store', [UserController::class, 'storePetugas'])->name('admin.petugas.store');
    Route::get('/petugas/{id}/edit', [UserController::class, 'editPetugasForm'])->name('admin.petugas.edit');
    Route::post('/petugas/{id}/update', [UserController::class, 'updatePetugas'])->name('admin.petugas.update');

    // Info Perpustakaan
    Route::post('/info-perpustakaan', [AdminController::class, 'updateInfoPerpustakaan'])->name('admin.info-perpustakaan.update');

    // Admin Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('admin.profile.edit');
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::delete('/profile/delete', [AdminController::class, 'deleteProfile'])->name('admin.profile.delete');
    Route::get('/profile/change-password', [AdminController::class, 'changePasswordForm'])->name('admin.change-password');
    Route::post('/profile/change-password', [AdminController::class, 'updatePassword'])->name('admin.change-password.update');
});


/*
| PETUGAS AREA
*/
Route::middleware(['auth', 'App\Http\Middleware\IsPetugas'])->prefix('petugas')->group(function () {

    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');

    // Buku Petugas
    Route::get('/buku', [PetugasController::class, 'bukuIndex'])->name('petugas.buku');
    Route::get('/buku/export/pdf', [BukuController::class, 'exportPdf'])->name('petugas.buku.export-pdf');
    Route::get('/buku/create', [BukuController::class, 'create'])->name('petugas.buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('petugas.buku.store');
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('petugas.buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('petugas.buku.update');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('petugas.buku.destroy');

    // Peminjaman Petugas
    Route::get('/peminjaman', [PetugasController::class, 'peminjamanIndex'])->name('petugas.peminjaman');
    Route::post('/peminjaman/{id}/kembalikan', [PetugasController::class, 'kembaliBuku'])->name('petugas.peminjaman.kembalikan');

    // Pengembalian Petugas
    Route::get('/pengembalian', [PetugasController::class, 'pengembalianIndex'])->name('petugas.pengembalian');
    Route::get('/pengembalian/export/pdf', [PetugasController::class, 'exportPengembalian'])->name('petugas.pengembalian.export');

    // Konfirmasi Peminjaman Petugas
    Route::get('/konfirmasi', [PetugasController::class, 'konfirmasiIndex'])->name('petugas.konfirmasi');
    Route::get('/konfirmasi/export/pdf', [PetugasController::class, 'exportKonfirmasi'])->name('petugas.konfirmasi.export');
    Route::post('/konfirmasi/{id}/approve', [PetugasController::class, 'approveRequest'])->name('petugas.konfirmasi.approve');
    Route::post('/konfirmasi/{id}/reject', [PetugasController::class, 'rejectRequest'])->name('petugas.konfirmasi.reject');
    Route::post('/peminjaman/{id}/complete', [PetugasController::class, 'completeRequest'])->name('petugas.peminjaman.complete');

    // Denda Petugas
    Route::get('/denda', [PetugasController::class, 'dendaIndex'])->name('petugas.denda');
    Route::post('/denda/{id}/kirim-notifikasi', [PetugasController::class, 'kirimNotifikasiDenda'])->name('petugas.denda.kirim-notifikasi');
    Route::post('/denda/{id}/kurangi', [PetugasController::class, 'kurangiDenda'])->name('petugas.denda.kurangi');

    // Ulasan Petugas
    Route::get('/ulasan', [PetugasController::class, 'ulasanIndex'])->name('petugas.ulasan');
    Route::delete('/ulasan/{id}', [PetugasController::class, 'ulasanDestroy'])->name('petugas.ulasan.destroy');

    // Petugas Profile
    Route::get('/profile', [PetugasController::class, 'profile'])->name('petugas.profile');
    Route::get('/profile/edit', [PetugasController::class, 'editProfile'])->name('petugas.profile.edit');
    Route::post('/profile/update', [PetugasController::class, 'updateProfile'])->name('petugas.profile.update');
    Route::delete('/profile/delete', [PetugasController::class, 'deleteProfile'])->name('petugas.profile.delete');
    Route::delete('/profile/delete-photo', [PetugasController::class, 'deletePhoto'])->name('petugas.profile.delete-photo');
    Route::get('/profile/change-password', [PetugasController::class, 'changePasswordForm'])->name('petugas.change-password');
    Route::post('/profile/change-password', [PetugasController::class, 'updatePassword'])->name('petugas.change-password.update');
});