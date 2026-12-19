<?php

use App\Http\Controllers\Admin\ScheduleUploadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AnomalyController;
use App\Http\Controllers\Admin\ScheduleManageController;
use App\Http\Controllers\Admin\ScheduleExceptionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\StudentRoomController;
use App\Http\Controllers\StudentSettingController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/ruang-kosong', [StudentRoomController::class, 'index'])->name('student.rooms');
    Route::get('/pengaturan', [StudentSettingController::class, 'edit'])->name('settings.edit');
    Route::patch('/pengaturan', [StudentSettingController::class, 'update'])->name('settings.update');
    
});

// Panel admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/jadwal', [ScheduleManageController::class, 'index'])->name('schedules');
    Route::post('/jadwal', [ScheduleManageController::class, 'store'])->name('schedules.store');
    Route::patch('/jadwal/{schedule}', [ScheduleManageController::class, 'update'])->name('schedules.update');
    Route::delete('/jadwal/{schedule}', [ScheduleManageController::class, 'destroy'])->name('schedules.destroy');

    Route::get('/jadwal/unggah', [ScheduleUploadController::class, 'create'])->name('upload');
    Route::post('/jadwal/unggah', [ScheduleUploadController::class, 'store'])->name('upload.store');
    Route::post('/jadwal/setujui', [ScheduleUploadController::class, 'approve'])->name('approve');
    Route::delete('/jadwal/belum-disetujui', [ScheduleUploadController::class, 'discard'])->name('discard');

    // Peringatan anomali
    Route::get('/anomali', [AnomalyController::class, 'index'])->name('anomalies');
    Route::patch('/anomali/{anomaly}', [AnomalyController::class, 'decide'])->name('anomalies.decide');
    Route::patch('/jadwal/{schedule}/perbaiki', [AnomalyController::class, 'fix'])->name('anomalies.fix');

    Route::get('/pengecualian', [ScheduleExceptionController::class, 'index'])->name('exceptions');
    Route::post('/pengecualian', [ScheduleExceptionController::class, 'store'])->name('exceptions.store');
    Route::delete('/pengecualian/{exception}', [ScheduleExceptionController::class, 'destroy'])->name('exceptions.destroy');
});

require __DIR__.'/auth.php';