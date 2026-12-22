<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\CommentController;
use App\Http\Controllers\Web\DashboardPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardPostController::class, 'index'])->name('dashboard');
    Route::get('/posts/create', [DashboardPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [DashboardPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post:slug}/edit', [DashboardPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post:slug}', [DashboardPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post:slug}', [DashboardPostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

Route::get('/posts/{post:slug}', [BlogController::class, 'show'])->name('posts.show');
