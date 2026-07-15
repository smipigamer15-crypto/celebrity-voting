<?php

use App\Http\Controllers\Api\VoteController;
use App\Http\Controllers\Api\CelebrityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Публічні маршрути
    Route::get('/pair', [VoteController::class, 'getPair']);
    Route::post('/vote', [VoteController::class, 'vote']);
    Route::get('/rating', [VoteController::class, 'getRating']);
    Route::get('/celebrity/{id}', [VoteController::class, 'getCelebrity']);
    
    // Пошук
    Route::get('/celebrities/search', [CelebrityController::class, 'search']);
    
    // Адмін маршрути
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
        Route::post('/celebrities', [CelebrityController::class, 'store']);
        Route::put('/celebrities/{id}', [CelebrityController::class, 'update']);
        Route::delete('/celebrities/{id}', [CelebrityController::class, 'destroy']);
        Route::post('/celebrities/bulk', [CelebrityController::class, 'bulkStore']);
    });
});