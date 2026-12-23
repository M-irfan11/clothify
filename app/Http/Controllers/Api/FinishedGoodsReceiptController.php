<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinishedGoodsReceipt;
use App\Models\InventoryStock;
use App\Models\ProductionOrder;
use App\Models\ProductVariant;
use App\Models\QualityInspection;
use App\Models\stock_movement;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FinishedGoodsReceiptController extends Controller
{
    public function options(): JsonResponse
    {
        return response()->json([
            'production_orders' => ProductionOrder::query()
                ->where('status', '!=', 'cancelled')
                ->orderByDesc('id')
                ->select([
                    'production_orders.id',
                    'production_orders.production_no',
                    'production_orders.product_variant_id',
                    'production_orders.produced_qty',
                ])
                ->selectSub(
                    FinishedGoodsReceipt::query()
                        ->selectRaw('COALESCE(SUM(quantity), 0)')
                        ->whereColumn('production_order_id', 'production_orders.id')
                        ->whereIn('status', ['draft', 'posted']),
                    'received_qty',
                )
                ->get(),
            'quality_inspections' => QualityInspection::query()
                ->where('inspection_type', 'final_product')
                ->whereNotNull('production_order_id')
                ->whereNotNull('product_variant_id')
                ->where('passed_qty', '>', 0)
                ->orderByDesc('inspection_date')
                ->select([
                    'quality_inspections.id',
                    'quality_inspections.inspection_no',
                    'quality_inspections.production_order_id',
                    'quality_inspections.product_variant_id',
                    'quality_inspections.passed_qty',
                ])
                ->selectSub(
                    FinishedGoodsReceipt::query()
                        ->selectRaw('COALESCE(SUM(quantity), 0)')
                        ->whereColumn('quality_inspection_id', 'quality_inspections.id')
                        ->whereIn('status', ['draft', 'posted']),
                    'received_qty',
                )
                ->get(),
            'warehouses' => Warehouse::query()
                ->where('status', 'active')
                ->whereIn('warehouse_type', ['finished_goods', 'both'])
                ->orderBy('warehouse_name')
                ->get(['id', 'warehouse_name']),
            'product_variants' => ProductVariant::query()
                ->active()
                ->with('product:id,product_name')
                ->orderBy('sku')
                ->get(['id', 'product_id', 'sku']),
        ]);
    }

    public function index(): JsonResponse
    {
        $receipts = FinishedGoodsReceipt::query()
            ->with(['productionOrder', 'qualityInspection', 'warehouse', 'productVariant', 'receiver'])
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json($receipts);
    }

    public function store(Request $request): JsonResponse
    {
        $userId = 1; // (int) $request->user()->getAuthIdentifier();

        $receipt = DB::transaction(function () use ($request, $userId): FinishedGoodsReceipt {
            $data = $this->validatedData($request);
            $this->validateReceiptRelations($data);

            $receipt = FinishedGoodsReceipt::query()->create([
                ...$data,
                'received_by' => $userId,
            ]);

            if ($receipt->status === 'posted') {
                $this->receiveStock($receipt, $userId);
            }

            return $receipt->load($this->receiptRelations());
        }, 3);

        return response()->json($receipt, 201);
    }

    public function update(Request $request, FinishedGoodsReceipt $finishedGoodsReceipt): JsonResponse
    {
        $userId = 1; // (int) $request->user()->getAuthIdentifier();

        $receipt = DB::transaction(function () use ($request, $finishedGoodsReceipt, $userId): FinishedGoodsReceipt {
            $receipt = FinishedGoodsReceipt::query()
                ->lockForUpdate()
                ->findOrFail($finishedGoodsReceipt->getKey());
            $data = $this->validatedData($request, $receipt);
            $this->validateReceiptRelations($data, $receipt);

            if ($receipt->status === 'posted') {
                $this->reverseStock($receipt, 'Receipt updated.', $userId);
            }

            $receipt->update($data);

            if ($receipt->status === 'posted') {
                $this->receiveStock($receipt, $userId);
            }

            return $receipt->load($this->receiptRelations());
        }, 3);

        return response()->json($receipt);
    }

    public function destroy(Request $request, FinishedGoodsReceipt $finishedGoodsReceipt): Response
    {
        $userId = 1; // (int) $request->user()->getAuthIdentifier();

        DB::transaction(function () use ($finishedGoodsReceipt, $userId): void {
            $receipt = FinishedGoodsReceipt::query()
                ->lockForUpdate()
                ->findOrFail($finishedGoodsReceipt->getKey());

            if ($receipt->status === 'posted') {
                $this->reverseStock($receipt, 'Receipt deleted.', $userId);
            }

            $receipt->delete();
        }, 3);

        return response()->noContent();
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?FinishedGoodsReceipt $receipt = null): array
    {
        $receiptNumberRule = Rule::unique('finished_goods_receipts', 'receipt_no');

        if ($receipt !== null) {
            $receiptNumberRule->ignore($receipt);
        }

        return $request->validate([
            'receipt_no' => ['required', 'string', 'max:30', $receiptNumberRule],
            'production_order_id' => ['required', 'integer', 'exists:production_orders,id'],
            'quality_inspection_id' => ['required', 'integer', 'exists:quality_inspections,id'],
            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id')
                    ->where('status', 'active')
                    ->whereIn('warehouse_type', ['finished_goods', 'both']),
            ],
            'product_variant_id' => [
                'required',
                'integer',
                Rule::exists('product_variants', 'id')->where('status', 'active'),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:999999999'],
            'unit_cost' => ['nullable', 'numeric', 'min:0', 'max:9999999999999999.99'],
            'status' => ['required', Rule::in(['draft', 'posted', 'cancelled'])],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function validateReceiptRelations(array $data, ?FinishedGoodsReceipt $receipt = null): void
    {
        $productionOrder = ProductionOrder::query()
            ->lockForUpdate()
            ->find($data['production_order_id']);

        if (
            $productionOrder === null
            || $productionOrder->status === 'cancelled'
            || (int) $productionOrder->product_variant_id !== (int) $data['product_variant_id']
        ) {
            throw ValidationException::withMessages([
                'production_order_id' => 'Select an active production order for the selected product variant.',
            ]);
        }

        $inspection = QualityInspection::query()
            ->lockForUpdate()
            ->find($data['quality_inspection_id']);

        if (
            $inspection === null
            || $inspection->inspection_type !== 'final_product'
            || (int) $inspection->production_order_id !== (int) $productionOrder->id
            || (int) $inspection->product_variant_id !== (int) $data['product_variant_id']
            || (float) $inspection->passed_qty <= 0
        ) {
            throw ValidationException::withMessages([
                'quality_inspection_id' => 'Select a passed final-product inspection for this production order and variant.',
            ]);
        }

        if ($data['status'] === 'cancelled') {
            return;
        }

        if ((int) $productionOrder->produced_qty < 1) {
            throw ValidationException::withMessages([
                'production_order_id' => 'The selected production order has no recorded production output yet.',
            ]);
        }

        $allocatedOrderQuantity = FinishedGoodsReceipt::query()
            ->where('production_order_id', $productionOrder->id)
            ->whereIn('status', ['draft', 'posted']);
        $allocatedInspectionQuantity = FinishedGoodsReceipt::query()
            ->where('quality_inspection_id', $inspection->id)
            ->whereIn('status', ['draft', 'posted']);

        if ($receipt !== null) {
            $allocatedOrderQuantity->where('id', '!=', $receipt->id);
            $allocatedInspectionQuantity->where('id', '!=', $receipt->id);
        }

        $requestedQuantity = (string) $data['quantity'];
        $orderQuantity = bcadd((string) $allocatedOrderQuantity->sum('quantity'), $requestedQuantity, 3);
        $inspectionQuantity = bcadd((string) $allocatedInspectionQuantity->sum('quantity'), $requestedQuantity, 3);

        if (bccomp($orderQuantity, (string) $productionOrder->produced_qty, 3) > 0) {
            throw ValidationException::withMessages([
                'quantity' => 'The receipt quantity exceeds the production order output that remains.',
            ]);
        }

        if (bccomp($inspectionQuantity, (string) $inspection->passed_qty, 3) > 0) {
            throw ValidationException::withMessages([
                'quantity' => 'The receipt quantity exceeds the passed quantity remaining in this inspection.',
            ]);
        }
    }

    private function receiveStock(FinishedGoodsReceipt $receipt, int $userId = 1): void
    {
        $stock = InventoryStock::query()->firstOrCreate(
            [
                'warehouse_id' => $receipt->warehouse_id,
                'material_id' => null,
                'product_variant_id' => $receipt->product_variant_id,
            ],
            [
                'quantity' => 0,
                'reserved_qty' => 0,
            ],
        );

        $stock = InventoryStock::query()
            ->lockForUpdate()
            ->findOrFail($stock->getKey());
        $stock->quantity = bcadd((string) $stock->quantity, (string) $receipt->quantity, 3);
        $stock->save();

        stock_movement::query()->create([
            'warehouse_id' => $receipt->warehouse_id,
            'material_id' => null,
            'product_variant_id' => $receipt->product_variant_id,
            'movement_type' => 'production_out',
            'quantity' => $receipt->quantity,
            'unit_cost' => $receipt->unit_cost,
            'reference_type' => 'finished_goods_receipt',
            'reference_id' => $receipt->id,
            'movement_date' => now(),
            'created_by' => $userId,
            'remarks' => 'Finished goods receipt '.$receipt->receipt_no.' posted.',
        ]);
    }

    private function reverseStock(FinishedGoodsReceipt $receipt, string $reason, int $userId = 1): void
    {
        $stock = InventoryStock::query()
            ->where('warehouse_id', $receipt->warehouse_id)
            ->whereNull('material_id')
            ->where('product_variant_id', $receipt->product_variant_id)
            ->lockForUpdate()
            ->first();

        if ($stock === null) {
            throw ValidationException::withMessages([
                'quantity' => 'The posted receipt cannot be reversed because its inventory record is missing.',
            ]);
        }

        $remainingQuantity = bcsub((string) $stock->quantity, (string) $receipt->quantity, 3);

        if (bccomp($remainingQuantity, (string) $stock->reserved_qty, 3) < 0) {
            throw ValidationException::withMessages([
                'quantity' => 'The posted receipt cannot be reversed because its stock has been reserved or moved.',
            ]);
        }

        $stock->quantity = $remainingQuantity;
        $stock->save();

        stock_movement::query()->create([
            'warehouse_id' => $receipt->warehouse_id,
            'material_id' => null,
            'product_variant_id' => $receipt->product_variant_id,
            'movement_type' => 'reversal',
            'quantity' => -$receipt->quantity,
            'unit_cost' => $receipt->unit_cost,
            'reference_type' => 'finished_goods_receipt',
            'reference_id' => $receipt->id,
            'movement_date' => now(),
            'created_by' => $userId,
            'remarks' => $reason.' '.$receipt->receipt_no,
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function receiptRelations(): array
    {
        return ['productionOrder', 'qualityInspection', 'warehouse', 'productVariant', 'receiver'];
    }
}
