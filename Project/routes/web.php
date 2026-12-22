<?php

use App\Http\Controllers\AdminStaffController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GardenController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ServicePricingController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| GardenCare Management System Routes
|
*/

// Public Botanical Landing Page (Matching Homepage Mockup)
Route::get('/', [GardenController::class, 'home'])->name('home');

// Dynamic Service Details Page (Named route for all service cards)
Route::get('/services/{slug}', [GardenController::class, 'serviceShow'])->name('services.show');

// Public Customer Booking Submission Route (With Server Validation & CSRF)
Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('bookings.store');

// Authentication & Password Recovery Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.post');

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected Admin Routes (Requires Authenticated Admin Role)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Executive Dashboard overview
    Route::get('/dashboard', [GardenController::class, 'dashboard'])->name('dashboard');

    // RESTful resource routes for Gardens (index, create, store, show, edit, update, destroy)
    Route::resource('gardens', GardenController::class);

    // Maintenance Task Management Routes
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::patch('/maintenance/{maintenance}/status', [MaintenanceController::class, 'updateStatus'])->name('maintenance.updateStatus');
    Route::delete('/maintenance/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenance.destroy');

    // Customer Service Booking Management Routes
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::patch('/bookings/{booking}/quotation', [BookingController::class, 'updateQuotation'])->name('bookings.updateQuotation');
    Route::post('/bookings/{booking}/schedule-task', [BookingController::class, 'scheduleTask'])->name('bookings.scheduleTask');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Admin Garden-Size Service Pricing Controls
    Route::get('/pricing', [ServicePricingController::class, 'index'])->name('pricing.index');
    Route::patch('/pricing/{service}', [ServicePricingController::class, 'update'])->name('pricing.update');

    // Admin Staff / Gardener Account Management
    Route::get('/staff-management', [AdminStaffController::class, 'index'])->name('admin.staff.index');
    Route::post('/staff-management', [AdminStaffController::class, 'store'])->name('admin.staff.store');
    Route::delete('/staff-management/{staff}', [AdminStaffController::class, 'destroy'])->name('admin.staff.destroy');
});

// Protected Customer Portal Routes (Requires Authenticated Customer Role)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [CustomerController::class, 'bookings'])->name('bookings.index');
    Route::get('/bookings/{booking}', [CustomerController::class, 'showBooking'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel-request', [CustomerController::class, 'requestCancellation'])->name('bookings.cancelRequest');
    Route::get('/history', [CustomerController::class, 'history'])->name('history');
    Route::get('/profile', [CustomerController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profile/password', [CustomerController::class, 'updatePassword'])->name('profile.password');
});

// Protected Staff / Gardener Portal Routes (Requires Authenticated Staff Role)
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/tasks', [StaffController::class, 'tasks'])->name('tasks.index');
    Route::patch('/tasks/{maintenance}/status', [StaffController::class, 'updateTaskStatus'])->name('tasks.updateStatus');
});
