<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// Public Frontend Routes
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/sejarah', [FrontendController::class, 'sejarah'])->name('sejarah');
Route::get('/guru', [FrontendController::class, 'guru'])->name('guru');
Route::get('/guru/{teacher}', [FrontendController::class, 'guruShow'])->name('guru.show');
Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/berita', [FrontendController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [FrontendController::class, 'beritaShow'])->name('berita.show');

// Comment route (auth required)
Route::post('/berita/{post}/comment', [CommentController::class, 'store'])->middleware('auth')->name('comment.store');

// Public Verification Route (no auth required)
Route::get('/verify/{hash}', [VerificationController::class, 'verify'])->name('verify.document');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'role:admin,guru'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // User Management (Admin only)
    Route::resource('users', UserController::class)->except(['show']);
    
    // Document Management (Admin only)
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Post Management (Admin only)
    Route::resource('posts', PostController::class);
    Route::delete('/posts/{post}/delete-image', [PostController::class, 'deleteImage'])->name('posts.delete-image');

    // Gallery Management (Admin only)
    Route::resource('galleries', GalleryController::class);
});

// Guru Routes (MUST be before public /guru/{teacher} route)
Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/dashboard/guru', [GuruController::class, 'index'])->name('guru.dashboard');
    
    // Teacher Profile Routes
    Route::get('/teacher/profile', [TeacherProfileController::class, 'index'])->name('teacher.profile.index');
    Route::get('/teacher/profile/edit', [TeacherProfileController::class, 'edit'])->name('teacher.profile.edit');
    Route::put('/teacher/profile', [TeacherProfileController::class, 'update'])->name('teacher.profile.update');
    
    // Career History Routes
    Route::get('/teacher/career', [TeacherProfileController::class, 'careerIndex'])->name('teacher.career.index');
    Route::get('/teacher/career/create', [TeacherProfileController::class, 'careerCreate'])->name('teacher.career.create');
    Route::post('/teacher/career', [TeacherProfileController::class, 'careerStore'])->name('teacher.career.store');
    Route::get('/teacher/career/{career}/edit', [TeacherProfileController::class, 'careerEdit'])->name('teacher.career.edit');
    Route::put('/teacher/career/{career}', [TeacherProfileController::class, 'careerUpdate'])->name('teacher.career.update');
    Route::delete('/teacher/career/{career}', [TeacherProfileController::class, 'careerDestroy'])->name('teacher.career.destroy');
});

// Routes untuk Admin dan Guru
Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
});

require __DIR__.'/auth.php';

