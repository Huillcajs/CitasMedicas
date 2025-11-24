<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicalHistoryController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// RUTAS CRUD ESTÁNDAR (Administradores/Clínica)
Route::resource('patients', PatientController::class);
Route::resource('doctors', DoctorController::class);
Route::resource('appointments', AppointmentController::class);

// RUTAS PERSONALIZADAS
Route::get('/reports/summary', [ReportController::class, 'summary'])->name('reports.summary');

Route::get('appointments/{appointment}/history/create', [MedicalHistoryController::class, 'create'])->name('histories.create');
Route::post('appointments/{appointment}/history', [MedicalHistoryController::class, 'store'])->name('histories.store');
Route::get('appointments/{appointment}/history', [MedicalHistoryController::class, 'show'])->name('histories.show');

Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/performance', [ReportController::class, 'doctorPerformance'])->name('reports.performance');
Route::get('/reports/summary', [ReportController::class, 'summary'])->name('reports.summary');