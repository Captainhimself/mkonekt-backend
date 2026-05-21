<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'M-Konekt API',
        'message' => 'Use /api/v1 endpoints.',
    ]);
});
