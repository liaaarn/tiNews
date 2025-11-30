<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes - tidak perlu authentication
Route::post('/user/register', [AuthController::class, 'userRegister']);
Route::post('/user/login', [AuthController::class, 'userLogin']);
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

// Public news routes - bisa diakses tanpa login
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);
Route::get('/news/{newsID}/comments', [CommentController::class, 'index']);

// Protected routes - perlu authentication
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user/profile', [AuthController::class, 'userProfile']);
    
    // User profile management
    Route::put('/user/profile', [UserController::class, 'updateProfile']);
    Route::post('/user/change-password', [UserController::class, 'changePassword']);
    
    // News routes (user operations)
    Route::post('/news', [NewsController::class, 'store']);
    Route::put('/news/{id}', [NewsController::class, 'update']);
    Route::delete('/news/{id}', [NewsController::class, 'destroy']);
    Route::post('/news/{id}/like', [NewsController::class, 'like']);
    Route::post('/news/{id}/share', [NewsController::class, 'share']);
    Route::get('/user/{userID}/news', [NewsController::class, 'getUserNews']);
    
    // Comment routes (user operations)
    Route::post('/news/{id}/comment', [CommentController::class, 'store']);
    Route::put('/comments/{id}', [CommentController::class, 'update']);
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
    Route::get('/user/{userID}/comments', [CommentController::class, 'getUserComments']);
});

// Admin only routes - perlu admin privileges
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // User management
    Route::get('/users', [AdminController::class, 'getUsers']);
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
    
    // Comment management
    Route::get('/comments', [AdminController::class, 'getAllComments']);
    Route::put('/comments/{id}/status', [AdminController::class, 'updateCommentStatus']);
    
    // News management
    Route::get('/news', [AdminController::class, 'getAllNews']);
    Route::delete('/news/{id}', [AdminController::class, 'deleteNews']);
    
    // Dashboard stats
    Route::get('/dashboard-stats', [AdminController::class, 'dashboardStats']);
});

// Test route
Route::get('/test', function () {
    return response()->json([
        'message' => 'API TI Unpad News Hub is working!',
        'timestamp' => now()
    ]);
});