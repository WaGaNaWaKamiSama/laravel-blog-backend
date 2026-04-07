<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ContractController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserRoleController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{slug}', [PostController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);
Route::get('/contracts', [ContractController::class, 'index']);
Route::get('/contracts/{slug}', [ContractController::class, 'show']);
Route::get('/posts/{post_id}/comments', [CommentController::class, 'index']);
// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    Route::post('/posts', [PostController::class, 'store']);
    Route::post('/posts/{id}', [PostController::class, 'update']);
    Route::post('/posts/{post_id}/comments', [CommentController::class, 'store']);
    
    // Role Management Routes (Admin only)
    Route::middleware('role:super_admin|admin')->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::get('/permissions', [RoleController::class, 'permissions']);
        Route::post('/users/{user}/assign-role', [UserRoleController::class, 'assignRole']);
        Route::delete('/users/{user}/roles/{role}', [UserRoleController::class, 'removeRole']);
        Route::get('/users/{user}/roles', [UserRoleController::class, 'getUserRoles']);
    });
});
