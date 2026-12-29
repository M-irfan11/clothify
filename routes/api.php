<?php

use App\Http\Controllers\Api\CustomerPaymentController;
use App\Http\Controllers\Api\FinishedGoodsReceiptController;
use App\Http\Controllers\Api\GoodsReceiptController;
use App\Http\Controllers\Api\GoodsReceiptItemController;
use App\Http\Controllers\Api\PackingCartonController;
use App\Http\Controllers\Api\PackingCartonItemController;
use App\Http\Controllers\Api\PublicInquiryController;
use App\Http\Controllers\Api\PublicProductController;
use App\Http\Controllers\Api\PublicWebsiteImageController;
use App\Http\Controllers\Api\SalesReturnController;
use App\Http\Controllers\Api\SalesReturnItemController;
use App\Http\Controllers\Api\SslCommerzPaymentController;
use App\Http\Controllers\Api\SupplierPaymentController;
use App\Http\Middleware\EnsureLocalFinishedGoodsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('public')->name('public.')->group(function (): void {
    Route::get('/website-images', [PublicWebsiteImageController::class, 'index'])->name('website-images.index');
    Route::get('/products/options', [PublicProductController::class, 'options'])->name('products.options');
    Route::get('/products', [PublicProductController::class, 'index'])->name('products.index');
    Route::get('/products/{slug}', [PublicProductController::class, 'show'])->name('products.show');
    Route::post('/inquiries', [PublicInquiryController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('inquiries.store');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/sales-orders/{id}/payment-links', [SslCommerzPaymentController::class, 'createPaymentLink'])
    ->middleware(['auth:sanctum', 'throttle:10,1'])
    ->name('sales-orders.payment-links.store');

Route::get('/pay/{token}', [SslCommerzPaymentController::class, 'showPublicLink'])
    ->middleware('throttle:30,1')
    ->name('payments.public.show');
Route::post('/pay/{token}/initiate', [SslCommerzPaymentController::class, 'initiate'])
    ->middleware('throttle:10,1')
    ->name('payments.public.initiate');

Route::post('/payment/success', [SslCommerzPaymentController::class, 'success'])
    ->middleware('throttle:60,1')
    ->name('payments.callback.success');
Route::post('/payment/fail', [SslCommerzPaymentController::class, 'fail'])
    ->middleware('throttle:60,1')
    ->name('payments.callback.fail');
Route::post('/payment/cancel', [SslCommerzPaymentController::class, 'cancel'])
    ->middleware('throttle:60,1')
    ->name('payments.callback.cancel');
Route::post('/payment/ipn', [SslCommerzPaymentController::class, 'ipn'])
    ->middleware('throttle:60,1')
    ->name('payments.callback.ipn');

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

    Route::get('/sales-returns-items/options', [SalesReturnItemController::class, 'options']);
    Route::apiResource('sales-returns-items', SalesReturnItemController::class)
        ->parameters(['sales-returns-items' => 'salesReturnItem']);

    Route::get('goods-receipts/options', [GoodsReceiptController::class, 'options']);
    Route::apiResource('goods-receipts', GoodsReceiptController::class);
    Route::get('goods-receipts-items/options', [GoodsReceiptItemController::class, 'options']);
    Route::apiResource('goods-receipts-items', GoodsReceiptItemController::class)
        ->parameters(['goods-receipts-items' => 'goodsReceiptItem']);

    Route::get('supplier-payments/options', [SupplierPaymentController::class, 'options']);
    Route::apiResource('supplier-payments', SupplierPaymentController::class);
    Route::get('customer-payments/options', [CustomerPaymentController::class, 'options']);
    Route::patch('customer-payments/{customerPayment}/cancel', [CustomerPaymentController::class, 'cancel']);
    Route::apiResource('customer-payments', CustomerPaymentController::class);
};

if (app()->isLocal()) {
    Route::middleware(EnsureLocalFinishedGoodsRequest::class)
        ->group($registerFinishedGoodsRoutes);
} else {
    Route::middleware('auth:sanctum')->group($registerFinishedGoodsRoutes);
}
