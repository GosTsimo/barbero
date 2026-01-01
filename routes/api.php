<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

// Routes publiques (sans authentification)
Route::post('/auth/register', [AuthController::class, 'register'])
    ->middleware('throttle:register');
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');

// Routes de réinitialisation de mot de passe (publiques, sans token)
Route::post('/auth/password/reset', [AuthController::class, 'sendPasswordResetLink'])
    ->middleware('throttle:password-reset-request')
    ->name('auth.password-reset');
Route::post('/auth/password/verify-code', [AuthController::class, 'verifyResetCode'])
    ->middleware('throttle:password-reset-verify')
    ->name('auth.password-verify-code');
Route::post('/auth/password/confirm-reset', [AuthController::class, 'confirmPasswordReset'])
    ->middleware('throttle:password-reset-request')
    ->name('auth.password-confirm-reset');

// Routes protégées (avec authentification Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::post('/auth/add-barber-role', [AuthController::class, 'addBarberRole'])
        ->middleware('throttle:add-role')
        ->name('auth.add-barber-role');
    Route::post('/auth/add-salon-owner-role', [AuthController::class, 'addSalonOwnerRole'])
        ->middleware('throttle:add-role')
        ->name('auth.add-salon-owner-role');

    // Routes supplémentaires protégées (avec rate limiting global)
    Route::middleware('throttle:protected')->group(function () {
        Route::apiResource('users', \App\Http\Controllers\UserController::class);
        Route::apiResource('services', \App\Http\Controllers\ServiceController::class);
        Route::apiResource('appointments', \App\Http\Controllers\AppointmentController::class);
        Route::apiResource('barbers', \App\Http\Controllers\BarberController::class);
        Route::apiResource('reviews', \App\Http\Controllers\ReviewController::class);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
