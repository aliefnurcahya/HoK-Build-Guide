<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HeroController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\ArcanaController;
use App\Http\Controllers\Api\BuildController;
use App\Http\Controllers\Api\TierListController;
use App\Http\Controllers\Api\PatchNoteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Authentication API
Route::post('/auth/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
});

// Heroes API
Route::get('/heroes', [HeroController::class, 'index']);
Route::get('/heroes/{id}', [HeroController::class, 'show']);
Route::get('/heroes/{id}/builds', [HeroController::class, 'builds']);

// Items API
Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{id}', [ItemController::class, 'show']);

// Arcanas API
Route::get('/arcanas', [ArcanaController::class, 'index']);
Route::get('/arcanas/{id}', [ArcanaController::class, 'show']);

// Builds API
Route::get('/builds', [BuildController::class, 'index']);
Route::get('/builds/{id}', [BuildController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/builds', [BuildController::class, 'store']);
    Route::put('/builds/{id}', [BuildController::class, 'update']);
    Route::delete('/builds/{id}', [BuildController::class, 'destroy']);
});

// Tier Lists API
Route::get('/tierlist/latest', [TierListController::class, 'latest']);
Route::get('/tierlist/{id}', [TierListController::class, 'show']);

// Patch Notes API
Route::get('/patch-notes', [PatchNoteController::class, 'index']);
