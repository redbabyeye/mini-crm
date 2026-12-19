<?php

use App\ClientController;
use App\HealthController;
use App\ManagerAuth;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);

Route::pattern('id', '[0-9]+');
Route::middleware(ManagerAuth::class)->group(function () {
    Route::get('/clients', [ClientController::class, 'index']);
    Route::get('/clients/{id}', [ClientController::class, 'show']);
    Route::post('/clients', [ClientController::class, 'store']);
});
