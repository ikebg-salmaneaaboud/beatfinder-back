<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeatController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IpLogController;
use App\Http\Controllers\CartController;


Route::get('/test', function () {
    return response()->json([
        'message' => 'Conexión exitosa con la API',
        'status' => 'OK'
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/storeip', [IpLogController::class, 'storeIpLog']);

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['signed'])->name('verification.verify');

Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])
    ->middleware(['throttle:6,1'])->name('verification.send');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/profile', [ProfileController::class, 'getUserProfile']);
    Route::put('/update-profile/{id}', [ProfileController::class, 'updateUserProfile']);
    
    Route::middleware('role:producer')->group(function () {
        Route::post('/beat-upload', [BeatController::class, 'uploadBeat']);
        Route::get('/beats/my', [BeatController::class, 'myBeats']);
    });

    Route::middleware('role:client')->group(function () {
        Route::post('/beats/purchase', [BeatController::class, 'purchaseBeat']);
        Route::get('/cart', [CartController::class, 'getCart']);
        Route::post('/cart/add', [CartController::class, 'addToCart']);
        Route::post('/cart/remove', [CartController::class, 'removeFromCart']);
    });
});

Route::get('/beats', [BeatController::class, 'index']);
Route::get('/beat/{id}', [BeatController::class, 'getBeat']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/user/{id}', [AdminController::class, 'getUser']);
    Route::put('/update-user/{id}', [AdminController::class, 'updateUser']);
    Route::get('/admin/stats', [AdminController::class, 'getStats']);
    Route::put('/users/{id}/status', [UserController::class, 'updateUserStatus']);
    Route::get('/users', [UserController::class, 'getUsers']);
    Route::put('/beats/{id}/status', [BeatController::class, 'updateBeatStatus']);
});



