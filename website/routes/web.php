<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminNewsController;
use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\AdminCurriculumController;
use App\Http\Controllers\AdminApplicantController;
use App\Http\Controllers\AdminPpdbSettingController;
use App\Http\Controllers\AdminDocumentController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NewsController;
use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Http\Controllers\PpdbAuthController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.attempt');
    Route::post('login/otp', [AdminAuthController::class, 'sendOtp'])->name('login.otp');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('forgot-password', [AdminAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('forgot-password', [AdminAuthController::class, 'resetPassword'])->name('password.reset');
    Route::get('reset-password/{token}', [AdminAuthController::class, 'showResetPassword'])->name('password.reset.form');
    Route::post('reset-password', [AdminAuthController::class, 'updatePassword'])->name('password.reset.update');

    Route::middleware(EnsureAdminAuthenticated::class)->group(function () {
        Route::get('/', fn () => view('pages.admin'))->name('dashboard');
        Route::get('berita', [AdminNewsController::class, 'index'])->name('news');
        Route::get('kurikulum', [AdminCurriculumController::class, 'edit'])->name('curriculum');
        Route::put('kurikulum', [AdminCurriculumController::class, 'update'])->name('curriculum.update');
        Route::get('pengaturan-ppdb', [AdminPpdbSettingController::class, 'edit'])->name('settings');
        Route::put('pengaturan-ppdb', [AdminPpdbSettingController::class, 'update'])->name('settings.update');
        Route::get('data-pendaftar', [AdminApplicantController::class, 'index'])->name('applicants');
        Route::get('data-pendaftar/export', [AdminApplicantController::class, 'export'])->name('applicants.export');
        Route::get('data-pendaftar/{student}', [AdminApplicantController::class, 'show'])->whereNumber('student')->name('applicants.show');
        Route::put('data-pendaftar/{student}', [AdminApplicantController::class, 'updateStatus'])->whereNumber('student')->name('applicants.update');
        Route::get('persyaratan-dokumen', [AdminDocumentController::class, 'index'])->name('documents');
        Route::get('kontak-sekolah', [AdminContactController::class, 'edit'])->name('contacts');
        Route::put('kontak-sekolah', [AdminContactController::class, 'update'])->name('contacts.update');
    });
});

Route::get('/curriculum', [CurriculumController::class, 'show'])->name('curriculum');
Route::view('/persyaratan', 'pages.requirements')->name('requirements');
Route::get('/kontak', [ContactController::class, 'show'])->name('contact');
Route::redirect('/requirements', '/persyaratan');
Route::redirect('/contact', '/kontak');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{article:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');

Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::get('/ppdb/masuk', [PpdbAuthController::class, 'showLogin'])->name('ppdb.login');
Route::post('/ppdb/masuk', [PpdbAuthController::class, 'login'])->name('ppdb.login.submit');
Route::get('/ppdb/akun/daftar', [PpdbAuthController::class, 'showRegister'])->name('ppdb.account.register');
Route::post('/ppdb/akun/daftar', [PpdbAuthController::class, 'register'])->name('ppdb.account.store');
Route::get('/ppdb/akun', [PpdbAuthController::class, 'account'])->name('ppdb.account');
Route::post('/ppdb/keluar', [PpdbAuthController::class, 'logout'])->name('ppdb.logout');
Route::get('/ppdb/daftar', [PpdbController::class, 'create'])->name('ppdb.create');
Route::post('/ppdb/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/status', [PpdbController::class, 'status'])->name('ppdb.status');

Route::redirect('/spmb/kunjungan', '/kontak')->name('spmb.kunjungan');
Route::get('/{path}', [ArticleController::class, 'show'])
    ->where('path', '.*')
    ->name('articles.show');
