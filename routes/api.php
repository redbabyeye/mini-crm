<?php

use App\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);
