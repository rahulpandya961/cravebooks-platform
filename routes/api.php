<?php

use Illuminate\Support\Facades\Route;
use App\Enums\RoleEnum;
use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Author\BookController;
use App\Http\Controllers\Api\Author\PromotionController;
use App\Http\Controllers\Api\Public\ContactController;
use App\Http\Controllers\Api\Public\NewsletterController;
use App\Http\Controllers\Api\Public\PublicBookController;


// Public endpoints
Route::get('/books/featured', [PublicBookController::class, 'featured']);
Route::get('/books', [PublicBookController::class, 'index']);
Route::get('/books/{book}', [PublicBookController::class, 'show']);
Route::post('/newsletter', [NewsletterController::class, 'store']);
Route::post('/contact', [ContactController::class, 'store']);

// Auth endpoints
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Author routes
    Route::prefix('author')->middleware('role:' . RoleEnum::AUTHOR->value)->group(function () {
        Route::get('/books', [BookController::class, 'index']);
        Route::post('/books', [BookController::class, 'store']);
        Route::put('/books/{book}', [BookController::class, 'update']);
        Route::delete('/books/{book}', [BookController::class, 'destroy']);
        Route::get('/promotion-plans', [PromotionController::class, 'plans']);
        Route::get('/promotions', [PromotionController::class, 'index']);
        Route::post('/promotions', [PromotionController::class, 'store']);
    });

    // Admin routes
    Route::prefix('admin')->middleware('role:' . RoleEnum::ADMIN->value)->group(function () {
        Route::get('/authors', [AdminDashboardController::class, 'authors']);
        Route::get('/orders', [AdminDashboardController::class, 'orders']);
        Route::get('/inquiries', [AdminDashboardController::class, 'inquiries']);
        Route::post('/inquiries/{inquiry}/reply', [AdminDashboardController::class, 'replyInquiry']);
        Route::get('/subscribers', [AdminDashboardController::class, 'subscribers']);
    });
});