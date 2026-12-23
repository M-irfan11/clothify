<?php

use App\Http\Controllers\Api\FinishedGoodsReceiptController;
use App\Http\Middleware\EnsureLocalFinishedGoodsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

$registerFinishedGoodsRoutes = static function (): void {
    Route::get('/finished-goods-receipts/options', [FinishedGoodsReceiptController::class, 'options']);
    Route::apiResource('finished-goods-receipts', FinishedGoodsReceiptController::class)
        ->except(['show']);
};

if (app()->isLocal()) {
    Route::middleware(EnsureLocalFinishedGoodsRequest::class)
        ->group($registerFinishedGoodsRoutes);
} else {
    Route::middleware('auth:sanctum')->group($registerFinishedGoodsRoutes);
}
