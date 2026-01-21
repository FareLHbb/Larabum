<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

// Redirect root ke login
Route::get('/', function () {
    return redirect('/login');
});

// ======================= AUTH ROUTES =======================
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// ======================= PROTECTED ROUTES =======================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');

    // ======================= POST CRUD =======================
    Route::post('/post', [PostController::class, 'store']);
    Route::put('/post/{post}', [PostController::class, 'update']);
    Route::delete('/post/{post}', [PostController::class, 'destroy']);
    Route::post('/like/{post}', [PostController::class, 'like']);

    // ======================= COMMENTS =======================
    Route::post('/comment/{post}', [PostController::class, 'comment']);
    Route::post('/comment-reply/{comment}', [PostController::class, 'replyComment']);
    Route::delete('/comment/{comment}', [PostController::class, 'deleteComment']);

    // ======================= PROFILE =======================
    // Profil user sendiri
    Route::get('/profile', [ProfileController::class, 'myProfile'])->name('profile');

    // ✅ UPDATE PROFIL (DITAMBAHKAN NAME SAJA)
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Profil user lain
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
});
