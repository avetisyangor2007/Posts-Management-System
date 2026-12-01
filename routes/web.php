<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;

Route::get('/', [PostController::class, 'index']);

Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    });

    Route::get('/login', function () {
        return view('auth.login');
    });

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create']);
    Route::post('/posts', [PostController::class, 'store']);
});

Route::get('/posts/{post}', [PostController::class, 'show']);

Route::get('/posts/{post}/edit', [PostController::class, 'edit']);
Route::put('/posts/{post}', [PostController::class, 'update']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);
Route::get('/profile', function(){
    $user = auth()->user();
    $posts = $user->posts()->latest()->get();

    return view('profile.show', compact('user', 'posts'));
});

Route::get('/admin', [AdminController::class, 'index']);
Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleUser']);
Route::patch('/admin/posts/{post}/toggle', [AdminController::class, 'togglePost']);