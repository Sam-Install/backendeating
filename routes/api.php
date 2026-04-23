<?php

use App\Http\Controllers\Api\AdminOrderController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FoodController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\TopMenuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC routes (no auth) ───────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Public read-only food routes (used by storefront + admin dashboard GET)
Route::get('/foods',         [FoodController::class, 'index']);
Route::get('/foods/{food}',  [FoodController::class, 'show']);

// FIX: moved outside auth:sanctum — TopDishes.jsx fetches this without a token
Route::get('/top-menu', [TopMenuController::class, 'index']);


// ─── AUTHENTICATED routes ──────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me',             [AuthController::class, 'me']);
    Route::post('/logout',        [AuthController::class, 'logout']);
    Route::delete('/delete-account', [AuthController::class, 'deleteAccount']);

    // Top menu CRUD (auth required for write operations)
    Route::post('/top-menu',              [TopMenuController::class, 'store']);
    Route::get('/top-menu/{topMenu}',     [TopMenuController::class, 'show']);
    Route::put('/top-menu/{topMenu}',     [TopMenuController::class, 'update']);
    Route::delete('/top-menu/{topMenu}',  [TopMenuController::class, 'destroy']);

    // User dashboard guard
    Route::get('/user/dashboard', function () {
        return response()->json(['message' => 'Welcome User Dashboard']);
    })->middleware('role:user');

    // Admin dashboard guard
    Route::get('/admin/dashboard', function () {
        return response()->json(['message' => 'Welcome Admin Dashboard']);
    })->middleware('role:admin');

  // Orders — customers only, admins blocked
Route::post('/orders', [OrderController::class, 'store'])->middleware('role:user');
Route::get('/user/orders',            [OrderController::class, 'userOrders']);
Route::get('/user/orders/{id}',       [OrderController::class, 'show']);
Route::patch('/orders/{id}/received', [OrderController::class, 'markReceived']);

    // ─── ADMIN routes ──────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/users',                    [AdminOrderController::class, 'users']);
        Route::get('/users/{id}/orders',        [AdminOrderController::class, 'userOrders']);
        Route::get('/orders',                   [AdminOrderController::class, 'allOrders']);
        Route::patch('/orders/{id}/status',     [AdminOrderController::class, 'updateStatus']);

        // Top menus listing for admin dashboard
        Route::get('/top-menus', [TopMenuController::class, 'adminIndex']);

        // FIX: Foods write operations — protected under admin middleware
        // GET /api/admin/menus  — alias for admin listing (optional, same as public /api/foods)
        Route::get('/menus',          [FoodController::class, 'index']);
        Route::post('/foods',         [FoodController::class, 'store']);
        Route::post('/foods/{food}',  [FoodController::class, 'update']);   // _method=PUT via FormData
        Route::delete('/foods/{food}', [FoodController::class, 'destroy']);
    });

});