<?php

use App\Http\Controllers\Api\SkillController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('skills')->group(function () {
    Route::get('/', [SkillController::class, 'index']);
    Route::get('/statistics', [SkillController::class, 'statistics']);
    Route::get('/{id}', [SkillController::class, 'show']);
    Route::post('/', [SkillController::class, 'store']);
    Route::put('/{id}', [SkillController::class, 'update']);
    Route::patch('/{id}', [SkillController::class, 'update']);
    Route::delete('/{id}', [SkillController::class, 'destroy']);
    Route::post('/{id}/archive', [SkillController::class, 'archive']);
});

// Protected routes (if you want to add authentication later)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
