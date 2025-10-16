<?php

use App\Http\Controllers\Api\V1\SupplierFeedController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/', function () {
        return response()->json(['message' => 'API is running']);
    });

    Route::post('/supplier-feed', [SupplierFeedController::class, 'upload']);
});
