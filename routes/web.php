<?php

use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ChecklistController as AdminChecklistController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GlossaryController as AdminGlossaryController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Admin\TroubleshootingController as AdminTroubleshootingController;
use App\Http\Controllers\Admin\UploadController as AdminUploadController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik / Pengunjung Umum (Tanpa Perlu Login)
|--------------------------------------------------------------------------
*/

// Beranda Editorial & Direktori Edukasi
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Pusat Edukasi & Pilar Pembahasan
Route::get('/edukasi', [EducationController::class, 'index'])->name('education.index');
Route::get('/edukasi/{slug}', [EducationController::class, 'category'])->name('education.category');

// Rubrik Diagnosa Masalah Rumah, Glosarium & Checklist Perawatan
Route::get('/panduan-masalah', [EducationController::class, 'troubleshooting'])->name('education.troubleshooting');
Route::get('/glosarium', [EducationController::class, 'glossary'])->name('education.glossary');
Route::get('/checklist-perawatan', [EducationController::class, 'maintenanceChecklist'])->name('education.checklist');
Route::redirect('/edukasi/diagnosa-masalah', '/panduan-masalah');
Route::redirect('/edukasi/glosarium-istilah', '/glosarium');
Route::redirect('/edukasi/checklist-perawatan', '/checklist-perawatan');

// Halaman Pencarian & Filter Topik / Tag
Route::get('/cari', [SearchController::class, 'index'])->name('search');
Route::redirect('/pencarian', '/cari');

// Detail Panduan Teknis & Arsitektural (/panduan/{slug})
Route::get('/panduan/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Pengiriman Komentar Tamu
Route::post('/panduan/{article}/komentar', [CommentController::class, 'store'])->name('comments.store');

// Halaman Kelembagaan, Legalitas & Layanan Redaksi
Route::get('/about-us', [PageController::class, 'about'])->name('pages.about');
Route::get('/tentang-kami', [PageController::class, 'about']);

Route::get('/advertise', [PageController::class, 'advertise'])->name('pages.advertise');
Route::get('/kerjasama-iklan', [PageController::class, 'advertise']);

Route::get('/ketentuan-penggunaan', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/terms', [PageController::class, 'terms']);

Route::get('/kebijakan-data-pribadi', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/kebijakan-privasi', [PageController::class, 'privacy']);
Route::get('/privacy-policy', [PageController::class, 'privacy']);

Route::get('/pedoman-media-siber', [PageController::class, 'cyberGuidelines'])->name('pages.cyber_guidelines');

Route::get('/career', [PageController::class, 'career'])->name('pages.career');
Route::get('/karir', [PageController::class, 'career']);

Route::get('/contact-us', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/kontak', [PageController::class, 'contact']);
Route::post('/kontak', [PageController::class, 'submitContact'])->name('pages.contact.submit');


/*
|--------------------------------------------------------------------------
| Rute Khusus Admin Panel & Redaksi (auth:admin)
|--------------------------------------------------------------------------
*/

// Autentikasi Admin Terisolasi
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Panel Manajemen Terproteksi
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD Artikel
        Route::resource('articles', AdminArticleController::class)->except(['show']);

        // Manajemen Pengguna & Role Admin (Superadmin & Editor)
        Route::resource('users', AdminManagementController::class)->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Kategori
        Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Tag
        Route::resource('tags', AdminTagController::class)->only(['index', 'store', 'destroy']);

        // Manajemen Edukasi & Glosarium
        Route::resource('troubleshootings', AdminTroubleshootingController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('glossaries', AdminGlossaryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('checklists', AdminChecklistController::class)->only(['index', 'store', 'update', 'destroy']);

        // Moderasi Komentar
        Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::patch('/comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('comments.approve');
        Route::delete('/comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

        // Upload Gambar Rich Text Editor
        Route::post('/upload-image', [AdminUploadController::class, 'uploadImage'])->name('upload.image');
    });
});
