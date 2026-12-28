<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoodsReceipt;
use App\Models\InventoryStock;
use App\Models\Material;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\stock_movement;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GoodsReceiptController extends Controller
{
    public function options(): JsonResponse
    {
        $receivedQuantities = DB::table('goods_receipt_items')
            ->join('goods_receipts', 'goods_receipts.id', '=', 'goods_receipt_items.goods_receipt_id')
            ->whereIn('goods_receipts.status', ['received', 'closed'])
            ->groupBy('purchase_order_item_id')
            ->select('purchase_order_item_id', DB::raw('SUM(received_qty) as received_qty'))
            ->pluck('received_qty', 'purchase_order_item_id');

        $purchaseOrders = PurchaseOrder::query()
            ->whereNot('status', 'cancelled')
            ->with(['supplier:id,company_name', 'warehouse:id,warehouse_name', 'items.material:id,material_name'])
            ->orderByDesc('id')
            ->get()
            ->each(function (PurchaseOrder $purchaseOrder) use ($receivedQuantities): void {
                $purchaseOrder->items->each(function (PurchaseOrderItem $item) use ($receivedQuantities): void {
                    $item->setAttribute('receipt_received_qty', (float) ($receivedQuantities[$item->id] ?? 0));
                    $item->setAttribute(
                        'available_receipt_qty',
                        max(0, (float) $item->ordered_qty - (float) ($receivedQuantities[$item->id] ?? 0))
                    );
                });
            });

        return response()->json([
            'purchase_orders' => $purchaseOrders,
            'materials' => Material::query()->get(),
            'warehouses' => Warehouse::query()
                ->where('status', 'active')
                ->whereIn('warehouse_type', ['raw_material', 'both'])
                ->orderBy('warehouse_name')
                ->get(['id', 'warehouse_name']),
        ]);
    }

    public function index(): JsonResponse
    {
        return response()->json(
            GoodsReceipt::query()
                ->with($this->receiptRelations())
                ->orderByDesc('id')
                ->paginate(15)
        );
    }

    public function show(GoodsReceipt $goodsReceipt): JsonResponse
    {
        return response()->json($goodsReceipt->load($this->receiptRelations()));
    }

    public function store(Request $request): JsonResponse
    {
        $userId = 1; // (int) $request->user()->getAuthIdentifier();
        $data = $this->validatedData($request);

        $receipt = DB::transaction(function () use ($data, $userId): GoodsReceipt {
            $receipt = GoodsReceipt::query()->create([
                ...collect($data)->except('items')->all(),
                'received_by' => $userId,
            ]);

            $this->saveItems($receipt, $data['items']);

            if ($receipt->status !== 'draft') {
                $this->moveStock($receipt, 1, $userId);
            }

            return $receipt;
        }, 3);

        return response()->json($receipt->load($this->receiptRelations()), 201);
    }

    public function update(Request $request, GoodsReceipt $goodsReceipt): JsonResponse
    {
        $userId = 1;
        $data = $this->validatedData($request, $goodsReceipt);

        $receipt = DB::transaction(function () use ($data, $goodsReceipt, $userId): GoodsReceipt {
            $receipt = GoodsReceipt::query()->lockForUpdate()->findOrFail($goodsReceipt->id);

            if ($receipt->status === 'closed') {
                throw ValidationException::withMessages(['status' => 'Closed GRN edit করা যাবে না।']);
            }

            // আগে received থাকলে পুরোনো stock ফেরত নিন
            if ($receipt->status === 'received') {
                $this->moveStock($receipt, -1, $userId);
            }

            $receipt->update(collect($data)->except('items')->all());
            $receipt->items()->delete();
            $this->saveItems($receipt, $data['items']);

            if ($receipt->status !== 'draft') {
                $this->moveStock($receipt, 1, $userId);
            }

            return $receipt;
        }, 3);

        return response()->json($receipt->load($this->receiptRelations()));
    }

    public function destroy(GoodsReceipt $goodsReceipt): Response
    {
        $userId = 1;

        DB::transaction(function () use ($goodsReceipt, $userId): void {
            $receipt = GoodsReceipt::query()->lockForUpdate()->findOrFail($goodsReceipt->id);

            if ($receipt->status === 'closed') {
                throw ValidationException::withMessages(['status' => 'Closed GRN delete করা যাবে না।']);
            }

            if ($receipt->status === 'received') {
                $this->moveStock($receipt, -1, $userId);
            }

            $receipt->delete();
        }, 3);

        return response()->noContent();
    }

    private function validatedData(Request $request, ?GoodsReceipt $receipt = null): array
    {
        return $request->validate([
            'grn_no' => ['required', 'string', 'max:30', Rule::unique('goods_receipts', 'grn_no')->ignore($receipt)],
            'purchase_order_id' => ['required', 'integer', 'exists:purchase_orders,id'],
            'warehouse_id' => [
                'required', 'integer',
                Rule::exists('warehouses', 'id')
                    ->where('status', 'active')
                    ->whereIn('warehouse_type', ['raw_material', 'both']),
            ],
            'challan_no' => ['nullable', 'string', 'max:50'],
            'received_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['draft', 'received', 'closed'])],
            'remarks' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_order_item_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('purchase_order_items', 'id')
                    ->where('purchase_order_id', $request->input('purchase_order_id')),
            ],
            'items.*.received_qty' => ['required', 'numeric', 'gt:0'],
            'items.*.accepted_qty' => ['nullable', 'numeric', 'min:0'],
            'items.*.rejected_qty' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function saveItems(GoodsReceipt $receipt, array $items): void
    {
        foreach ($items as $item) {
            $accepted = $item['accepted_qty'] ?? 0;
            $rejected = $item['rejected_qty'] ?? 0;

            if (round($accepted + $rejected, 3) > round($item['received_qty'], 3)) {
                throw ValidationException::withMessages([
                    'items' => 'Accepted + rejected qty, received qty-র বেশি হতে পারবে না।',
                ]);
            }

            $receipt->items()->create([
                ...$item,
                'material_id' => PurchaseOrderItem::query()->findOrFail($item['purchase_order_item_id'])->material_id,
                'accepted_qty' => $accepted,
                'rejected_qty' => $rejected,
            ]);
        }
    }

    // $direction: 1 = stock যোগ, -1 = stock ফেরত
    private function moveStock(GoodsReceipt $receipt, int $direction, int $userId): void
    {
        foreach ($receipt->items()->where('accepted_qty', '>', 0)->get() as $item) {
            $key = [
                'warehouse_id' => $receipt->warehouse_id,
                'material_id' => $item->material_id,
                'product_variant_id' => null,
            ];

            InventoryStock::query()->firstOrCreate($key, ['quantity' => 0, 'reserved_qty' => 0]);
            $stock = InventoryStock::query()->where($key)->lockForUpdate()->firstOrFail();

            $change = bcmul((string) $item->accepted_qty, (string) $direction, 3);
            $quantity = bcadd((string) $stock->quantity, $change, 3);

            if ($direction < 0 && bccomp($quantity, (string) $stock->reserved_qty, 3) < 0) {
                throw ValidationException::withMessages([
                    'items' => 'Stock ব্যবহার বা reserve হয়ে গেছে, তাই ফেরত নেওয়া যাচ্ছে না।',
                ]);
            }

            $stock->quantity = $quantity;
            $stock->save();

            stock_movement::query()->create([
                'warehouse_id' => $receipt->warehouse_id,
                'material_id' => $item->material_id,
                'product_variant_id' => null,
                'movement_type' => $direction > 0 ? 'purchase_in' : 'reversal',
                'quantity' => $change,
                'reference_type' => 'goods_receipt',
                'reference_id' => $receipt->id,
                'movement_date' => now(),
                'created_by' => $userId,
                'remarks' => 'GRN '.$receipt->grn_no,
            ]);
        }
    }

    private function receiptRelations(): array
    {
        return ['items.purchaseOrderItem.material', 'purchaseOrder.supplier', 'warehouse', 'receiver'];
    }
}
