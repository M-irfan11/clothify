<?php

use App\Http\Controllers\BomItemController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\InventoryStockController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\ProductionOrderMaterialController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProductVariantsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderItemController;
use App\Http\Controllers\QualityInspectionController;
use App\Http\Controllers\SaleOrderController;
use App\Http\Controllers\SaleOrderItemController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WebsiteImageController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home')->middleware('auth');

// শুধু Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

// Admin এবং Editor
Route::middleware(['auth', 'role:admin|editor'])->group(function () {
    Route::resource('warehouses', WarehouseController::class);
    Route::resource('products', ProductsController::class);
    Route::delete('products/{product}/images/{productImage}', [ProductsController::class, 'destroyImage'])
        ->name('products.images.destroy');
    Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::patch('inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])
        ->name('inquiries.status.update');
    Route::get('inquiries/{inquiry}/attachment', [InquiryController::class, 'downloadAttachment'])
        ->name('inquiries.attachment');
    Route::get('website-images', [WebsiteImageController::class, 'index'])->name('website-images.index');
    Route::put('website-images/{slot}', [WebsiteImageController::class, 'update'])
        ->where('slot', '[a-z-]+')
        ->name('website-images.update');
    Route::delete('website-images/{slot}', [WebsiteImageController::class, 'destroy'])
        ->where('slot', '[a-z-]+')
        ->name('website-images.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('sales', SaleOrderController::class)
        ->parameters(['sales' => 'saleOrder'])
        ->names('sales_orders');
    Route::get('sales_order_items', [SaleOrderItemController::class, 'index'])
        ->name('sales_order_items.index');
    Route::get('sales_order_items/create', [SaleOrderItemController::class, 'create'])
        ->name('sales_order_items.create');
    Route::post('sales_order_items', [SaleOrderItemController::class, 'store'])
        ->name('sales_order_items.store');
    Route::resource('sales_orders.items', SaleOrderItemController::class)
        ->scoped()
        ->names('sales_orders.items');

    Route::resource('suppliers', SupplierController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('product_variants', ProductVariantsController::class);
    Route::resource('bom_items', BomItemController::class);

    // Route::resource('inventory_stocks', InventoryStockController::class);

    Route::resource('inventory_stocks', InventoryStockController::class)
        ->parameters(['inventory_stocks' => 'inventoryStock'])
        ->names('inventory_stocks');

    Route::resource('stock_movements', StockMovementController::class);
    Route::redirect('shipment', 'shipments')->name('shipment.legacy');
    Route::resource('shipments', ShipmentController::class);
    Route::get('shipment_items', [ShipmentItemController::class, 'all'])
        ->name('shipment_items.index');
    Route::get('shipment_items/create', [ShipmentItemController::class, 'selectShipment'])
        ->name('shipment_items.create');

    Route::resource('shipments.items', ShipmentItemController::class)
        ->parameters(['items' => 'item']);

    Route::resource('purchase_orders', PurchaseOrderController::class);
    Route::resource('purchase_order_items', PurchaseOrderItemController::class);
    Route::resource('production-orders', ProductionOrderController::class);
    Route::get('production-order-materials', [ProductionOrderMaterialController::class, 'all'])
        ->name('production-order-materials.index');
    Route::resource('production-orders.materials', ProductionOrderMaterialController::class)
        ->parameters([
            'production-orders' => 'productionOrder',
            'materials' => 'productionOrderMaterial',
        ])
        ->names('production-orders.materials');

    Route::resource('quality_inspections', QualityInspectionController::class);
    Route::get('/finished-goods', function (): RedirectResponse {
        return redirect()->away(rtrim(config('services.vue_frontend.url'), '/').'/finished-goods');
    })->name('finished_goods.index');
    Route::get('/packing-cartons', function (): RedirectResponse {
        return redirect()->away(rtrim(config('services.vue_frontend.url'), '/').'/packing-cartons');
    })->name('packing_cartons.index');
    Route::get('/packing-carton-items', function (): RedirectResponse {
        return redirect()->away(rtrim(config('services.vue_frontend.url'), '/').'/packing-carton-items');
    })->name('packing_carton_items.index');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

require __DIR__.'/auth.php';
