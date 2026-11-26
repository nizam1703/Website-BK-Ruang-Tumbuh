<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KonseliController;
use App\Http\Controllers\KonselorController;
use App\Http\Controllers\SchoolAdminController;
use App\Http\Controllers\StudentEntryController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

// 1. Jalur Publik & Masuk Konseli (Siswa)
Route::get('/', [StudentEntryController::class, 'index'])->name('home');
Route::post('/masuk-kelas', [StudentEntryController::class, 'checkCode'])
    ->middleware('throttle:10,1')
    ->name('konseli.check');
Route::get('/persetujuan', [StudentEntryController::class, 'showConsent'])->name('konseli.consent');
Route::post('/persetujuan', [StudentEntryController::class, 'processConsent'])->name('konseli.consent.process');
Route::post('/keluar-sesi', [StudentEntryController::class, 'exitSession'])->name('konseli.exit');

// 2. Jalur Autentikasi Guru BK, Admin Sekolah, & Super Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Area Terproteksi Konseli (Wajib Lolos Kode Kelas + PIN 6 Digit + Informed Consent)
Route::middleware(['konseli'])->prefix('ruang-belajar')->name('konseli.')->group(function () {
    // Layar Beranda Peta Belajar, Materi Bertahap, & Versi Cetak
    Route::get('/', [KonseliController::class, 'beranda'])->name('beranda');
    Route::get('/versi-cetak', [KonseliController::class, 'versiCetak'])->name('cetak');

    // Layar Aktivitas Interaktif (Umpan Balik Langsung) & Polling Kelas Anonim
    Route::get('/aktivitas', [KonseliController::class, 'aktivitas'])->name('aktivitas');
    Route::post('/aktivitas/{activity}', [KonseliController::class, 'submitActivity'])->name('aktivitas.submit');
    Route::post('/polling', [KonseliController::class, 'submitPoll'])->name('polling.submit');

    // Layar Jurnal Refleksi Pribadi & Hapus Data Sendiri
    Route::get('/jurnal-refleksi', [KonseliController::class, 'jurnal'])->name('jurnal');
    Route::get('/refleksi-konsultasi', fn () => redirect()->route('konseli.jurnal'))->name('refleksi');
    Route::post('/jurnal', [KonseliController::class, 'saveJournal'])->name('jurnal.save');
    Route::delete('/hapus-data-saya', [KonseliController::class, 'deleteMyData'])->name('data.delete');

    // Layar Ruang Konsultasi Sukarela
    Route::get('/ruang-konsultasi', [KonseliController::class, 'konsultasi'])->name('konsultasi');
    Route::post('/konsultasi', [KonseliController::class, 'storeConsultation'])->name('konsultasi.store');
    Route::post('/konsultasi/{consultation}/balas', [KonseliController::class, 'replyConsultation'])->name('konsultasi.reply');
});

// 4. Area Terproteksi Guru BK (Konselor)
Route::middleware(['auth', 'role:konselor'])->prefix('konselor')->name('konselor.')->group(function () {
    Route::get('/dasbor', [KonselorController::class, 'dashboard'])->name('dashboard');
    Route::get('/kelola', [KonselorController::class, 'kelola'])->name('kelola');

    // Pengelola Kelas, Kode Unik, & PIN 6 Digit
    Route::post('/kelas', [KonselorController::class, 'storeClass'])->name('kelas.store');
    Route::put('/kelas/{classRoom}', [KonselorController::class, 'updateClass'])->name('kelas.update');
    Route::patch('/kelas/{classRoom}/pin', [KonselorController::class, 'regeneratePin'])->name('kelas.pin');
    Route::delete('/kelas/{classRoom}', [KonselorController::class, 'destroyClass'])->name('kelas.destroy');

    // Pengelola Modul, Materi Bertahap, & Aktivitas Interaktif
    Route::post('/modul', [KonselorController::class, 'storeModule'])->name('modul.store');
    Route::put('/modul/{module}', [KonselorController::class, 'updateModule'])->name('modul.update');
    Route::delete('/modul/{module}', [KonselorController::class, 'destroyModule'])->name('modul.destroy');
    Route::post('/modul/{module}/bagian', [KonselorController::class, 'storeSection'])->name('section.store');
    Route::put('/section/{section}', [KonselorController::class, 'updateSection'])->name('section.update');
    Route::delete('/bagian/{section}', [KonselorController::class, 'destroySection'])->name('section.destroy');
    Route::post('/modul/{module}/aktivitas', [KonselorController::class, 'storeActivity'])->name('activity.store');
    Route::put('/activity/{activity}', [KonselorController::class, 'updateActivity'])->name('activity.update');
    Route::delete('/aktivitas/{activity}', [KonselorController::class, 'destroyActivity'])->name('activity.destroy');

    // Panduan Fasilitasi & Kotak Permintaan Konsultasi
    Route::get('/panduan-fasilitasi', [KonselorController::class, 'panduan'])->name('panduan');
    Route::get('/konsultasi', [KonselorController::class, 'konsultasi'])->name('konsultasi');
    Route::post('/konsultasi/{consultation}/balas', [KonselorController::class, 'replyConsultation'])->name('konsultasi.reply');
});

// 5. Area Terproteksi Admin Sekolah (Kelola Akun Konselor di Sekolah Sendiri)
Route::middleware(['auth', 'role:admin_sekolah'])->prefix('admin-sekolah')->name('admin-sekolah.')->group(function () {
    Route::get('/', [SchoolAdminController::class, 'index'])->name('index');
    Route::post('/konselor', [SchoolAdminController::class, 'storeCounselor'])->name('konselor.store');
    Route::put('/konselor/{counselor}', [SchoolAdminController::class, 'updateCounselor'])->name('konselor.update');
    Route::delete('/konselor/{counselor}', [SchoolAdminController::class, 'destroyCounselor'])->name('konselor.destroy');
});

// 6. Area Terproteksi Super Admin (Kelola Sekolah & Akun Admin Sekolah)
Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/', [SuperAdminController::class, 'index'])->name('index');
    Route::post('/sekolah', [SuperAdminController::class, 'storeSchool'])->name('sekolah.store');
    Route::put('/sekolah/{school}', [SuperAdminController::class, 'updateSchool'])->name('sekolah.update');
    Route::post('/admin-sekolah', [SuperAdminController::class, 'storeSchoolAdmin'])->name('admin-sekolah.store');
    Route::put('/admin-sekolah/{adminSekolah}', [SuperAdminController::class, 'updateSchoolAdmin'])->name('admin-sekolah.update');
});

// 7. Area Terproteksi Admin Teknis (Legacy / Pemeliharaan Teknis)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dasbor', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/konselor', [AdminController::class, 'storeKonselor'])->name('konselor.store');
    Route::put('/konselor/{user}', [AdminController::class, 'updateKonselor'])->name('konselor.update');
    Route::patch('/konselor/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('konselor.toggle');
    Route::delete('/konselor/{user}', [AdminController::class, 'destroyKonselor'])->name('konselor.destroy');
    Route::post('/pemeliharaan/bersihkan-cache', [AdminController::class, 'clearSystemCache'])->name('maintenance.clear-cache');
});