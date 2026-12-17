<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PpdbAuthController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/curriculum', 'pages.curriculum')->name('curriculum');
Route::view('/persyaratan', 'pages.requirements')->name('requirements');
Route::view('/kontak', 'pages.contact')->name('contact');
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
