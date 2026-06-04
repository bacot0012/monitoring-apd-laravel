
<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\DetectionController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\LabelingController;
use App\Http\Controllers\DashboardHistoryController;
use App\Http\Controllers\ViolationsController;
use App\Http\Controllers\AlarmSettingController;

use App\Http\Controllers\Auth\LoginController;

// Public routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

Route::get('/', [DetectionController::class, 'index']);
Route::get('/dashboard', [DetectionController::class, 'index'])->name('dashboard');
    // Simple laporan route (Blade view). Controller-based report routes exist at /report.
    Route::get('/laporan', function () {
        return view('laporan');
    })->name('laporan');
Route::post('/detect', [DetectionController::class, 'detect']);
Route::get('/report', [DashboardHistoryController::class, 'report'])->name('report');
Route::get('/report/export-pdf', [DashboardHistoryController::class, 'exportPdf'])->name('report.export-pdf');
Route::get('/report/export-excel', [DashboardHistoryController::class, 'exportExcel'])->name('report.export-excel');

Route::get('/training', [TrainingController::class, 'index'])->name('training.index');
Route::post('/training/start', [TrainingController::class, 'start'])->name('training.start');
Route::post('/training/stop', [TrainingController::class, 'stop'])->name('training.stop');
Route::get('/training/status', [TrainingController::class, 'status'])->name('training.status');

Route::get('/labeling', [LabelingController::class, 'index'])->name('labeling.index');
Route::post('/labeling/save', [LabelingController::class, 'save'])->name('labeling.save');
Route::post('/labeling/upload', [LabelingController::class, 'upload'])->name('labeling.upload');
Route::post('/labeling/delete', [LabelingController::class, 'delete'])->name('labeling.delete');
Route::post('/labeling/valid', [LabelingController::class, 'markAsValid'])->name('labeling.valid');

Route::get('/violations', [ViolationsController::class, 'index'])->name('violations.index');
Route::get('/violations/media/{filename}', [ViolationsController::class, 'media'])
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('violations.media');
Route::delete('/violations/{filename}', [ViolationsController::class, 'destroy'])
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('violations.destroy');

Route::get('/settings/alarm', [AlarmSettingController::class, 'edit'])->name('alarm-settings.edit');
Route::post('/settings/alarm', [AlarmSettingController::class, 'update'])->name('alarm-settings.update');

    // ESP32-CAM MJPEG stream proxy
    Route::get('/esp32-stream', [DetectionController::class, 'esp32Stream'])->name('esp32.stream');
});
