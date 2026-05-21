<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CampaignController;
use App\Http\Controllers\Api\V1\ContentController;
use App\Http\Controllers\Api\V1\ForumController;
use App\Http\Controllers\Api\V1\MchongoController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
        'app' => 'M-Konekt API',
        'time' => now()->toIso8601String(),
    ]));

    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/otp/send', [AuthController::class, 'sendOtp']);
        Route::post('/otp/verify', [AuthController::class, 'verifyOtp']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/profile', [AuthController::class, 'profile']);
            Route::put('/profile', [AuthController::class, 'updateProfile']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::get('/products/categories', [ProductController::class, 'categories']);
    Route::get('/products', [ProductController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/products/my-listings', [ProductController::class, 'myListings']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    });


    Route::get('/products/{product}', [ProductController::class, 'show']);

    Route::get('/campaigns', [CampaignController::class, 'index']);
    Route::get('/campaigns/{campaign:slug}', [CampaignController::class, 'show']);

    Route::get('/mchongo/winners', [MchongoController::class, 'winners']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/mchongo/enter', [MchongoController::class, 'enter']);
        Route::get('/mchongo/my-status', [MchongoController::class, 'myStatus']);
    });

    Route::get('/forum/categories', [ForumController::class, 'categories']);
    Route::get('/forum/posts', [ForumController::class, 'posts']);
    Route::get('/forum/posts/{post}', [ForumController::class, 'showPost']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/forum/posts', [ForumController::class, 'storePost']);
        Route::post('/forum/posts/{post}/replies', [ForumController::class, 'storeReply']);
        Route::post('/forum/posts/{post}/like', [ForumController::class, 'likePost']);
    });

    Route::get('/news', [ContentController::class, 'news']);
    Route::get('/news/{newsItem:slug}', [ContentController::class, 'showNews']);
    Route::get('/events', [ContentController::class, 'events']);
    Route::get('/events/{eventItem}', [ContentController::class, 'showEvent']);
    Route::get('/weather', [ContentController::class, 'weather']);
    Route::get('/testimonials', [ContentController::class, 'testimonials']);
    Route::get('/gallery', [ContentController::class, 'gallery']);
});
