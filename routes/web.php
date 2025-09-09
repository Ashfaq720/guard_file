<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Reader\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ------------------ Public / Reader ------------------
Route::get('/', [ReaderController::class, 'index'])->name('reader.posts.index');
Route::get('/post/{id}', [ReaderController::class, 'show'])->name('reader.posts.show');

// ------------------ Auth Routes ------------------
// Login / Logout
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Register (for reader/public)
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// =======================
// Admin Routes
// =======================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'checkAdmin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Users CRUD (Admin only)
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');

    // Posts CRUD (Admin only)
    Route::resource('posts', PostController::class)->names('posts');

    // Categories CRUD (Admin only)
    Route::resource('categories', CategoryController::class)->names('categories');
});

// =======================
// Creator Routes
// =======================
Route::prefix('creator')->name('creator.')->middleware(['auth', 'checkCreator'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [CreatorController::class, 'dashboard'])->name('dashboard');

    // Creator’s own posts CRUD
    Route::resource('posts', PostController::class)->names('posts');
});

// =======================
// Reader Routes (optional dashboard for logged-in readers)
// =======================
Route::prefix('reader')->name('reader.')->middleware(['auth', 'checkReader'])->group(function () {
    Route::get('/dashboard', [ReaderController::class, 'dashboard'])->name('dashboard');
});
