<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParcelController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\PaymentController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
   // roles 
    Route::get('/roles', [RoleController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // 📦 Parcels
    Route::get('/parcels', [ParcelController::class, 'index']);
    Route::get('/parcels/{parcel}', [ParcelController::class, 'show']);
    Route::post('/parcels', [ParcelController::class, 'store']);
    Route::post('/parcels/{parcel}/cancel', [ParcelController::class, 'cancel']);

    // 🚚 Deliveries
    Route::post('/deliveries/assign', [DeliveryController::class, 'assign']);
    Route::patch('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus']);
    Route::get('/deliveries/my', [DeliveryController::class, 'myDeliveries']);

    // 💰 Payments
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments', [PaymentController::class, 'store']);
    
    // users
    Route::get('/users', [UserController::class, 'index']);
    // Agents
    Route::get('/agents', [AgentController::class, 'index']);
    
});

