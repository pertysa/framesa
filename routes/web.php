<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\ProfileController;

// ==========================
// 🔹 HALAMAN PUBLIK
// ==========================
Route::get('/', [HomepageController::class, 'index'])->name('homepage');

// Galeri publik per kategori
Route::get('/galeri/kategori/{id}', [GalleryController::class, 'showPublic'])->name('gallery.public');

// Semua galeri publik
Route::get('/galeri', [GalleryController::class, 'indexPublic'])->name('gallery.index.public');

// Shortcut / alias untuk galeri
Route::get('/galeri/all', [GalleryController::class, 'indexPublic'])->name('gallery.all');

// Like & Comment (butuh login)
Route::middleware('auth')->group(function () {
    Route::post('/galeri/{id}/like', [GalleryController::class, 'like'])->name('gallery.like');
    Route::post('/galeri/{id}/comment', [GalleryController::class, 'comment'])->name('gallery.comment');
});

// 🔹 Pencarian
Route::get('/search', [HomepageController::class, 'search'])->name('search');

// 🔹 Profil sekolah publik
Route::get('/profil-sekolah', [ProfileController::class, 'index'])->name('profil-sekolah');


// ==========================
// 🔹 HALAMAN DASHBOARD & ADMIN (SETELAH LOGIN)
// ==========================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard admin tetap di /admin/dashboard tapi pakai view root
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Profil user
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // ==========================
    // 🔹 ADMIN ROUTES
    // ==========================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('gallery', GalleryController::class)->except(['show']);
        Route::resource('jurusan', JurusanController::class);
        Route::resource('admins', AdminController::class);

        // Tambahan route testing CRUD cepat (opsional)
        Route::get('test', function() {
            return response()->json([
                'jurusan' => \App\Models\Jurusan::count(),
                'kategori' => \App\Models\Kategori::count(),
                'gallery' => \App\Models\Gallery::count(),
                'admin' => \App\Models\User::where('role','admin')->count()
            ]);
        })->name('admin.test');
    });
});

// 🔹 AUTH (login/register)
require __DIR__ . '/auth.php';
