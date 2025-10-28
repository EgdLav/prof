<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::Post('/register', [UserController::class, 'register']);
Route::Post('/login', [UserController::class, 'login']);
Route::Get('/posts', [PostController::class, 'get']);
Route::Get('/user/{user}', [PostController::class, 'getByUser']);

Route::middleware(\App\Http\Middleware\TokenCheck::class)->group(function () {
    Route::Get('/logout', [UserController::class, 'logout']);
    Route::Post('/posts', [PostController::class, 'store']);
    Route::Patch('/posts/{post_id}', [PostController::class, 'update']);
    Route::Delete('/posts/{post_id}', [PostController::class, 'destroy']);
    Route::Post('/posts/{post_id}/like', [PostController::class, 'like']);
    Route::Delete('/posts/{post_id}/like', [PostController::class, 'unlike']);
});

