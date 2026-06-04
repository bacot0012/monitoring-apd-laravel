<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServerController;

// ...existing API routes...

// YOLO server control (no auth required)
Route::post('/run-yolo-server', [ServerController::class, 'runYoloServer']);
