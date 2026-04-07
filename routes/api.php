<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/admin-only', function () {
        return response()->json([
            'message' => 'Halo admin',
        ]);
    })->middleware('role:admin');

    Route::get('/post-create', function () {
        return response()->json([
            'message' => 'Boleh create post',
        ]);
    })->middleware('permission:post.create');

    Route::apiResource('posts', PostController::class);
});