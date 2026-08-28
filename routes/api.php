<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FoodController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ConsumedFoodController;
use App\Http\Controllers\Api\ImageUploadController;


// ── Auth Public ───────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// ── Auth Protected ────────────────────────────────────────────
Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
});

// ── Foods (Public) ────────────────────────────────────────────
Route::prefix('foods')->group(function () {
    Route::get('/',               [FoodController::class, 'index']);
    Route::post('/',              [FoodController::class, 'store']);
    Route::get('/barcode/{code}', [FoodController::class, 'findByBarcode']);
    Route::post('/compare',       [FoodController::class, 'compare']);
    Route::get('/{id}',           [FoodController::class, 'show']);
});


// ── Consumed Foods (Protected) ─────────────────────────────────
Route::middleware('auth:sanctum')->prefix('consumed')->group(function () {
    Route::get('/',        [ConsumedFoodController::class, 'index']);
    Route::post('/',       [ConsumedFoodController::class, 'store']);
    Route::delete('/{id}', [ConsumedFoodController::class, 'destroy']);
});

// ── Upload (Protected) ─────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/upload/food-image', [ImageUploadController::class, 'uploadFoodImage']);
});

// ── Favorites (Protected) ─────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/favorites',                 [FavoriteController::class, 'index']);
    Route::post('/favorites',                [FavoriteController::class, 'store']);
    Route::get('/favorites/check/{food_id}', [FavoriteController::class, 'check']);  // ← HARUS DI ATAS
    Route::delete('/favorites/{food_id}',    [FavoriteController::class, 'destroy']);
});