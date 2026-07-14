<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('base');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('appointments', [App\Http\Controllers\AppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('appointments/create', [App\Http\Controllers\AppointmentController::class, 'create'])->name('admin.appointments.create');
    Route::post('appointments', [App\Http\Controllers\AppointmentController::class, 'store'])->name('admin.appointments.store');
    Route::get('appointments/{appointment}/edit', [App\Http\Controllers\AppointmentController::class, 'edit'])->name('admin.appointments.edit');
    Route::put('appointments/{appointment}', [App\Http\Controllers\AppointmentController::class, 'update'])->name('admin.appointments.update');
    Route::delete('appointments/{appointment}', [App\Http\Controllers\AppointmentController::class, 'destroy'])->name('admin.appointments.destroy');
    Route::get('appointments/{appointment}', [App\Http\Controllers\AppointmentController::class, 'show'])->name('admin.appointments.show');
    });

require __DIR__.'/auth.php';
