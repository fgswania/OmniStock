<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────────
// Self-registration always creates a STAFF account.
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // ── Dashboard stats (all roles) ───────────────────────────────────────────
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])
        ->middleware('role:admin,manager,staff');

    // ── Users ─────────────────────────────────────────────────────────────────
    // Admin + Manager: list and create users (with their own role restrictions enforced in the controller)
    Route::get('/users',                        [UserController::class, 'index'])
        ->middleware('role:admin,manager');

    Route::post('/users',                       [UserController::class, 'store'])
        ->middleware('role:admin,manager');

    Route::get('/users/{user}',                 [UserController::class, 'show'])
        ->middleware('role:admin,manager');

    Route::put('/users/{user}',                 [UserController::class, 'update'])
        ->middleware('role:admin,manager');

    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->middleware('role:admin,manager');

    // Admin only: delete a user
    Route::delete('/users/{user}',              [UserController::class, 'destroy'])
        ->middleware('role:admin');

    // ── Products ──────────────────────────────────────────────────────────────
    Route::get('/products',           [ProductController::class, 'index'])
        ->middleware('role:admin,manager,staff');

    Route::post('/products',          [ProductController::class, 'store'])
        ->middleware('role:admin,manager');

    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->middleware('role:admin,manager,staff');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('role:admin,manager');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('role:admin');
});
