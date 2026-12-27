<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserCollectionController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. PUBLIC ROUTES (Tanpa Token)
// ==========================================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Katalog media bisa dilihat publik
Route::apiResource('media', MediaController::class)->only(['index', 'show']);


// ==========================================
// 2. PROTECTED ROUTES (Wajib Login / Token JWT)
// ==========================================
Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Endpoint simpan media dari katalog API (Kitsu/TVMaze) ke DB saat user klik "+ Koleksi"
    Route::post('/media/sync-catalog', [MediaController::class, 'syncCatalog']);

    Route::get('/users/{user}/collection', [UserCollectionController::class, 'showCollection']);
    Route::post('/users/{user}/collection', [UserCollectionController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserCollectionController::class, 'removeFromCollection']);

    Route::middleware('role:creator')->prefix('creator-studio')->group(function () {
        Route::apiResource('media', MediaController::class)->except(['index', 'show']);
    });
});
