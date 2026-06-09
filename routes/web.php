<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AuthController;
use App\Models\News;
use App\Models\Gallery; // Menambahkan model Gallery agar bisa dipakai di route home
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes - Intellecta Fencing Club (Final Version)
|--------------------------------------------------------------------------
*/

// 1. RUTE HALAMAN UTAMA (Dinamis: Berita & Galeri Foto Kegiatan)
Route::get('/', function (Request $request) {
    $search = $request->query('search');
    
    // Alur Pencarian Berita
    if ($search) {
        $news = News::where('title', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%")
                    ->orderBy('published_at', 'desc')
                    ->get();
    } else {
        $news = News::orderBy('published_at', 'desc')->get();
    }

    // Mengambil semua data foto galeri terbaru dari database untuk halaman depan
    $galleries = Gallery::latest()->get();

    // Mengirimkan data news dan galleries secara utuh ke welcome.blade.php
    return view('welcome', compact('news', 'galleries'));
})->name('home');


// 2. RUTE AUTENTIKASI ADMIN (Login & Logout)
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');


// 3. KELOMPOK RUTE ADMIN SECURE (Wajib Login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Statistik Utama
    Route::get('/dashboard', function () {
        $totalNews = News::count();
        $totalGallery = Gallery::count();

        return view('admin.dashboard', compact('totalNews', 'totalGallery')); 
    })->name('dashboard');

    // CRUD Galeri Foto Dokumentasi
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    // CRUD Berita & Pengumuman Informasi
    Route::get('/news', [NewsController::class, 'adminIndex'])->name('news');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{id}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');

});