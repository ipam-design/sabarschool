<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/curriculum', 'pages.curriculum')->name('curriculum');
Route::view('/persyaratan', 'pages.requirements')->name('requirements');
Route::view('/kontak', 'pages.contact')->name('contact');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{article:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::get('/ppdb/daftar', [PpdbController::class, 'create'])->name('ppdb.create');
Route::post('/ppdb/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/status', [PpdbController::class, 'status'])->name('ppdb.status');
Route::redirect('/spmb/kunjungan', '/kontak')->name('spmb.kunjungan');
Route::get('/{path}', [ArticleController::class, 'show'])
    ->where('path', '.*')
    ->name('articles.show');
