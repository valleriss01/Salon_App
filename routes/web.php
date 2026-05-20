<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('client')->name('client.')->middleware(['auth', 'role:client'])->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
    Route::get('/booking', [ClientController::class, 'bookingStep1'])->name('booking');
    Route::get('/booking/master', [ClientController::class, 'bookingStep2'])->name('booking.master');
    Route::get('/booking/time', [ClientController::class, 'bookingStep3'])->name('booking.time');
    Route::post('/booking', [ClientController::class, 'storeBooking'])->name('booking.store');
    Route::patch('/appointment/{appointment}/cancel', [ClientController::class, 'cancelAppointment'])->name('appointment.cancel');
});

Route::prefix('master')->name('master.')->middleware(['auth', 'role:master'])->group(function () {
    Route::get('/schedule', [MasterController::class, 'schedule'])->name('schedule');
    
    Route::get('/leave-form', [MasterController::class, 'leaveForm'])->name('leave.form');
    Route::post('/leave', [MasterController::class, 'storeLeave'])->name('leave.store');
    Route::get('/my-leaves', [MasterController::class, 'myLeaves'])->name('leaves');
    
    Route::get('/earnings', [MasterController::class, 'earnings'])->name('earnings');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{service}/edit', [AdminController::class, 'editService'])->name('services.edit');
    Route::put('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'destroyService'])->name('services.destroy');

    Route::get('/masters', [AdminController::class, 'masters'])->name('masters');
    Route::post('/masters', [AdminController::class, 'storeMaster'])->name('masters.store');
    Route::get('/masters/{master}/edit', [AdminController::class, 'editMaster'])->name('masters.edit');
    Route::put('/masters/{master}', [AdminController::class, 'updateMaster'])->name('masters.update');
    Route::delete('/masters/{master}', [AdminController::class, 'destroyMaster'])->name('masters.destroy');

    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
    Route::patch('/appointments/{appointment}', [AdminController::class, 'updateAppointmentStatus'])->name('appointment.update');
    
    Route::get('/leaves', [AdminController::class, 'leaves'])->name('leaves');
    Route::patch('/leaves/{leave}', [AdminController::class, 'updateLeave'])->name('leaves.update');
    
    Route::get('/earnings', [AdminController::class, 'earnings'])->name('earnings');
    Route::get('/earnings/export', [AdminController::class, 'exportEarnings'])->name('earnings.export');
});