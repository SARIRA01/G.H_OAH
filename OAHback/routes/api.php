<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\RoomTypeController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PublicInfoController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\DashboardController;


// ==========================================
// PUBLIC ROUTES
// ==========================================

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Room Types
Route::get('/room-types', [RoomTypeController::class, 'index']);
Route::get('/room-types/{id}', [RoomTypeController::class, 'show']);

// Rooms
Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/availability', [RoomController::class, 'availability']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);

// Hotel Information
Route::get('/public-info', [PublicInfoController::class, 'index']);

// Contact
Route::post('/contact', [ContactController::class, 'store']);


// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);


    // ======================================
    // CLIENT ROUTES
    // ======================================

    Route::middleware('role:client')->group(function () {

        // Profile
        Route::get('/profile', [ClientController::class, 'profile']);
        Route::patch('/profile', [ClientController::class, 'updateProfile']);

        // Reservations
        Route::get('/reservations', [ReservationController::class, 'index']);
        Route::post('/reservations', [ReservationController::class, 'store']);
        Route::get('/reservations/{id}', [ReservationController::class, 'show']);
        Route::patch('/reservations/{id}/cancel', [ReservationController::class, 'cancel']);

        // Payments
        Route::get('/payments', [PaymentController::class, 'index']);
        Route::post('/payments', [PaymentController::class, 'store']);
        Route::get('/payments/{id}', [PaymentController::class, 'show']);
    });


    // ======================================
    // RECEPTIONIST + ADMIN ROUTES
    // ======================================

    Route::middleware('role:receptionist,admin')->group(function () {

        // Reservation Management
        Route::get('/admin/reservations', [ReservationController::class, 'adminIndex']);
        Route::get('/admin/reservations/{id}', [ReservationController::class, 'adminShow']);
        Route::patch('/admin/reservations/{id}/confirm', [ReservationController::class, 'confirm']);
        Route::patch('/admin/reservations/{id}/check-in', [ReservationController::class, 'checkIn']);
        Route::patch('/admin/reservations/{id}/check-out', [ReservationController::class, 'checkOut']);

        // Client Management
        Route::get('/admin/clients', [ClientController::class, 'index']);
        Route::get('/admin/clients/{id}', [ClientController::class, 'show']);

        // Employee Management
        Route::get('/admin/employees', [EmployeeController::class, 'index']);
        Route::get('/admin/employees/{id}', [EmployeeController::class, 'show']);

        // Contact Management
        Route::get('/admin/contacts', [ContactController::class, 'index']);
        Route::get('/admin/contacts/{id}', [ContactController::class, 'show']);
        Route::patch('/admin/contacts/{id}', [ContactController::class, 'update']);

        // On-site Payment
        Route::patch('/payments/{id}/confirm-onsite', [PaymentController::class, 'confirmOnSite']);

        // Invoices
        Route::get('/invoices', [InvoiceController::class, 'index']);
        Route::get('/invoices/{id}', [InvoiceController::class, 'show']);
        Route::post('/invoices', [InvoiceController::class, 'store']);
    });


    // ======================================
    // ADMIN ONLY ROUTES
    // ======================================

    Route::middleware('role:admin')->group(function () {

        // Client Management
        Route::patch('/admin/clients/{id}', [ClientController::class, 'update']);

        // Employee Management
        Route::post('/admin/employees', [EmployeeController::class, 'store']);
        Route::patch('/admin/employees/{id}', [EmployeeController::class, 'update']);
        Route::delete('/admin/employees/{id}', [EmployeeController::class, 'destroy']);

        // Room Management
        Route::post('/admin/rooms', [RoomController::class, 'store']);
        Route::patch('/admin/rooms/{id}', [RoomController::class, 'update']);
        Route::delete('/admin/rooms/{id}', [RoomController::class, 'destroy']);

        // Room Type Management
        Route::post('/admin/room-types', [RoomTypeController::class, 'store']);
        Route::patch('/admin/room-types/{id}', [RoomTypeController::class, 'update']);
        Route::delete('/admin/room-types/{id}', [RoomTypeController::class, 'destroy']);

        // Contact Management
        Route::delete('/admin/contacts/{id}', [ContactController::class, 'destroy']);

        // Dashboard
        Route::get('/admin/dashboard', [DashboardController::class, 'index']);
    });

});
