<?php

use App\Http\Controllers\Api\FinishedGoodsReceiptController;
use App\Http\Controllers\Api\PackingCartonController;
use App\Http\Controllers\Api\PackingCartonItemController;
use App\Http\Controllers\Api\SalesReturnController;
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

    Route::get('/packing-cartons/options', [PackingCartonController::class, 'options']);
    Route::apiResource('packing-cartons', PackingCartonController::class);

    Route::get('/packing-carton-items/options', [PackingCartonItemController::class, 'options']);
    Route::apiResource('packing-carton-items', PackingCartonItemController::class)
        ->parameters(['packing-carton-items' => 'packingCartonItem']);

    Route::get('/sales-returns/options', [SalesReturnController::class, 'options']);
    Route::apiResource('sales-returns', SalesReturnController::class);
};

if (app()->isLocal()) {
    Route::middleware(EnsureLocalFinishedGoodsRequest::class)
        ->group($registerFinishedGoodsRoutes);
} else {
    Route::middleware('auth:sanctum')->group($registerFinishedGoodsRoutes);
}
