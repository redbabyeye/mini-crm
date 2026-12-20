<?php

use App\ActivityController;
use App\ClientController;
use App\DealController;
use App\HealthController;
use App\ManagerAuth;
use App\NoteController;
use App\SalesController;
use App\StageController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);

Route::pattern('id', '[0-9]+');
Route::middleware(ManagerAuth::class)->group(function () {
    Route::get('/clients', [ClientController::class, 'index']);
    Route::get('/clients/{id}', [ClientController::class, 'show']);
    Route::patch('/clients/{id}', [ClientController::class, 'update']);
    Route::post('/clients', [ClientController::class, 'store']);
    Route::get('/deals', [DealController::class, 'index']);
    Route::get('/deals/{id}', [DealController::class, 'show']);
    Route::post('/deals', [DealController::class, 'store']);
    Route::patch('/deals/{id}/stage', StageController::class);
    Route::get('/activities', [ActivityController::class, 'index']);
    Route::post('/activities', [ActivityController::class, 'store']);
    Route::get('/activities/{id}', [ActivityController::class, 'show']);
    Route::patch('/activities/{id}/complete', [ActivityController::class, 'complete']);
    Route::post('/clients/{id}/notes', NoteController::class);
    Route::get('/sales', SalesController::class);
});
