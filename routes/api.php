<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabelingController;
use App\Http\Controllers\AnnotationController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\DetectionController;
use App\Http\Controllers\BuzzerController;
use App\Http\Controllers\DashboardHistoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// System health check (does not require camera)
Route::get('/health', [DetectionController::class, 'health']);

// ESP32-CAM integration routes
Route::get('/capture-detect', [DetectionController::class, 'captureAndDetect']);
Route::post('/capture-detect', [DetectionController::class, 'captureAndDetect']);
Route::get('/test-detect', [DetectionController::class, 'testDetect']);
Route::post('/upload-camera', [DetectionController::class, 'detectApi']);
Route::post('/detect', [DetectionController::class, 'detectApi']);
Route::get('/latest-photo', [DetectionController::class, 'getLatestPhoto'])->name('detection.latest-photo');
Route::get('/latest-photo-meta', [DetectionController::class, 'getLatestPhotoMeta'])->name('detection.latest-photo-meta');
Route::get('/buzzer/status', [BuzzerController::class, 'status']);
Route::post('/buzzer/mute', [BuzzerController::class, 'setMute']);
Route::get('/dashboard/history', [DashboardHistoryController::class, 'show']);
Route::post('/dashboard/history', [DashboardHistoryController::class, 'store']);
Route::get('/violations', [DetectionController::class, 'listViolations']);
Route::post('/save-video', [DetectionController::class, 'saveVideo']);

// Annotation API routes (public for web labeling)
Route::get('/annotation/images', [AnnotationController::class, 'listImages']);
Route::get('/annotation/labels/{folder}/{filename}', [AnnotationController::class, 'getLabels']);
Route::get('/annotation/image/{folder}/{filename}', [AnnotationController::class, 'getImage']);

// YOLO server control (no auth required)
Route::get('/server/status', [ServerController::class, 'status']);
Route::post('/server/start-yolo', [ServerController::class, 'start']);
// Server control API routes (protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/server/start', [ServerController::class, 'start']);
});

// Camera IP configuration (no auth required for web interface)
Route::post('/change-camera-ip', [DetectionController::class, 'changeCameraIp']);

// Training status API for AJAX polling
use App\Http\Controllers\TrainingController;
Route::get('/training/status', [TrainingController::class, 'status']);
